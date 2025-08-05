<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Filter extends Model {
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array {
        return [
            'user_id'        => 'string',
            'amenities'      => 'array',
            'garden_type_id' => 'array',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
