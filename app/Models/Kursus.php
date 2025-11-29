<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kursus extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang terkait
    protected $table = 'kursuses';

    // Menentukan primary key
    protected $primaryKey = 'id_kursus';

    // Pengaturan Primary Key
    public $incrementing = true;
    protected $keyType = 'int';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'instruktur_id',
        'judul',
        'deskripsi',
        'durasi',
        'hari',
        'gambar',
    ];

    // Mengaktifkan timestamps
    public $timestamps = true;

    /**
     * Get the instruktur that owns the Kursus.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function instruktur(): BelongsTo
    {
        // Relasi BelongsTo ke model Instruktur
        // foreign key 'instruktur_id' di tabel 'kursus' merujuk ke 'id_instruktur' di tabel 'instruktur'
        return $this->belongsTo(Instruktur::class, 'instruktur_id', 'id_instruktur');
    }

    /**
     * The peserta that belong to the Kursus (Many-to-Many).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function peserta(): BelongsToMany
    {
        // Relasi BelongsToMany ke model Peserta melalui tabel pivot 'peserta_kursus'
        // foreign key di pivot: 'kursus_id', related key di pivot: 'peserta_id'
        // ->withPivot('status') untuk mengambil kolom tambahan 'status' dari tabel pivot
        // ->withTimestamps() untuk mengambil kolom 'created_at' dan 'updated_at' dari tabel pivot
        return $this->belongsToMany(Peserta::class, 'peserta_kursus', 'kursus_id', 'peserta_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    /**
     * Get all of the pesertaKursus for the Kursus.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pesertaKursus(): HasMany
    {
        // Relasi HasMany ke model pivot PesertaKursus
        // Foreign key 'kursus_id' di tabel 'peserta_kursus' merujuk ke 'id_kursus' di tabel 'kursus'
        return $this->hasMany(PesertaKursus::class, 'kursus_id', 'id_kursus');
    }


}

