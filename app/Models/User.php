<?php

namespace App\Models;

use App\Http\Filters\UserFilter;
use App\Models\Traits\WithFilterData;
use App\Services\User\UserService;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use CanResetPassword;
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use WithFilterData;

    private const ENTITY_NAME = 'user';
    private const AVAILABLE_SORTS = [
        'id',
        'name',
        'surname',
        'patronymic',
        'email',
        'role',
        'balance',
        'created_at',
        'updated_at',
        'email_verified_at',
    ];
    public const GENDER_MALE = 1;
    public const GENDER_FEMALE = 2;
    public const ROLE_USER = 'user';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPERADMIN = 'superadmin';
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $guarded = false;
    private ?UserService $userService = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    private function initService(): void
    {
        $this->userService = new UserService($this);
    }

    public function getService(): UserService
    {
        if ($this->userService === null) {
            $this->initService();
        }
        return $this->userService;
    }

    public static function getFilter(array $data): UserFilter
    {
        return app()->make(UserFilter::class, ['queryParams' => array_filter($data)]);
    }

    public static function getGenders(): array
    {
        return [
            self::GENDER_MALE   => 'Мужской',
            self::GENDER_FEMALE => 'Женский',
        ];
    }

    public static function getGendersCollection(): Collection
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

    public static function getRoles(): array
    {
        return [
            self::ROLE_USER       => self::ROLE_USER,
            self::ROLE_MANAGER    => self::ROLE_MANAGER,
            self::ROLE_ADMIN      => self::ROLE_ADMIN,
            self::ROLE_SUPERADMIN => self::ROLE_SUPERADMIN,
        ];
    }

    public static function getDefaultRole(): string
    {
        return self::ROLE_USER;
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

    public function getSubscriptions(): Collection
    {
        return $this->getService()->getUserSubscriptions();
    }

    public function getSubscriptionTypes(): Collection
    {
        return $this->getService()->getSubscriptionTypes();
    }

    public function getSubscriptionTitlesAttribute(): string
    {
        $subscriptionTitles = [];
        $subscriptions = $this->getSubscriptions()->toArray();
        $subscriptionTypes = $this->getSubscriptionTypes()->toArray();
        foreach ($subscriptionTypes as $code => $title) {
            if (empty($subscriptions[$code]) === false) {
                $subscriptionTitles[] = $title;
            }
        }
        return implode(', ', $subscriptionTitles);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function productReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }
}
