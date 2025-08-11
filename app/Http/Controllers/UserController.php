<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * UserController
 *
 * This controller handles user preferences and session management.
 */
class UserController extends Controller
{
    /**
     * Store user preferences in the session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storePreferences(Request $request)
    {
        $request->validate([
            'theme' => 'required|string|max:255',
            'language' => 'required|string|max:255',
        ]);
        // Store preferences in the session
        $request->session()->put('theme', $request->theme);
        $request->session()->put('language', $request->language);
        return back()->with('success', 'Preferences saved successfully.');
    }

    /**
     * Retrieve user preferences from the session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function getPreferences(Request $request)
    {
        // Retrieve preferences from the session
        $theme = $request->session()->get('theme', 'default');
        $language = $request->session()->get('language', 'en');
        return view('user.preferences', compact('theme', 'language'));
    }

    /**
     * Clear user preferences from the session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clearPreferences(Request $request)
    {
        // Delete preferences from the session
        $request->session()->forget('theme');
        $request->session()->forget('language');
        return back()->with('success', 'Preferences cleared successfully.');
    }
}
