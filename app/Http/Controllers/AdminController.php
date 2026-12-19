<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    // Kiem tra da dang nhap chua, chua thi quay ve trang /admin
    public function AuthLogin()
    {
        $admin_id = Session::get('admin_id');
        if ($admin_id) {
            return Redirect::to('dashboard');
        } else {
            return Redirect::to('admin')->send();
        }
    }

    // Trang dang nhap
    public function index()
    {
        return view('admin_login');
    }

    // Trang dashboard (phai dang nhap moi xem duoc)
    public function show_dashboard()
    {
        $this->AuthLogin();
        return view('admin.dashboard')->with([
            'totalNews'   => DB::table('news')->count(),
            'totalAdmins' => DB::table('tbl_admin')->count(),
        ]);
    }

    // Xu ly form dang nhap
    public function dashboard(Request $request)
    {
        $admin_email = $request->admin_email;
        $admin_password = md5($request->admin_password);

        $result = DB::table('tbl_admin')
            ->where('admin_email', $admin_email)
            ->where('admin_password', $admin_password)
            ->first();

        if ($result) {
            Session::put('admin_name', $result->admin_name);
            Session::put('admin_id', $result->admin_id);
            return Redirect::to('/dashboard');
        } else {
            Session::put('message', 'Mật khẩu hoặc email không đúng, nhập lại nhé');
            return Redirect::to('/admin');
        }
    }

    // Dang xuat
    public function logout()
    {
        Session::put('admin_name', null);
        Session::put('admin_id', null);
        return Redirect::to('/admin');
    }
}
