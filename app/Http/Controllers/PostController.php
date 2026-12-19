<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Bai 8. Validation form
// php artisan make:controller PostController --resource
class PostController extends Controller
{
    // Hien thi form nhap
    public function create()
    {
        return view('admin.create');
    }

    // Kiem tra du lieu nhap tu form
    public function store(Request $request)
    {
        // 8.3 - 8.4: cac rule validation
        $rules = [
            'title' => 'required|string|min:5|max:255',
            'email' => 'required|email',
            'description' => 'required|min:10|max:255',
        ];

        // 8.5: tuy chinh noi dung loi bang tieng Viet
        $messages = [
            'title.required' => 'Tiêu đề không được để trống',
            'title.min' => 'Tiêu đề phải có ít nhất :min ký tự',
            'title.max' => 'Tiêu đề không được quá :max ký tự',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'description.required' => 'Mô tả không được để trống',
            'description.min' => 'Mô tả phải có ít nhất :min ký tự',
            'description.max' => 'Mô tả không được quá :max ký tự',
        ];

        $data = $request->validate($rules, $messages);

        // Du lieu hop le: luu vao bang news
        DB::table('news')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/admin/create')->with('success', 'Thêm bài viết thành công!');
    }
}
