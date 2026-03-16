<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceLog extends Model
{
    use HasFactory;

    // Mengizinkan pengisian kolom ini
    protected $fillable = ['device_id', 'status'];
}