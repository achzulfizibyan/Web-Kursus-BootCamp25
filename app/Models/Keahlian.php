<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keahlian extends Model
{
    use HasFactory;
    public function instrukturs()
{
    return $this->hasMany(Instruktur::class);
}

    protected $fillable = ['nama_keahlian'];
}
