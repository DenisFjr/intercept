<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * index
     *
     * @return View
     */
    public function index() : View
    {
        //get all products
        $users = User::latest()->paginate(10);

        //render view with products
        return view('admin.index', compact('users'));
    }
}
