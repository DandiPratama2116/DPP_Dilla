<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $admin = DB::table('admins')
            ->where('username', $request->username)
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'Username atau password salah');
        }

        // Record Login Time
        DB::table('admins')
            ->where('id', $admin->id)
            ->update(['last_login_at' => now()]);

        Session::put('admin_id', $admin->id);
        Session::put('admin_username', $admin->username);

        return redirect('/admin/tempat');
    }

    public function logout()
    {
        // Record Logout Time
        if (Session::has('admin_id')) {
            DB::table('admins')
                ->where('id', Session::get('admin_id'))
                ->update(['last_logout_at' => now()]);
        }

        Session::flush();
        return redirect()->route('admin.login');
    }
}
