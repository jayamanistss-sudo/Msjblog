<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UserAuth extends Controller
{
    public function index()
    {
        $roles = Role::all();

        if ($roles->isEmpty()) {
            return response()->json(['message' => 'No roles found'], 404);
        }

        return view('index', compact('roles'));
    }

    public function Register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email_id',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'info',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::create([
            'full_name' => $request->name,
            'email_id' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id,
        ]);

        $mail = new MailController();
        $mail->WelcomeMail($user->email_id, $user->full_name);

        return response()->json([
            'status' => 'success',
            'message' => 'User created successfully',
        ]);
    }

    public function Login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|email|exists:users,email_id',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'info',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::where('email_id', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'danger',
                'message' => 'Invalid email or password',
            ], 401);
        }

        $request->session()->put('user_id', $user->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Login successful',
            'user' => $user,
        ]);
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
