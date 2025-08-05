<?php

namespace App\Models;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'property_id',
        'schedule_date',
        'schedule_time',
        'short_details',
        'recipient_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'user_id'       => 'string',
            'property_id'   => 'string',
            'schedule_date' => 'date',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function property(): BelongsTo {
        return $this->belongsTo(Property::class);
    }

    public function recipient(): BelongsTo {
        return $this->belongsTo(User::class, 'recipient_id');
    }
}
