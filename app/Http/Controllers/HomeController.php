<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * HomeController
 *
 * This controller handles the logic for the home page of the application.
 * It ensures that only authenticated users can access the home page.
 */
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
}
