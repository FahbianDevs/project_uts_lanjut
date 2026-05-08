<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Magang;
use App\Models\Perusahaan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'perusahaan' => Perusahaan::count(),
            'magang' => Magang::count(),
            'users' => User::count(),
            'dokumen' => Dokumen::count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
