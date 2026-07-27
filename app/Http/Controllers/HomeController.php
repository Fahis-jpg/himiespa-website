<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CabinetPeriod;
use App\Models\OrganizationProfile;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\WorkProgram;
use App\Models\Department;
use App\Models\Product;
use App\Models\Gallery;


class HomeController extends Controller
{
    public function index()
    {
        // 1. Kabinet & Profil
        $activeCabinet = CabinetPeriod::where('is_active', true)->first();
        $profile = OrganizationProfile::first();

        // 2. Bidang Utama beserta Divisi (Parent-Child) & Pengurus
        $departments = Department::with(['children', 'executives'])
            ->where('cabinet_period_id', $activeCabinet?->id)
            ->whereNull('parent_id')
            ->get();

        //3 kegiatan terbaru
        $latestPosts = Post::with('category')
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        //proker unggulan/terbaru
        $feturedPrograms = Program::latest()->take(4)->get();

        //partner/sponsor
        $partners = Partner::all();

        $products = Product::where('is_available', true)->take(4)->get();

        $activityPhotos = Gallery::with('images')
            ->latest()
            ->get()
            ->pluck('images') // Mengambil koleksi gambar dari setiap galeri
            ->flatten()       // Menggabungkan array berlapik menjadi satu baris array
            ->pluck('image_path') // Mengambil value kolom image_path
            ->take(4)          // Ambil 4 foto saja
            ->toArray();

        return view('pages.home', compact('activeCabinet', 'profile', 'departments', 'latestPosts', 'feturedPrograms', 'partners', 'activityPhotos'));
    }

    public function profile()
    {
        $profile = OrganizationProfile::first();
        $activeCabinet = CabinetPeriod::where('is_active', true)->first();

        return view('pages.profile', compact('profile', 'activeCabinet'));
    }
}
