<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Signing extends BaseModel
{
    public $timestamps = false;

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
