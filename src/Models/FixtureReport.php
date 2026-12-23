<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FixtureReport extends BaseModel
{
    public $timestamps = false;

    public function fixture(): BelongsTo
    {
        return $this->belongsTo(Fixture::class);
    }
}
