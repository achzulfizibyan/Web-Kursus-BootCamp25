<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peserta extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang terkait
    protected $table = 'pesertas';

    // Menentukan primary key
    protected $primaryKey = 'id_peserta';

    // Pengaturan Primary Key
    public $incrementing = true;
    protected $keyType = 'int';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'user_id',
        'no_telepon',
        'alamat',
        'jenis_kelamin',
    ];

    // Mengaktifkan timestamps
    public $timestamps = true;

    /**
     * Get the user that owns the Peserta.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        // Relasi BelongsTo ke model User
        // foreign key 'user_id' di tabel 'peserta' merujuk ke 'id_user' di tabel 'users'
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * The Kursus that belong to the Peserta (Many-to-Many).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function kursus(): BelongsToMany
    {
        // Relasi BelongsToMany ke model Kursus melalui tabel pivot 'peserta_kursus'
        // foreign key di pivot: 'peserta_id', related key di pivot: 'kursus_id'
        // ->withPivot('status') untuk mengambil kolom tambahan 'status' dari tabel pivot
        // ->withTimestamps() untuk mengambil kolom 'created_at' dan 'updated_at' dari tabel pivot
        return $this->belongsToMany(Kursus::class, 'peserta_kursus', 'peserta_id', 'kursus_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    /**
     * Get all of the pesertaKursus for the Peserta.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pesertaKursus(): HasMany
    {
        // Relasi HasMany ke model pivot PesertaKursus
        // Foreign key 'peserta_id' di tabel 'peserta_kursus' merujuk ke 'id_peserta' di tabel 'peserta'
        return $this->hasMany(PesertaKursus::class, 'peserta_id', 'id_peserta');
    }


}
