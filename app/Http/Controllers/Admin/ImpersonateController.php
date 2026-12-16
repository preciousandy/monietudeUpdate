<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ImpersonateController extends Controller
{
    public function impersonate($id)
    {
        $targetUser = User::findOrFail($id);

        if (!session()->has('impersonator_admin_id')) {
            session()->put('impersonator_admin_id', Auth::id());
        }

        // Mark login & OTP as verified for admin impersonation so no OTP is ever sent to the user
        session()->put('login_verified', true);
        session()->put('otp_verified', true);

        Auth::login($targetUser);

        return redirect()->route('home')->with('success', 'Logged in as ' . $targetUser->name);
    }

    public function stopImpersonating()
    {
        if (session()->has('impersonator_admin_id')) {
            $adminId = session()->pull('impersonator_admin_id');
            Auth::loginUsingId($adminId);

            return redirect()->route('admin.users.index')->with('success', 'Returned to Admin Dashboard');
        }

        return redirect()->route('home');
    }
}
