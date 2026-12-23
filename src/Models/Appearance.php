<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appearance extends BaseModel
{
    protected function casts(): array
    {
        return [
            'started' => 'boolean',
            'subbed_on' => 'boolean',
            'unused_sub' => 'boolean',
            'goals' => 'integer',
        ];
    }

    #[Scope]
    protected function played(Builder $query): void
    {
        $query->where(fn (Builder $query) => $query
            ->where('appearances.started', '<>', 0)
            ->orWhere('appearances.subbed_on', '<>', 0));
    }

    #[Scope]
    protected function selected(Builder $query): void
    {
        $query->where(fn (Builder $query) => $query
            ->where('appearances.started', true)
            ->orWhere('appearances.subbed_on', true)
            ->orWhere('appearances.unused_sub', true));
    }

    protected function status(): Attribute
    {
        return Attribute::get(fn (): ?string => match (true) {
            $this->started => 'Started',
            $this->subbed_on => 'Subbed on',
            $this->unused_sub => 'Unused sub',
            default => null,
        });
    }

    public function fixture(): BelongsTo
    {
        return $this->belongsTo(Fixture::class);
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
