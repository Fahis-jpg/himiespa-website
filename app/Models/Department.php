<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi ke Kabinet
    public function cabinetPeriod(): BelongsTo
    {
        return $this->belongsTo(CabinetPeriod::class);
    }

    // Relasi mengambil Induk Bidang (Parent)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    // Relasi mengambil daftar Divisi di bawah Bidang ini (Children)
    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public function executives(): HasMany
    {
        return $this->hasMany(Executive::class);
    }

    public function Programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }
}
