<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends BaseModel
{
    public function seasons(): BelongsToMany
    {
        return $this->belongsToMany(Season::class, 'fixtures')->distinct();
    }

    public function fixtures(): HasMany
    {
        return $this->hasMany(Fixture::class);
    }
}
