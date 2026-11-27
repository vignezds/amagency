<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class HomeController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('orders.create');
    }
}
