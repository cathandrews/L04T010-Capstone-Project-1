<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Base Controller
 *
 * This controller serves as a base for other controllers in the application.
 * It includes traits for authorization and validation.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}

