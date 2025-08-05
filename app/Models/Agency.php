<?php

namespace App\Models;

use App\Models\AgentInformation;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Agency extends Model {
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
        'password',
    ];

    protected function casts(): array {
        return [
            'user_id' => 'string',
        ];
    }

    public function agentInformation(): HasOne {
        return $this->hasOne(AgentInformation::class);
    }

    public function properties(): HasMany {
        return $this->hasMany(Property::class);
    }
}
