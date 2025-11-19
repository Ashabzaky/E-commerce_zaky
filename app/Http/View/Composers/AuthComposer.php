<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AuthComposer
{
    public function compose(View $view)
    {
        $view->with('authUser', Auth::user());
    }
}