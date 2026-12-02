<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PermissionTestController extends Controller
{
    /**
     * Page for users who can create properties.
     */
    public function createProperty()
    {
        return view('permissions.create-property', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Page for users who can manage users.
     */
    public function manageUsers()
    {
        return view('permissions.manage-users', [
            'user' => Auth::user(),
        ]);
    }
}