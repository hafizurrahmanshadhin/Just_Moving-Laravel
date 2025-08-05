<?php

namespace App\Models;

use App\Models\Speciality;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialityUser extends Model {
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array {
        return [
            'user_id'       => 'string',
            'speciality_id' => 'string',
        ];
    }

    public function specialities(): HasMany {
        return $this->hasMany(Speciality::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
