<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * LegalController
 *
 * This controller handles the logic for displaying legal information.
 */
class LegalController extends Controller
{
    /**
     * Display the legal page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('legal.index');
    }
}
