<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Enquiry;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class MainController extends Controller
{
    public function ShowIndex()
    {
        return view('index');
    }

    public function ShowAboutUs()
    {
        return view('aboutus');
    }

    public function ShowContactUs()
    {
        return view('ContactUs', [
            'enquiry' => new Enquiry()
        ]);
    }

    public function SubmitEnquiry(Request $request)
    {
        try {
            $enquiry = new Enquiry();
            $enquiry->name = $request->input('name');
            $enquiry->email = $request->input('email');
            $enquiry->contact_no = $request->input('contactNo') ?? $request->input('contact_no');
            $enquiry->subject = $request->input('subject');
            $enquiry->message = $request->input('message');
            $enquiry->enquiry_date = Carbon::now();
            $enquiry->save();

            return redirect('/ContactUs')->with('msg', 'Message sended successfully!!');
        } catch (\Exception $e) {
            return redirect('/ContactUs')->with('msg', 'Error : ' . $e->getMessage());
        }
    }

    public function ShowOurServices()
    {
        return view('OurServices');
    }

    public function ShowFarmerRegistration()
    {
        return view('FarmerRegistration', [
            'userDto' => new User()
        ]);
    }

    public function FarmerRegistration(Request $request)
    {
        try {
            $user = new User();
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = $request->input('password');
            $user->contact_number = $request->input('contactNumber') ?? $request->input('contact_number');
            $user->aadhar_number = $request->input('aadharNumber') ?? $request->input('aadhar_number');
            $user->pan_card = $request->input('panCard') ?? $request->input('pan_card');
            $user->address = $request->input('address');
            $user->role = 'FARMER';
            $user->status = 'PENDING';
            $user->reg_date = Carbon::now();
            $user->save();

            return redirect('/FarmerRegistration')->with('msg', 'Registration Successful!! ✅');
        } catch (\Exception $e) {
            return redirect('/FarmerRegistration')->with('msg', 'Error : ' . $e->getMessage());
        }
    }

    public function ShowMerchantRegistration()
    {
        return view('MerchantRegistration', [
            'userDto' => new User()
        ]);
    }

    public function MerchantRegistration(Request $request)
    {
        try {
            $user = new User();
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = $request->input('password');
            $user->contact_number = $request->input('contactNumber') ?? $request->input('contact_number');
            $user->aadhar_number = $request->input('aadharNumber') ?? $request->input('aadhar_number');
            $user->pan_card = $request->input('panCard') ?? $request->input('pan_card');
            $user->address = $request->input('address');
            $user->role = 'MERCHANT';
            $user->status = 'PENDING';
            $user->reg_date = Carbon::now();
            $user->save();

            return redirect('/MerchantRegistration')->with('msg', 'Registration Successful!! ✅');
        } catch (\Exception $e) {
            return redirect('/MerchantRegistration')->with('msg', 'Error : ' . $e->getMessage());
        }
    }

    public function ShowAdminLogin()
    {
        return view('AdminLogin');
    }

    public function AdminLogin(Request $request)
    {
        try {
            $email = $request->input('email');
            $password = $request->input('password');

            $admin = User::where('email', $email)->first();

            if (!$admin) {
                return redirect('/AdminLogin')->with('msg', "User doesn't exist");
            }

            if (($password === $admin->password || Hash::check($password, $admin->password)) && $admin->role === 'ADMIN') {
                session(['loggedInAdmin' => $admin]);
                return redirect('/Admin/AdminDashboard');
            } else {
                return redirect('/AdminLogin')->with('msg', 'Invalid User');
            }
        } catch (\Exception $e) {
            return redirect('/AdminLogin');
        }
    }

    public function ShowFarmerLogin()
    {
        return view('FarmerLogin');
    }

    public function FarmerLogin(Request $request)
    {
        try {
            $email = $request->input('email');
            $password = $request->input('password');

            $farmer = User::where('email', $email)->first();

            if (!$farmer) {
                return redirect('/FarmerLogin')->with('msg', "User Doesn't Exists!");
            }

            if (($password === $farmer->password || Hash::check($password, $farmer->password)) && $farmer->role === 'FARMER') {
                if ($farmer->status === 'PENDING') {
                    return redirect('/FarmerLogin')->with('msg', 'Registartion Pending , Wait for Admin Approval');
                } elseif ($farmer->status === 'DISABLED') {
                    return redirect('/FarmerLogin')->with('msg', 'Login Disabled 🚫, Please Contact Administration');
                } else {
                    session(['loggedInFarmer' => $farmer]);
                    return redirect('/Farmer/FarmerDashboard');
                }
            } else {
                return redirect('/FarmerLogin')->with('msg', 'Invalid User or Password');
            }
        } catch (\Exception $e) {
            return redirect('/FarmerLogin');
        }
    }

    public function ShowMerchantLogin()
    {
        return view('MerchantLogin');
    }

    public function MerchantLogin(Request $request)
    {
        try {
            $email = $request->input('email');
            $password = $request->input('password');

            $merchant = User::where('email', $email)->first();

            if (!$merchant) {
                return redirect('/MerchantLogin')->with('msg', "User Doesn't Exists!");
            }

            if (($password === $merchant->password || Hash::check($password, $merchant->password)) && $merchant->role === 'MERCHANT') {
                if ($merchant->status === 'PENDING') {
                    return redirect('/MerchantLogin')->with('msg', 'Registartion Pending , Wait for Admin Approval');
                } elseif ($merchant->status === 'DISABLED') {
                    return redirect('/MerchantLogin')->with('msg', 'Login Disabled 🚫, Please Contact Administration');
                } else {
                    session(['loggedInMerchant' => $merchant]);
                    return redirect('/Merchant/MerchantDashboard');
                }
            } else {
                return redirect('/MerchantLogin')->with('msg', 'Invalid User or Password');
            }
        } catch (\Exception $e) {
            return redirect('/MerchantLogin');
        }
    }
}
