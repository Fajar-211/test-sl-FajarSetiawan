<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Status extends Model
{
    /** @use HasFactory<\Database\Factories\StatusFactory> */
    use HasFactory;
    protected $fillable = ['status', 'kontrak'];
    public function Karyawan(): HasMany
    {
        return $this->hasMany(Karywan::class, 'status_id');
    }
}
