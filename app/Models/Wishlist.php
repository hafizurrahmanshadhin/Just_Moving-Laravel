<?php

namespace App\Models;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array {
        return [
            'user_id'     => 'string',
            'property_id' => 'string',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function property(): BelongsTo {
        return $this->belongsTo(Property::class);
    }
}
