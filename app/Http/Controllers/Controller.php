<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

abstract class Controller extends \Illuminate\Routing\Controller
{
    use AuthorizesRequests;
}
