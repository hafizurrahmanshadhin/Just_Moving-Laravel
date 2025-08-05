<?php

namespace App\Models;

use App\Models\AgentInformation;
use App\Models\Filter;
use App\Models\FirebaseToken;
use App\Models\PasswordReset;
use App\Models\PhotoGallery;
use App\Models\Property;
use App\Models\PropertyOffer;
use App\Models\Schedule;
use App\Models\Speciality;
use App\Models\SpecialityUser;
use App\Models\Valuation;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject {
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
        'otp_verified_at',
        'apple_id',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function getJWTIdentifier() {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array {
        return [];
    }

    public function passwordReset(): HasOne {
        return $this->hasOne(PasswordReset::class, 'email', 'email');
    }

    public function agentInformation(): HasOne {
        return $this->hasOne(AgentInformation::class);
    }

    public function specialities(): BelongsToMany {
        return $this->belongsToMany(Speciality::class, 'speciality_users');
    }

    public function specialityUsers(): HasMany {
        return $this->hasMany(SpecialityUser::class);
    }

    public function photoGalleries(): HasMany {
        return $this->hasMany(PhotoGallery::class);
    }

    public function properties(): HasMany {
        return $this->hasMany(Property::class);
    }

    public function wishlists(): HasMany {
        return $this->hasMany(Wishlist::class);
    }

    public function offers(): HasMany {
        return $this->hasMany(PropertyOffer::class);
    }

    public function filter(): HasOne {
        return $this->hasOne(Filter::class);
    }

    public function valuations(): HasMany {
        return $this->hasMany(Valuation::class);
    }

    public function schedules(): HasMany {
        return $this->hasMany(Schedule::class);
    }

    public function schedulesReceived(): HasMany {
        return $this->hasMany(Schedule::class, 'recipient_id');
    }

    public function firebaseTokens(): HasMany {
        return $this->hasMany(FirebaseToken::class);
    }
}
