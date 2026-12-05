package com.myproject.AgritradeHub.Controller;

import java.time.LocalDateTime;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.ModelAttribute;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.servlet.mvc.support.RedirectAttributes;

import com.myproject.AgritradeHub.Model.Enquiry;
import com.myproject.AgritradeHub.Model.Users;
import com.myproject.AgritradeHub.Model.Users.UserRole;
import com.myproject.AgritradeHub.Model.Users.UserStatus;
import com.myproject.AgritradeHub.Repository.EnquiryRepository;
import com.myproject.AgritradeHub.Repository.UserRepository;

import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpSession;

@Controller
public class MainController {
	
	@Autowired
	private UserRepository userRepo;
	
	@Autowired
	private EnquiryRepository enquiryRepo;
	
	@GetMapping("/")
	public String ShowIndex()
	{
		return "index";
	}
	
	@GetMapping("/aboutus")
	public String ShowAboutUs()
	{
		return "aboutus";
	}
	
	@GetMapping("/ContactUs")
	public String ShowContactUs(Model model)
	{
		Enquiry enquiry = new Enquiry();
		model.addAttribute("enquiry", enquiry);
		return "ContactUs";
	}
	
	@PostMapping("/ContactUs")
	public String SubmitEnquiry(@ModelAttribute("enquiry") Enquiry enquiry, RedirectAttributes attributes)
	{
		try {
			
			enquiry.setEnquiryDate(LocalDateTime.now());
			enquiryRepo.save(enquiry);
			attributes.addFlashAttribute("msg", "Message sended successfully!!");
			return "redirect:/ContactUs";
		} catch (Exception e) {
			attributes.addFlashAttribute("msg", "Error : "+e.getMessage());
			return "redirect:/FarmerRegistration";
		}
	}
	
	@GetMapping("/OurServices")
	public String ShowOurServices()
	{
		return "OurServices";
	}
	
	@GetMapping("/FarmerRegistration")
	public String ShowFarmerRegistration(Model model)
	{
		Users userDto = new Users();
		model.addAttribute("userDto",userDto);
		return "FarmerRegistration";
	}
	
	@PostMapping("/FarmerRegistration")
	public String FarmerRegistration(@ModelAttribute("userDto") Users newUser, RedirectAttributes attributes)
	{
		try {
			newUser.setRole(UserRole.FARMER);
			newUser.setStatus(UserStatus.PENDING);
			newUser.setRegDate(LocalDateTime.now());
			userRepo.save(newUser);
			attributes.addFlashAttribute("msg","Registration Successful!! ✅");
			return "redirect:/FarmerRegistration";
		} catch (Exception e) {
			attributes.addFlashAttribute("msg", "Error : "+e.getMessage());
			return "redirect:/FarmerRegistration";
		}
	}
	
	@GetMapping("/MerchantRegistration")
	public String ShowMerchantRegistration(Model model)
	{
		Users userDto = new Users();
		model.addAttribute("userDto",userDto);
		return "MerchantRegistration";
	}
	
	@PostMapping("/MerchantRegistration")
	public String MerchantRegistration(@ModelAttribute("userDto") Users newUser, RedirectAttributes attributes)
	{
		try {
			newUser.setRole(UserRole.MERCHANT);
			newUser.setStatus(UserStatus.PENDING);
			newUser.setRegDate(LocalDateTime.now());
			userRepo.save(newUser);
			attributes.addFlashAttribute("msg","Registration Successful!! ✅");
			return "redirect:/MerchantRegistration";
		} catch (Exception e) {
			attributes.addFlashAttribute("msg", "Error : "+e.getMessage());
			return "redirect:/MerchantRegistration";
		}
	}
	
	
	@GetMapping("/AdminLogin")
	public String ShowAdminLogin()
	{
		return "/AdminLogin";
	}
	
	@PostMapping("/AdminLogin")
	public String AdminLogin(HttpServletRequest request, RedirectAttributes attributes, HttpSession session)
	{
		try {
			
			String email = request.getParameter("email");
			String password = request.getParameter("password");
			
			if (!userRepo.existsByEmail(email)) {
				attributes.addFlashAttribute("msg", "User doesn't exist");
				return "redirect:/AdminLogin";
			}
			
			Users admin = userRepo.findByEmail(email);
			
			if (password.equals(admin.getPassword()) && admin.getRole().equals(UserRole.ADMIN))
			{
				session.setAttribute("loggedInAdmin", admin);
				return "redirect:/Admin/AdminDashboard";
			}
			else
			{
				attributes.addFlashAttribute("msg", "Invalid User");
			}
			
			return "redirect:/AdminLogin";
			} catch (Exception e) {
			return "redirect:/AdminLogin";
			}
	}
	
	//Farmer Login Page
	@GetMapping("/FarmerLogin")
	public String ShowFarmerLogin()
	{
		return "/FarmerLogin";
	}
	
	@PostMapping("/FarmerLogin")
	public String FarmerLogin(HttpServletRequest request, RedirectAttributes attributes, HttpSession session)
	{
		try {
			String email = request.getParameter("email");
			String password = request.getParameter("password");
			
			if (!userRepo.existsByEmail(email))
			{
				attributes.addFlashAttribute("msg", "User Doesn't Exists!");
				return "redirect:/FarmerLogin";
			}
			
			Users farmer = userRepo.findByEmail(email);
			
			if (password.equals(farmer.getPassword()) && farmer.getRole().equals(UserRole.FARMER))
			{
				if(farmer.getStatus().equals(UserStatus.PENDING))
				{
					attributes.addFlashAttribute("msg", "Registartion Pending , Wait for Admin Approval");
				}
				else if (farmer.getStatus().equals(UserStatus.DISABLED))
				{
					attributes.addFlashAttribute("msg", "Login Disabled 🚫, Please Contact Administration");
				}
				else
				{
					session.setAttribute("loggedInFarmer", farmer);
					return "redirect:/Farmer/FarmerDashboard";
				}
			}
			else
			{
			attributes.addFlashAttribute("msg", "Invalid User or Password");
			}
			
			return "redirect:/FarmerLogin";
		} catch (Exception e) {
			return "redirect:/FarmerLogin";
		}
	}
	
	@GetMapping("/MerchantLogin")
	public String ShowMerchantLogin()
	{
		return "MerchantLogin";
	}
	
	@PostMapping("/MerchantLogin")
	public String MerchantLogin(HttpServletRequest request, RedirectAttributes attributes, HttpSession session)
	{
		try {
			String email = request.getParameter("email");
			String password = request.getParameter("password");
			
			if (!userRepo.existsByEmail(email))
			{
				attributes.addFlashAttribute("msg", "User Doesn't Exists!");
				return "redirect:/MerchantLogin";
			}
			
			Users merchant = userRepo.findByEmail(email);
			
			if (password.equals(merchant.getPassword()) && merchant.getRole().equals(UserRole.MERCHANT))
			{
				if(merchant.getStatus().equals(UserStatus.PENDING))
				{
					attributes.addFlashAttribute("msg", "Registartion Pending , Wait for Admin Approval");
				}
				else if (merchant.getStatus().equals(UserStatus.DISABLED))
				{
					attributes.addFlashAttribute("msg", "Login Disabled 🚫, Please Contact Administration");
				}
				else
				{
					session.setAttribute("loggedInMerchant", merchant);
					return "redirect:/Merchant/MerchantDashboard";
				}
			}
			else
			{
			attributes.addFlashAttribute("msg", "Invalid User or Password");
			}
			
			return "redirect:/MerchantLogin";
		} catch (Exception e) {
			return "redirect:/MerchantLogin";
		}
	}
}
