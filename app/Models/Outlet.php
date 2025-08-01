<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Outlet extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'nama_laundry',
        'alamat',
        'no_telepon',
        'email',
        'logo',
        'owner_id',
    ];

    // relasi ke user (pemilik / admin)
    public function users()
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

}