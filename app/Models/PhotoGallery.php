<?php

namespace App\Models;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhotoGallery extends Model {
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
            'user_id'     => 'string',
            'property_id' => 'string',
        ];
    }

    public function property(): BelongsTo {
        return $this->belongsTo(Property::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
