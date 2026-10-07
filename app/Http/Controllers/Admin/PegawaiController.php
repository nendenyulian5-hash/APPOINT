<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');
    $selectedBidang = $request->input('bidang');

    $bidangList = collect(config('bidang'));

    $query = User::where('role', 'pegawai');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('nip', 'like', "%{$search}%")
                ->orWhere('nrp', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    if ($selectedBidang) {
        $query->where('bidang', $selectedBidang);
    }

    $pegawai = $query->orderBy('bidang')
        ->orderBy('name')
        ->get()
        ->groupBy(fn ($user) => $user->bidang ?: 'Belum ditentukan');

    return view('admin.pegawai.index', compact(
        'pegawai',
        'bidangList',
        'search',
        'selectedBidang'
    ));
}
}