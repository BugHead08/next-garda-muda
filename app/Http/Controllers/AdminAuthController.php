<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    private const ADMIN_ID = 'admin';
    private const ADMIN_PASSWORD = 'admin';

    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('admin_logged_in') === true) {
            return redirect()->route('admin.index');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'id' => trim((string) $request->input('id', '')),
        ]);

        $validated = $request->validate([
            'id' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'id.required' => 'ID wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (hash_equals(self::ADMIN_ID, $validated['id']) && hash_equals(self::ADMIN_PASSWORD, $validated['password'])) {
            $request->session()->regenerate();
            $request->session()->put([
                'admin_logged_in' => true,
                'admin_id' => $validated['id'],
            ]);

            return redirect()->intended(route('admin.index'));
        }

        return back()
            ->withInput($request->only('id'))
            ->with('error', 'ID atau password salah.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_logged_in', 'admin_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}