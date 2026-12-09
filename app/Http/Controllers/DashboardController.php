<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
{
    $name = "Abdullah";
    $role = "Admin";

    return view('dashboard', compact('name', 'role'));
}
}