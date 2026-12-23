<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Collection;

class Season extends BaseModel
{
    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
        ];
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes) {
                $startYear = (int) $attributes['start_year'];
                return sprintf('%d/%d', $startYear, substr($startYear + 1, 2));
            },
        );
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes) {
                $startYear = (int) $attributes['start_year'];
                return sprintf('%d-%d', $startYear, substr($startYear + 1, 2));
            },
        );
    }

    public function competitions(): BelongsToMany
    {
        return $this->belongsToMany(Competition::class, 'fixtures')->distinct();
    }

    public function fixtures(): HasMany
    {
        return $this->hasMany(Fixture::class)->orderBy('fixtures.kick_off')->orderBy('fixtures.id');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(Signing::class)
            ->leftJoin('players', 'players.id', '=', 'signings.player_id')
            ->select('signings.*')
            ->orderBy('signings.signing_date')
            ->orderBy('players.surname')
            ->orderBy('signings.id');
    }

    public function appearances(): HasManyThrough
    {
        return $this->hasManyThrough(Appearance::class, Fixture::class);
    }

    public function playerCompetitionTotals(): Collection
    {
        // Older appearance records can leave the unused-sub flag null.
        $notUnusedSub = 'COALESCE(appearances.unused_sub, 0) = 0';

        return $this->appearances()
            ->toBase()
            ->whereNotNull('fixtures.result')
            ->select('appearances.player_id', 'fixtures.competition_id')
            ->selectRaw("SUM(CASE WHEN $notUnusedSub AND appearances.started <> 0 THEN 1 ELSE 0 END) AS starts")
            ->selectRaw("SUM(CASE WHEN $notUnusedSub AND appearances.subbed_on <> 0 THEN 1 ELSE 0 END) AS subs")
            ->selectRaw("COALESCE(SUM(CASE WHEN $notUnusedSub THEN appearances.goals END), 0) AS goals")
            ->groupBy('appearances.player_id', 'fixtures.competition_id')
            ->get();
    }
}
