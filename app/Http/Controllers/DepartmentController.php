<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CabinetPeriod;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        // 1. Ambil Kabinet Aktif
        $activeCabinet = CabinetPeriod::where('is_active', true)->first();

        // 2. Jika tidak ada kabinet aktif, kembalikan collection kosong agar halaman tidak error
        if (!$activeCabinet) {
            return view('pages.departments', [
                'activeCabinet' => null,
                'departments' => collect([])
            ]);
        }

        // 3. Ambil Bidang Utama, Anak Divisi, beserta Pengurus di tiap tingkatan
        $departments = Department::where('cabinet_period_id', $activeCabinet->id)
            ->whereNull('parent_id')
            ->with([
                'executives',
                'children.executives'
            ])
            ->orderBy('id', 'asc') // <-- Diubah dari 'order' menjadi 'id'
            ->get();

        return view('pages.departments', compact('departments', 'activeCabinet'));
    }
}
