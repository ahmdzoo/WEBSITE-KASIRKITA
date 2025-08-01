<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Http\Controllers\OutletController;
use App\Enums\UserRoleEnum;
use App\Models\Outlet;


class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        // 💡 Role yang diizinkan login via mobile/API
        $allowedRoles = [
            UserRoleEnum::Admin,
            UserRoleEnum::Kasir,
            UserRoleEnum::Produksi,
            UserRoleEnum::Kurir,
            UserRoleEnum::Pelanggan,
            UserRoleEnum::Owner
        ];

        if (!in_array($user->role, $allowedRoles)) {
            Auth::logout();
            return response()->json([
                'message' => 'Role tidak diizinkan untuk login.',
            ], 403);
        }

        $token = $user->createToken('auth_token', [$user->role->value])->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'tenant_id' => $user->tenant_id,
            ],
            'has_outlet' => $user->tenant_id !== null,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }


    public function registerOwner(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => UserRoleEnum::Owner, // ← ubah ke Owner
            'tenant_id' => null, // bisa diisi nanti saat owner buat outlet
        ]);

        return response()->json([
            'message' => 'Owner berhasil didaftarkan.',
            'user' => $user,
        ], 201);
    }



    // app/Http/Controllers/AuthController.php
    public function checkOutletStatus(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $outlets = Outlet::where('tenant_id', $user->tenant_id)->get();

        if ($outlets->isEmpty()) {
            return response()->json([
                'status' => 'no_outlet',
                'message' => 'Anda belum memiliki outlet.'
            ]);
        }

        return response()->json([
            'status' => 'has_outlets',
            'outlets' => $outlets
        ]);
    }

    public function selectOutlet(Request $request)
    {
        $request->validate([
            'outlet_id' => 'required|exists:outlets,id'
        ]);

        $user = $request->user();
        $outlet = Outlet::find($request->outlet_id);

        // Pastikan outlet milik tenant yang sesuai
        if ($outlet->tenant_id !== $user->tenant_id) {
            return response()->json(['message' => 'Outlet tidak valid.'], 403);
        }

        $user->current_outlet_id = $outlet->id;
        $user->save();

        return response()->json(['message' => 'Outlet berhasil dipilih.']);
    }



}