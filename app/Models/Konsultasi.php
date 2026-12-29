<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Konsultasi extends Model
{
    protected $table = 'konsultasis';

    protected $fillable = ['model_macbook', 'hasil_kerusakan_id', 'status_diagnosis'];

    /**
     * Kerusakan utama (kolom lama — dipertahankan untuk kompatibilitas)
     */
    public function kerusakan(): BelongsTo
    {
        return $this->belongsTo(Kerusakan::class, 'hasil_kerusakan_id');
    }

    /**
     * Semua kerusakan hasil diagnosis (bisa lebih dari satu)
     */
    public function kerusakans(): BelongsToMany
    {
        return $this->belongsToMany(
            Kerusakan::class,
            'konsultasi_kerusakans',
            'konsultasi_id',
            'kerusakan_id'
        )->with(['penyebabs', 'solusIs']);
    }

    /**
     * Gejala yang dipilih customer
     */
    public function gejalas(): BelongsToMany
    {
        return $this->belongsToMany(
            Gejala::class,
            'konsultasi_gejalas',
            'konsultasi_id',
            'gejala_id'
        );
    }
}
