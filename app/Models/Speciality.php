<?php

namespace App\Models;

use App\Models\SpecialityUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Speciality extends Model {
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class, 'speciality_users');
    }

    public function specialityUser(): BelongsTo {
        return $this->belongsTo(SpecialityUser::class);
    }
}
