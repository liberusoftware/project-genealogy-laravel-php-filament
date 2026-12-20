<?php

declare(strict_types=1);

namespace Liberu\Genealogy\Places\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class PlaceType extends Model
{
    use HasUuids;

    protected $table = 'genealogy_place_types';

    protected $fillable = ['name'];

    public function places(): HasMany
    {
        return $this->hasMany(Place::class, 'place_type_id');
    }
}
