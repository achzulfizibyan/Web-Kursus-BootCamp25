<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instruktur extends Model
{
    use HasFactory;

    // Menentukan primary key dari tabel
    protected $primaryKey = 'id_instruktur';

    // Menentukan apakah primary key adalah auto-incrementing
    public $incrementing = true;

    // Menentukan tipe data untuk primary key
    protected $keyType = 'int';

    // Menentukan kolom mana yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'user_id',
        'bidang_keahlian',
        'keahlian_id',
        'no_telepon',
        'jenis_kelamin',
    ];

    // Menentukan apakah model harus menggunakan kolom timestamps (created_at dan updated_at)
    public $timestamps = true;

    /**
     * Get the user that owns the Instruktur.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        // Mendefinisikan relasi BelongsTo ke model User
        // Dengan foreign key 'user_id' di tabel instruktur, dan local key 'id_user' di tabel users
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Get all of the kursus for the Instruktur.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function kursus(): HasMany
    {
        // Mendefinisikan relasi HasMany ke model Kursus
        // Dengan foreign key 'instruktur_id' di tabel kursus, dan local key 'id_instruktur' di tabel instruktur
        return $this->hasMany(Kursus::class, 'instruktur_id', 'id_instruktur');
    }

    public function keahlian()
    {
        return $this->belongsTo(Keahlian::class, 'keahlian_id');
    }

}
