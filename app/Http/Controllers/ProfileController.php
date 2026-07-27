<?php

namespace App\Http\Controllers;

use App\Models\CabinetPeriod;
use App\Models\Department;
use App\Models\OrganizationProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    { {
            // Mengambil profil permanen himpunan (misal dari model OrganizationProfile)
            $organization = OrganizationProfile::first();

            // Mengambil daftar riwayat kabinet terdahulu (optional)
            $cabinetHistory = CabinetPeriod::orderBy('year', 'desc')->get();

            return view('pages.profile', compact('organization', 'cabinetHistory'));
        }
    }
}
