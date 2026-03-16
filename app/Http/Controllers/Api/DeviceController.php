<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceLog;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'device_id' => 'required',
            'status' => 'required'
        ]);

        // Simpan ke database
        DeviceLog::create([
            'device_id' => $request->device_id,
            'status' => $request->status
        ]);

        return response()->json(['message' => 'Data Berhasil Disimpan!'], 201);
    }
}