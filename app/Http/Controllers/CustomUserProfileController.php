<?php

namespace App\Http\Controllers;

use App\Models\MealType;
use App\Models\MenuItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Features;
use Laravel\Jetstream\Jetstream;
use Laravel\Jetstream\Http\Controllers\Inertia\UserProfileController;

class CustomUserProfileController extends UserProfileController
{
    public function show(Request $request)
    {
        $this->validateTwoFactorAuthenticationState($request);

        return Jetstream::inertia()->render($request, 'Profile/Show', [
            'confirmsTwoFactorAuthentication' => Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm'),
            'sessions' => $this->sessions($request)->all(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => fn() => Notification::select('id', 'name', 'staff')->get(),
            'user' => Auth::user()?->load('family', 'family.staff', 'family.students', 'notifications'),
            'meat_types' => MenuItem::MEAT_TYPES,
        ]);
    }
}
