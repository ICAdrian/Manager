<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class EmployeeAuthController extends Controller
{
    /**
     * Show the employee login form.
     */
    public function showLoginForm()
    {
        return Inertia::render('auth/EmployeeSignIn');
    }

    /**
     * Handle employee login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $employee = Employee::where('email', $request->email)
            ->where('status', 1) // Only active employees
            ->first();

        if (!$employee || !Hash::check($request->password, $employee->password ?? '')) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Store employee session
        $request->session()->put('employee_id', $employee->id);
        $request->session()->put('employee_name', $employee->name);
        $request->session()->put('employee_email', $employee->email);

        return redirect()->intended('/dashboard');
    }

    /**
     * Handle employee logout.
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['employee_id', 'employee_name', 'employee_email']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
