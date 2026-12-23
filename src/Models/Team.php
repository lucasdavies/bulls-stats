<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends BaseModel
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function opponentFixtures(): HasMany
    {
        return $this->hasMany(Fixture::class, 'opponent_id');
    }
}
