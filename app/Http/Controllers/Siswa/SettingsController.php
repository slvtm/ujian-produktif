<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('siswa.settings.index');
    }

    public function update(Request $request)
    {
        if ($request->has('tema')) {
            session(['tema' => $request->tema]);
        }
        if ($request->has('bahasa')) {
            session(['bahasa' => $request->bahasa]);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}