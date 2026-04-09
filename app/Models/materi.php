<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class materi extends Model
{
    use HasFactory;
    
    protected $table = 'materi';

    protected $fillable = [
        'topik',
        'file_materi',
        'catatan'
    ];
}
