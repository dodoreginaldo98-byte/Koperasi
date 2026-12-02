<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $table = 'anggotas';

    protected $fillable = [
        'no_anggota',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'email',
        'tanggal_bergabung',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_bergabung' => 'date',
        ];
    }

    public function simpanan(): HasMany
    {
        return $this->hasMany(Simpanan::class, 'anggota_id');
    }

    public function pinjaman(): HasMany
    {
        return $this->hasMany(Pinjaman::class, 'anggota_id');
    }
   public function getWaNumberAttribute(): ?string
{
    $no = preg_replace('/\D/', '', (string) $this->no_hp);

    if ($no === '') {
        return null;
    }

    if (str_starts_with($no, '0')) {
        return '62' . substr($no, 1);
    }

    if (str_starts_with($no, '8')) {
        return '62' . $no;
    }

    return $no;
}

}