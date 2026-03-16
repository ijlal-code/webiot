<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\DeviceLog;

// Endpoint 1: Untuk menerima data dari ESP32
Route::post('/log', function (Request $request) {
    // Validasi data yang masuk
    $request->validate([
        'device_id' => 'required',
        'status' => 'required'
    ]);

    // Simpan ke database
    DeviceLog::create([
        'device_id' => $request->device_id,
        'status' => $request->status
    ]);

    return response()->json(['message' => 'Data berhasil disimpan dari ESP32!'], 201);
});

// Endpoint 2: Untuk diambil oleh Dashboard Web secara live
Route::get('/get-logs', function () {
    // Mengambil 10 data terbaru
    $logs = DeviceLog::orderBy('created_at', 'desc')->take(10)->get();
    return response()->json($logs);
});