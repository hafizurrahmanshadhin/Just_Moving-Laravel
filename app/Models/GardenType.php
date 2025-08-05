<?php

namespace App\Models;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class GardenType extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'status'];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'name'   => 'string',
            'status' => 'string',
        ];
    }

    public function property(): HasOne {
        return $this->hasOne(Property::class, 'garden_type_id');
    }
}
