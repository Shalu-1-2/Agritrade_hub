package com.myproject.AgritradeHub.Controller;

import java.io.InputStream;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.nio.file.StandardCopyOption;
import java.util.List;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.ModelAttribute;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.multipart.MultipartFile;
import org.springframework.web.servlet.mvc.support.RedirectAttributes;

import com.myproject.AgritradeHub.Model.AddProduct;
import com.myproject.AgritradeHub.Model.AddProduct.ProductStatus;
import com.myproject.AgritradeHub.Model.Orders;
import com.myproject.AgritradeHub.Model.ProductCategory;
import com.myproject.AgritradeHub.Model.Users;
import com.myproject.AgritradeHub.Repository.OrderRepository;
import com.myproject.AgritradeHub.Repository.ProductCategoryRepository;
import com.myproject.AgritradeHub.Repository.ProductRepository;
import com.myproject.AgritradeHub.Repository.UserRepository;

import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpSession;

@Controller
@RequestMapping("/Farmer")
public class FarmerController {

	@Autowired
	private HttpSession session;

	@Autowired
	private UserRepository userRepo;

	@Autowired
	private ProductRepository productRepo;

	@Autowired
	ProductCategoryRepository categoryRepo;
	
	@Autowired
	private OrderRepository orderRepo;
	
	

	@GetMapping("/FarmerDashboard")
	public String ShowFarmerDashboard()

	{
		if (session.getAttribute("loggedInFarmer") == null) {
			return "redirect:/FarmerLogin";
		}
		return "Farmer/FarmerDashboard";
	}

	@GetMapping("/ViewOrder")
	public String ShowViewOrder() {
		if (session.getAttribute("loggedInFarmer") == null) {
			return "redirect:/FarmerLogin";
		}
		
		
		return "Farmer/ViewOrder";
	}

	
	@GetMapping("/ManageCategory")
	public String ShowManageCategory(Model model) {
		if (session.getAttribute("loggedInFarmer") == null) {
			return "redirect:/FarmerLogin";
		}
		
		Users farmer = (Users) session.getAttribute("loggedInFarmer");
		List<Orders> orderlList = orderRepo.findAllByFarmer(farmer);
		model.addAttribute("orderList", orderlList);
		return "Farmer/ManageCategory";
	}

	
	
	@GetMapping("/AddProduct")
	public String ShowAddProduct(Model model) {
		if (session.getAttribute("loggedInFarmer") == null) {
			return "redirect:/FarmerLogin";
		}

		List<ProductCategory> categories = categoryRepo.findAll();
		model.addAttribute("categories", categories);

		AddProduct product = new AddProduct();
		model.addAttribute("product", product);
		return "Farmer/AddProduct";
	}

	@PostMapping("/AddProduct")
	public String AddProduct(@ModelAttribute("product") AddProduct addProduct,
			@RequestParam("Image") MultipartFile file, RedirectAttributes attributes) {
		try {
			String storageFileName = "Product_Image_" + System.currentTimeMillis() + file.getOriginalFilename();
			String uploadDir = "Public/ProductImage/";
			Path uploadPath = Paths.get(uploadDir);

			if (!Files.exists(uploadPath)) {
				Files.createDirectories(uploadPath);
			}

			try (InputStream inputStream = file.getInputStream()) {
				Files.copy(inputStream, Paths.get(uploadDir + storageFileName), StandardCopyOption.REPLACE_EXISTING);
			}

			Users farmer = (Users) session.getAttribute("loggedInFarmer");

			addProduct.setFarmer(farmer);
			addProduct.setProductImage(storageFileName);
			addProduct.setStatus(ProductStatus.AVAILABLE);

			productRepo.save(addProduct);
			attributes.addFlashAttribute("msg", "Product successfully added!!");

			return "redirect:/Farmer/AddProduct";
		} catch (Exception e) {
			attributes.addFlashAttribute("msg", "Error : " + e.getMessage());
			System.err.println("Error : " + e.getMessage());
			return "redirect:/Farmer/AddProduct";
		}
	}

	// Logout
	@GetMapping("/logout")
	public String logout(RedirectAttributes attributes) {
		session.removeAttribute("loggedInFarmer");
		attributes.addFlashAttribute("msg", "Logged out successfully!!");
		return "redirect:/FarmerLogin";
	}

	@GetMapping("/ChangePassword")
	public String ShowChangePassword() {
		if (session.getAttribute("loggedInFarmer") == null) {
			return "redirect:/FarmerLogin";
		}
		return "Farmer/ChangePassword";
	}

	@PostMapping("/ChangePassword")
	public String ChangePassword(HttpServletRequest request, RedirectAttributes attributes) {
		try {
			String oldPass = request.getParameter("oldPassword");
			String newPass = request.getParameter("newPassword");
			String confirmPass = request.getParameter("confirmPassword");

			if (!newPass.equals(confirmPass)) {
				attributes.addFlashAttribute("msg", "New Password and Confirm Password are not same!!");
				return "redirect:/Farmer/ChangePassword";
			}

			Users Farmer = (Users) session.getAttribute("loggedInFarmer");

			if (oldPass.equals(Farmer.getPassword())) {
				Farmer.setPassword(confirmPass);
				userRepo.save(Farmer);
				session.removeAttribute("loggedInFarmer");
				attributes.addFlashAttribute("msg", "Password Successfully Changed!!");
				return "redirect:/FarmerLogin";
			} else {
				attributes.addFlashAttribute("msg", "Invalid Old Password!!");
			}

			return "redirect:/Farmer/ChangePassword";
		} catch (Exception e) {
			attributes.addFlashAttribute("msg", "Error : " + e.getMessage());
			return "redirect:/Farmer/ChangePassword";
		}
	}
}
