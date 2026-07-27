<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;

class WorkProgramController extends Controller
{
    public function index()
    {
        $workPrograms = Program::with('department')
            ->latest()
            ->get();

        return view('pages.work-programs', compact('workPrograms'));
    }
}
