<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{

    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {

        $admin = Admin::where('username',$request->username)->first();

        if($admin && Hash::check($request->password,$admin->password)){

            session(['admin_id'=>$admin->id]);

            return redirect('/admin/products');

        }

        return back()->with('error','Invalid Login');
    }

    public function logout()
{
    session()->forget('admin');

    return redirect('/admin/login');
}

}
