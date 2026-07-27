<?php

namespace App\Http\Controllers;

use App\Models\Partner; // Sesuaikan dengan nama Model kamu

class HomeController extends Controller
{
    public function index()
    {
        // Ambil partner yang statusnya aktif/true (jika ada kolom status/is_active)
        $partners = Partner::where('is_active', true)->get();
        // Atau jika tidak ada filter status: $partners = Partner::all();

        return view('welcome', compact('partners'));
    }
}
