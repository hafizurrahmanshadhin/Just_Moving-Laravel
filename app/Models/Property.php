<?php

namespace App\Models;

use App\Models\Agency;
use App\Models\AgentInformation;
use App\Models\Amenity;
use App\Models\GardenType;
use App\Models\PhotoGallery;
use App\Models\PropertyDocument;
use App\Models\PropertyOffer;
use App\Models\PropertyType;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model {
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'user_id'          => 'string',
            'agency_id'        => 'string',
            'property_type_id' => 'string',
            'bedroom'          => 'string',
            'bathroom'         => 'string',
            'property_size'    => 'string',
            'garden_size'      => 'string',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo {
        return $this->belongsTo(Agency::class);
    }

    public function propertyType(): BelongsTo {
        return $this->belongsTo(PropertyType::class, 'property_type_id');
    }

    public function gardenType(): BelongsTo {
        return $this->belongsTo(GardenType::class, 'garden_type_id');
    }

    public function photoGalleries(): HasMany {
        return $this->hasMany(PhotoGallery::class);
    }

    public function propertyDocuments(): HasMany {
        return $this->hasMany(PropertyDocument::class);
    }

    public function amenities(): HasMany {
        return $this->hasMany(Amenity::class);
    }

    public function wishlists(): HasMany {
        return $this->hasMany(Wishlist::class);
    }

    public function offers(): HasMany {
        return $this->hasMany(PropertyOffer::class);
    }

    public function agent(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agentInformation(): HasOneThrough {
        return $this->hasOneThrough(AgentInformation::class, User::class, 'id', 'user_id', 'user_id', 'id');
    }

    public function schedules(): HasMany {
        return $this->hasMany(Schedule::class);
    }
}
