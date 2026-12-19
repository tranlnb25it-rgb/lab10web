<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Bai 5. Controller
class MyController extends Controller
{
    // 5.1 - 5.3: xu ly nhieu bien voi Controller va truyen ra view test.blade.php
    public function index()
    {
        $title = "Đây là tiêu đề";
        $description = "Đây là dòng mô tả";
        $copyright = "Học Web SDC";

        return view('test')->with([
            'title' => $title,
            'description' => $description,
            'copyright' => $copyright,
        ]);
    }
}
