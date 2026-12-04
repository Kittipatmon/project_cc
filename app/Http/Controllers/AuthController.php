<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->has('auth_employee')) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'emp_code' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'emp_code.required' => 'กรุณากรอกรหัสพนักงาน',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
        ]);

        $loginKey = Str::lower(trim($credentials['emp_code']));
        $throttleKey = 'login:' . $loginKey . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput($request->only('emp_code'))
                ->withErrors([
                    'emp_code' => "พยายามเข้าสู่ระบบผิดพลาดหลายครั้ง กรุณารอ {$seconds} วินาทีแล้วลองใหม่อีกครั้ง",
                ]);
        }

        $employee = DB::connection('userkmlnew')
            ->table('employees as e')
            ->leftJoin('departments as d', 'e.dept_id', '=', 'd.id')
            ->where(function ($q) use ($credentials) {
                $code = trim($credentials['emp_code']);
                $q->where('e.emp_code', $code)->orWhere('e.username', $code);
            })
            ->select(
                'e.id',
                'e.emp_code',
                'e.firstname',
                'e.lastname',
                'e.email',
                'e.username',
                'e.password',
                'e.dept_id',
                'e.status',
                'e.role',
                'd.name as dept_name'
            )
            ->first();

        if (!$employee || $employee->status !== 'active' || empty($employee->password) || !Hash::check($credentials['password'], $employee->password)) {
            RateLimiter::hit($throttleKey, 60);
            return back()
                ->withInput($request->only('emp_code'))
                ->withErrors([
                    'emp_code' => 'รหัสพนักงานหรือรหัสผ่านไม่ถูกต้อง หรือบัญชีไม่ได้เปิดใช้งาน',
                ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $fullName = trim("{$employee->firstname} {$employee->lastname}");
        $request->session()->put('auth_employee', [
            'id' => (int) $employee->id,
            'emp_code' => $employee->emp_code,
            'full_name' => $fullName,
            'email' => $employee->email,
            'dept_id' => $employee->dept_id ? (int) $employee->dept_id : null,
            'dept_name' => $employee->dept_name ?? 'ไม่ระบุฝ่าย',
            'role' => $employee->role,
        ]);

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('auth_employee');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
