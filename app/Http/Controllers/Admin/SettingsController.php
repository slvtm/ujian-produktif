<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        // Simpan pengaturan aplikasi ke database atau file config
        // Contoh: simpan ke session atau table settings
        
        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}