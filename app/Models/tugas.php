<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';
    protected $fillable = [
        'judul',
        'file_tugas',
        'file_jawaban',
        'catatan',
        'deadline',
        'status',
    ];
}
