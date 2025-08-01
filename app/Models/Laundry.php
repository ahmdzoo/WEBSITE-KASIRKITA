<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $nama_laundry
 * @property string $alamat
 * @property string $no_telepon
 * @property string $email
 * @property string|null $logo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereNamaLaundry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereNoTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Laundry whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Laundry extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_laundry',
        'alamat',
        'no_telepon',
        'email',
        'logo',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function outlets()
    {
        return $this->hasMany(Outlet::class);
    }
}