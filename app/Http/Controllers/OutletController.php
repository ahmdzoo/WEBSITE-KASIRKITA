<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OutletController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_laundry' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
            'email' => 'nullable|email',
            'logo' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();

        // Simpan outlet dengan tenant_id = user.id
        $outlet = Outlet::create([
            'tenant_id' => $user->id,
            'nama_laundry' => $request->nama_laundry,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'owner_id' => $user->id,
        ]);

        // Tidak perlu update tenant_id user
        return response()->json([
            'message' => 'Outlet berhasil dibuat.',
            'outlet' => $outlet,
        ], 201);
    }


    public function index()
    {
        $user = Auth::user();

        $outlets = Outlet::where('owner_id', $user->id)->get();

        return response()->json(['data' => $outlets]);
    }


    public function getOwnedOutlets()
    {
        $user = auth::user();

        $outlets = Outlet::where('owner_id', $user->id)->get();

        return response()->json([
            'success' => true,
            'data' => $outlets
        ]);
    }


}