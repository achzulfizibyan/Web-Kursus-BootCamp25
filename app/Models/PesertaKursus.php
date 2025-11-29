<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaKursus extends Model
{
    protected $table = 'peserta_kursuses';
    protected $primaryKey = 'id_peserta_kursus';

    protected $fillable = [
        'peserta_id',
        'kursus_id',
        'status'
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id', 'id_peserta');
    }

    public function kursus()
    {
        return $this->belongsTo(Kursus::class, 'kursus_id', 'id_kursus');
    }
}