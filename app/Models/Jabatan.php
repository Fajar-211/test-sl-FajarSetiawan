<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jabatan extends Model
{
    /** @use HasFactory<\Database\Factories\JabatanFactory> */
    use HasFactory;
    protected $fillable = ['jabatan', 'gaji'];
    public function Karyawan(): HasMany
    {
        return $this->hasMany(Karywan::class, 'jabatan_id');
    }
}
