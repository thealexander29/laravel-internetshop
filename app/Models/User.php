<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;
    const ROLE_USER = 'user';
    const ROLE_MANAGER = 'manager';
    const ROLE_ADMIN = 'admin';
    const ROLE_SUPERADMIN = 'superadmin';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $guarded = false;

    static function getGenders(): array
    {
        return [
            self::GENDER_MALE   => 'Мужской',
            self::GENDER_FEMALE => 'Женский',
        ];
    }

    static function getGendersCollection(): Collection
    {
        $genders = [];
        foreach (self::getGenders() as $genderId => $genderTitle) {
            $genders[] = (object)[
                'id'    => $genderId,
                'title' => $genderTitle,
            ];
        }
        return collect($genders);
    }

    public function getGenderTitleAttribute(): string
    {
        return self::getGenders()[$this->gender] ?? 'Не указан';
    }

    static function getRoles(): array
    {
        return [
            self::ROLE_USER       => self::ROLE_USER,
            self::ROLE_MANAGER    => self::ROLE_MANAGER,
            self::ROLE_ADMIN      => self::ROLE_ADMIN,
            self::ROLE_SUPERADMIN => self::ROLE_SUPERADMIN,
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_SUPERADMIN], true) !== false;
    }

    public function isManager(): bool
    {
        return in_array($this->role, [self::ROLE_MANAGER, self::ROLE_ADMIN, self::ROLE_SUPERADMIN], true) !== false;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function increaseBalance(int $balance): bool
    {
        return $this->update([
            'balance' => $this->balance + $balance,
        ]);
    }

    public function decreaseBalance(int $balance): bool
    {
        return $this->update([
            'balance' => $this->balance - $balance,
        ]);
    }
}
