<?php

namespace App\Http\Controllers;

use App\Models\AddProduct;
use App\Models\Orders;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FarmerController extends Controller
{
    private function checkAuth()
    {
        return session()->has('loggedInFarmer');
    }

    public function ShowFarmerDashboard()
    {
        if (! $this->checkAuth()) {
            return redirect('/FarmerLogin');
        }

        return view('Farmer.FarmerDashboard');
    }

    public function ShowViewOrder()
    {
        if (! $this->checkAuth()) {
            return redirect('/FarmerLogin');
        }
        $farmer = session('loggedInFarmer');
        $orderList = Orders::with(['farmer', 'merchant'])->where('farmer_id', $farmer->id)->get();

        return view('Farmer.ViewOrder', compact('orderList'));
    }

    public function ShowManageCategory()
    {
        if (! $this->checkAuth()) {
            return redirect('/FarmerLogin');
        }
        $farmer = session('loggedInFarmer');
        $orderList = Orders::with(['farmer', 'merchant'])->where('farmer_id', $farmer->id)->get();
        $productList = AddProduct::where('farmer_id', $farmer->id)->get();

        return view('Farmer.ManageCategory', compact('orderList', 'productList'));
    }

    public function ShowAddProduct()
    {
        if (! $this->checkAuth()) {
            return redirect('/FarmerLogin');
        }
        $categories = ProductCategory::all();
        $product = new AddProduct;

        return view('Farmer.AddProduct', compact('categories', 'product'));
    }

    public function AddProduct(Request $request)
    {
        try {
            $farmer = session('loggedInFarmer');
            $storageFileName = null;

            if ($request->hasFile('Image')) {
                $file = $request->file('Image');
                $storageFileName = 'Product_Image_'.round(microtime(true) * 1000).$file->getClientOriginalName();
                $destinationPath = public_path('ProductImage');
                if (! file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $storageFileName);
            }

            $product = new AddProduct;
            $product->product_name = $request->input('productName') ?? $request->input('product_name');
            $product->category = $request->input('category');
            $product->quantity = (int) $request->input('quantity');
            $product->price_per_unit = (float) ($request->input('pricePerUnit') ?? $request->input('price_per_unit'));
            $product->offer_price = (float) ($request->input('offerPrice') ?? $request->input('offer_price', 0));
            $product->farmer_id = $farmer->id;
            $product->product_image = $storageFileName;
            $product->status = 'AVAILABLE';
            $product->save();

            return redirect('/Farmer/AddProduct')->with('msg', 'Product successfully added!!');
        } catch (\Exception $e) {
            return redirect('/Farmer/AddProduct')->with('msg', 'Error : '.$e->getMessage());
        }
    }

    public function ShowChangePassword()
    {
        if (! $this->checkAuth()) {
            return redirect('/FarmerLogin');
        }

        return view('Farmer.ChangePassword');
    }

    public function ChangePassword(Request $request)
    {
        try {
            $oldPass = $request->input('oldPassword');
            $newPass = $request->input('newPassword');
            $confirmPass = $request->input('confirmPassword');

            if ($newPass !== $confirmPass) {
                return redirect('/Farmer/ChangePassword')->with('msg', 'New Password and Confirm Password are not same!!');
            }

            $farmer = session('loggedInFarmer');
            $farmerUser = User::find($farmer->id);

            if ($farmerUser && ($oldPass === $farmerUser->password || Hash::check($oldPass, $farmerUser->password))) {
                $farmerUser->password = $confirmPass;
                $farmerUser->save();
                session()->forget('loggedInFarmer');

                return redirect('/FarmerLogin')->with('msg', 'Password Successfully Changed!!');
            } else {
                return redirect('/Farmer/ChangePassword')->with('msg', 'Invalid Old Password!!');
            }
        } catch (\Exception $e) {
            return redirect('/Farmer/ChangePassword')->with('msg', 'Error : '.$e->getMessage());
        }
    }

    public function logout()
    {
        session()->forget('loggedInFarmer');

        return redirect('/FarmerLogin')->with('msg', 'Logged out successfully!!');
    }
}
