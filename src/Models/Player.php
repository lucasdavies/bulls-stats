<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Player extends BaseModel
{
    #[Scope]
    protected function withSigningDate(Builder $query): void
    {
        $query->selectSub(fn ($signings) => $signings
            ->from('signings')
            ->whereColumn('signings.player_id', 'players.id')
            ->selectRaw('MIN(signings.signing_date)'), 'signed_date');
    }

    public function appearances(): HasMany
    {
        return $this->hasMany(Appearance::class);
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn($value, array $attributes): string => $attributes['forename'] . ' ' . $attributes['surname']
        );
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            get: fn($value, array $attributes): string => Str::slug($attributes['forename'] . '-' . $attributes['surname'])
        );
    }
}
