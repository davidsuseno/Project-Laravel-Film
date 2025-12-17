<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index'); // pastikan file view ini ada
    }

    public function datatable()
    {
        return view('admin.datatable'); // atau sesuaikan view-nya
    }
}
