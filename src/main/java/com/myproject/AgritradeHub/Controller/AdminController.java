package com.myproject.AgritradeHub.Controller;

import java.util.List;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.ModelAttribute;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.servlet.mvc.support.RedirectAttributes;

import com.myproject.AgritradeHub.Model.Enquiry;
import com.myproject.AgritradeHub.Model.Payment;
import com.myproject.AgritradeHub.Model.ProductCategory;
import com.myproject.AgritradeHub.Model.Users;
import com.myproject.AgritradeHub.Model.Users.UserRole;
import com.myproject.AgritradeHub.Model.Users.UserStatus;
import com.myproject.AgritradeHub.Repository.EnquiryRepository;
import com.myproject.AgritradeHub.Repository.PaymentRepository;
import com.myproject.AgritradeHub.Repository.ProductCategoryRepository;
import com.myproject.AgritradeHub.Repository.UserRepository;

import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpSession;

@Controller
@RequestMapping("/Admin")
public class AdminController {

	@Autowired
	private HttpSession session;

	@Autowired
	private UserRepository userRepo;

	@Autowired
	private EnquiryRepository enquiryRepo;

	@Autowired
	private ProductCategoryRepository productCategoryRepo;
	
	@Autowired
	private  PaymentRepository paymentRepo;

	@GetMapping("/AdminDashboard")
	public String ShowAdminDashboard() {
		if (session.getAttribute("loggedInAdmin") == null) {
			return "redirect:/AdminLogin";
		}
		return "Admin/AdminDashboard";
	}
	
	@GetMapping("/ViewOrder")
	public String ShowViewOrder(Model model) {
		if (session.getAttribute("loggedInAdmin") == null) {
			return "redirect:/AdminLogin";
		}
		List<Payment> ordList = paymentRepo.findAll();
		model.addAttribute("ordList", ordList);
		return "Admin/ViewOrder";
	}

	@GetMapping("/ManageFarmer")
	public String ShowManageFarmer(Model model) {
		if (session.getAttribute("loggedInAdmin") == null) {
			return "redirect:/AdminLogin";
		}

		List<Users> farmerList = userRepo.findAllByRole(UserRole.FARMER);
		model.addAttribute("farmerList", farmerList);
		return "Admin/ManageFarmer";
	}

	@GetMapping("/DeleteFarmer")
	public String DeleteFarmer(@RequestParam("id") long id) {
		userRepo.deleteById(id);
		return "redirect:/Admin/ManageFarmer";
	}
	
	@GetMapping("/ManageMerchant")
	public String ShowManageMerchant(Model model) {
		if (session.getAttribute("loggedInAdmin") == null) {
			return "redirect:/AdminLogin";
		}

		List<Users> merchantList = userRepo.findAllByRole(UserRole.MERCHANT);
		model.addAttribute("merchantList", merchantList);
		return "Admin/ManageMerchant";
	}

	@GetMapping("/MerchantStatus")
	public String UpdateMerchantStatus(@RequestParam("id") long id,RedirectAttributes attributes) {
		Users merchant =userRepo.findById(id).get();
		if (merchant.getStatus().equals(UserStatus.PENDING)){
			
			merchant.setStatus(UserStatus.APPROVED);
			userRepo.save(merchant);
		}
		else if(merchant.getStatus().equals(UserStatus.APPROVED)) {
			merchant.setStatus(UserStatus.DISABLED);
			userRepo.save(merchant);	
		}
		else {
			merchant.setStatus(UserStatus.APPROVED);
			userRepo.save(merchant);
		}
		
		attributes.addFlashAttribute("msg",merchant.getName()+"User Status Successfully Updated");
		return "redirect:/Admin/ManageMerchant";
	}
	
	@GetMapping("/DeleteMerchant")
	public String DeleteMerchant(@RequestParam("id") long id) {
		userRepo.deleteById(id);
		return "redirect:/Admin/ManageMerchant";
	}

	@GetMapping("/ManageEnquiry")
	public String ShowManageEnquiry(Model model) {
		if (session.getAttribute("loggedInAdmin") == null) {
			return "redirect:/AdminLogin";
		}

		List<Enquiry> enquiryList = enquiryRepo.findAll();
		model.addAttribute("enquiryList", enquiryList);
		return "Admin/ManageEnquiry";

	}

	@GetMapping("/ProductCategory")
	public String ShowProductCategory(Model model) {
		if (session.getAttribute("loggedInAdmin") == null) {
			return "redirect:/AdminLogin";
		}

		ProductCategory productCategory = new ProductCategory();
		model.addAttribute("productCategory", productCategory);
		return "Admin/ProductCategory";

	}

	@PostMapping("/ProductCategory")
	public String ProductCategory(@ModelAttribute("addCategory") ProductCategory productCategory, RedirectAttributes attributes)
	{
		try {
			productCategoryRepo.save(productCategory);
			attributes.addFlashAttribute("msg", "Product added successfully!!");
			return "redirect:/Admin/ProductCategory";
		} catch (Exception e) {
			attributes.addFlashAttribute("msg", "Error : "+e.getMessage());
			return "redirect:/Admin/ProductCategory";
		}
	} 

	@GetMapping("/ChangePassword")
	public String ShowChangePassword() {
		if (session.getAttribute("loggedInAdmin") == null) {
			return "redirect:/AdminLogin";
		}
		return "Admin/ChangePassword";
	}

	@PostMapping("/ChangePassword")
	public String ChangePassword(HttpServletRequest request, RedirectAttributes attributes) {
		try {
			String oldPass = request.getParameter("oldPassword");
			String newPass = request.getParameter("newPassword");
			String confirmPass = request.getParameter("confirmPassword");

			if (!newPass.equals(confirmPass)) {
				attributes.addFlashAttribute("msg", "New Password and Confirm Password are not same!!");
				return "redirect:/Admin/ChangePassword";
			}

			Users admin = (Users) session.getAttribute("loggedInAdmin");

			if (oldPass.equals(admin.getPassword())) {
				admin.setPassword(confirmPass);
				userRepo.save(admin);
				session.removeAttribute("loggedInAdmin");
				attributes.addFlashAttribute("msg", "Password Successfully Changed!!");
				return "redirect:/AdminLogin";
			} else {
				attributes.addFlashAttribute("msg", "Invalid Old Password!!");
			}

			return "redirect:/Admin/ChangePassword";
		} catch (Exception e) {
			attributes.addFlashAttribute("msg", "Error : " + e.getMessage());
			return "redirect:/Admin/ChangePassword";
		}
	}

	// Logout
	@GetMapping("/logout")
	public String logout(RedirectAttributes attributes) {
		session.removeAttribute("loggedInAdmin");
		attributes.addFlashAttribute("msg", "Logged out successfully!!");
		return "redirect:/AdminLogin";
	}

}