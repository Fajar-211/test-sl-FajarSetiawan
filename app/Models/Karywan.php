<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Karywan extends Model
{
    /** @use HasFactory<\Database\Factories\KarywanFactory> */
    use HasFactory;
    protected $fillable = ['nama', 'slug', 'email', 'usia', 'alamat', 'profile', 'avatar', 'status_id', 'jabatan_id'];
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
