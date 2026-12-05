<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Enquiry;
use App\Models\ProductCategory;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function checkAuth()
    {
        return session()->has('loggedInAdmin');
    }

    public function ShowAdminDashboard()
    {
        if (!$this->checkAuth()) {
            return redirect('/AdminLogin');
        }
        return view('Admin.AdminDashboard');
    }

    public function ShowViewOrder()
    {
        if (!$this->checkAuth()) {
            return redirect('/AdminLogin');
        }
        $ordList = Payment::with(['order.farmer', 'order.merchant'])->get();
        return view('Admin.ViewOrder', compact('ordList'));
    }

    public function ShowManageFarmer()
    {
        if (!$this->checkAuth()) {
            return redirect('/AdminLogin');
        }
        $farmerList = User::where('role', 'FARMER')->get();
        return view('Admin.ManageFarmer', compact('farmerList'));
    }

    public function DeleteFarmer(Request $request)
    {
        $id = $request->query('id') ?? $request->input('id');
        if ($id) {
            User::where('id', $id)->delete();
        }
        return redirect('/Admin/ManageFarmer');
    }

    public function ShowManageMerchant()
    {
        if (!$this->checkAuth()) {
            return redirect('/AdminLogin');
        }
        $merchantList = User::where('role', 'MERCHANT')->get();
        return view('Admin.ManageMerchant', compact('merchantList'));
    }

    public function UpdateMerchantStatus(Request $request)
    {
        $id = $request->query('id') ?? $request->input('id');
        $merchant = User::find($id);

        if ($merchant) {
            if ($merchant->status === 'PENDING') {
                $merchant->status = 'APPROVED';
            } elseif ($merchant->status === 'APPROVED') {
                $merchant->status = 'DISABLED';
            } else {
                $merchant->status = 'APPROVED';
            }
            $merchant->save();
            return redirect('/Admin/ManageMerchant')->with('msg', $merchant->name . ' User Status Successfully Updated');
        }

        return redirect('/Admin/ManageMerchant');
    }

    public function DeleteMerchant(Request $request)
    {
        $id = $request->query('id') ?? $request->input('id');
        if ($id) {
            User::where('id', $id)->delete();
        }
        return redirect('/Admin/ManageMerchant');
    }

    public function ShowManageEnquiry()
    {
        if (!$this->checkAuth()) {
            return redirect('/AdminLogin');
        }
        $enquiryList = Enquiry::all();
        return view('Admin.ManageEnquiry', compact('enquiryList'));
    }

    public function ShowProductCategory()
    {
        if (!$this->checkAuth()) {
            return redirect('/AdminLogin');
        }
        $productCategory = new ProductCategory();
        return view('Admin.ProductCategory', compact('productCategory'));
    }

    public function ProductCategory(Request $request)
    {
        try {
            $catName = $request->input('categoryName') ?? $request->input('category_name');
            ProductCategory::create(['category_name' => $catName]);
            return redirect('/Admin/ProductCategory')->with('msg', 'Product added successfully!!');
        } catch (\Exception $e) {
            return redirect('/Admin/ProductCategory')->with('msg', 'Error : ' . $e->getMessage());
        }
    }

    public function ShowChangePassword()
    {
        if (!$this->checkAuth()) {
            return redirect('/AdminLogin');
        }
        return view('Admin.ChangePassword');
    }

    public function ChangePassword(Request $request)
    {
        try {
            $oldPass = $request->input('oldPassword');
            $newPass = $request->input('newPassword');
            $confirmPass = $request->input('confirmPassword');

            if ($newPass !== $confirmPass) {
                return redirect('/Admin/ChangePassword')->with('msg', 'New Password and Confirm Password are not same!!');
            }

            $admin = session('loggedInAdmin');
            $adminUser = User::find($admin->id);

            if ($adminUser && ($oldPass === $adminUser->password || Hash::check($oldPass, $adminUser->password))) {
                $adminUser->password = $confirmPass;
                $adminUser->save();
                session()->forget('loggedInAdmin');
                return redirect('/AdminLogin')->with('msg', 'Password Successfully Changed!!');
            } else {
                return redirect('/Admin/ChangePassword')->with('msg', 'Invalid Old Password!!');
            }
        } catch (\Exception $e) {
            return redirect('/Admin/ChangePassword')->with('msg', 'Error : ' . $e->getMessage());
        }
    }

    public function logout()
    {
        session()->forget('loggedInAdmin');
        return redirect('/AdminLogin')->with('msg', 'Logged out successfully!!');
    }
}
