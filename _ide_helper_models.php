<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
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
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outlet> $outlets
 * @property-read int|null $outlets_count
 */
	class Laundry extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $tenant_id
 * @property string $nama_laundry
 * @property string $alamat
 * @property string $no_telepon
 * @property string $email
 * @property string|null $logo
 * @property int $owner_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $tenant
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereNamaLaundry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereNoTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereTenantId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outlet whereUpdatedAt($value)
 */
	class Outlet extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \App\Enums\UserRoleEnum $role
 * @property int|null $tenant_id
 * @property string|null $no_whatsapp
 * @property string|null $alamat
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNoWhatsapp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTenantId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \App\Models\Outlet|null $outlet
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\Laundry|null $tenant
 */
	class User extends \Eloquent {}
}

