<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_user_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'loginName' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = trim($data['loginName']);
        $user = AdminUser::where('password', md5($data['password']))
            ->where(function ($q) use ($identifier) {
                $q->where('loginName', $identifier);
                if ($identifier !== '') {
                    $q->orWhere('email', $identifier);
                }
            })
            ->first();

        $matched = $user && (
            strcasecmp((string) $user->loginName, $identifier) === 0 ||
            (!empty($user->email) && strcasecmp((string) $user->email, $identifier) === 0)
        );

        if (!$matched) {
            return back()->withErrors(['loginName' => 'Invalid username/email or password.'])->withInput();
        }

        if ($user->status === 'blocked') {
            return back()->withErrors(['loginName' => 'Your account has been blocked. Contact administrator.']);
        }

        DB::table('logtbl')->insert([
            'userId' => $user->userId,
            'logDate' => now()->format('d-M-Y, H:i'),
            'logIp' => $request->ip(),
        ]);

        session([
            'admin_user_id' => $user->userId,
            'admin_name' => trim(($user->userTitle ?? '') . ' ' . ($user->userName ?: $user->loginName)),
            'admin_login' => $user->loginName,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        session()->forget(['admin_user_id', 'admin_name', 'admin_login']);
        return redirect()->route('admin.login')->with('success', 'You have been logged out.');
    }
}
