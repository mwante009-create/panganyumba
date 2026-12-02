<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class RoleTestController extends Controller
{
    /**
     * Tenant area.
     */
    public function tenant()
    {
        return view('roles.tenant', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Owner area.
     */
    public function owner()
    {
        return view('roles.owner', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Agent area.
     */
    public function agent()
    {
        return view('roles.agent', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Property Manager area.
     */
    public function propertyManager()
    {
        return view('roles.property-manager', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Admin area.
     */
    public function admin()
    {
        return view('roles.admin', [
            'user' => Auth::user(),
        ]);
    }
}