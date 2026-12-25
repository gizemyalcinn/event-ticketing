<?php

namespace App\Http\Controllers;

use App\Services\AccountCloser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** The signed-in person's own account: what we know about them, and deleting it. */
class AccountController extends Controller
{
    public function show(Request $request): View
    {
        return view('account.show', ['user' => $request->user()->load('roles')]);
    }

    public function destroy(Request $request, AccountCloser $accounts): RedirectResponse
    {
        // The password again: an unlocked phone on a table is not consent.
        $request->validate(['password' => ['required', 'string', 'current_password']]);

        $accounts->close($request->user());

        // Not logout(): that would save the user we have just deleted.
        Auth::guard('web')->logoutCurrentDevice();

        $locale = $request->session()->get('locale');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($locale) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->route('home')->with('status', __('Your account has been deleted.'));
    }
}
