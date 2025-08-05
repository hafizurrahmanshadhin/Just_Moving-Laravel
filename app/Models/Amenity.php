<?php

namespace App\Models;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Amenity extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id',
        'slug',
        'amenity',
    ];

    protected $hidden = [
        'id',
        'property_id',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'property_id' => 'string',
        ];
    }

    public function property(): BelongsTo {
        return $this->belongsTo(Property::class);
    }
}
