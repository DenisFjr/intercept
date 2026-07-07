<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index() {
    // Logika statistik bisa ditaruh di sini nanti
    return view('admin.dashboard');
}
}
