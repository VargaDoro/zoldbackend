<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bejegyzes extends Model
{
    /** @use HasFactory<\Database\Factories\BejegyzesFactory> */
    use HasFactory;
    protected $fillable = ['tevekenyseg_id', 'osztaly_nev', 'allapot'];
    
    public function tevekenyseg()
    {
        return $this->belongsTo(Tevekenyseg::class);
    }
}
