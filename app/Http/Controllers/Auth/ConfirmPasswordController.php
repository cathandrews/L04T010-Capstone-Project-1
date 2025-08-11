<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;

/*
 * This controller is responsible for handling password confirmation requests.
 * It uses the ConfirmsPasswords trait to provide the necessary functionality.
 */
class ConfirmPasswordController extends Controller
{    use ConfirmsPasswords;

    /**
     * Where to redirect users when the intended URL fails.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * This constructor applies the 'auth' middleware to ensure that only
     * authenticated users can access the password confirmation functionality.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
}
