<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fixture extends BaseModel
{
    protected function casts(): array
    {
        return [
            'kick_off' => 'immutable_datetime',
            'hereford_goals' => 'integer',
            'opponent_goals' => 'integer',
        ];
    }

    protected function friendlyKickOff(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->kick_off?->format('j F Y H:i'));
    }

    protected function title(): Attribute
    {
        return Attribute::get(function (): string {
            $opponent = $this->opponent_name ?? 'Unknown opponent';
            $away = $this->venue === 'A';
            $herefordGoals = $this->hereford_goals;
            $opponentGoals = $this->opponent_goals;

            $score = 'vs';
            if ($herefordGoals !== null && $opponentGoals !== null) {
                $score = $away ? $opponentGoals.'–'.$herefordGoals : $herefordGoals.'–'.$opponentGoals;
            }

            return $away ? "$opponent $score Hereford" : "Hereford $score $opponent";
        });
    }

    protected function opponentName(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->opponentTeam?->name ?? $this->opponent);
    }

    protected function score(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->hereford_goals === null || $this->opponent_goals === null) {
                return null;
            }

            return sprintf('%d–%d', $this->hereford_goals, $this->opponent_goals);
        });
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function opponentTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'opponent_id');
    }

    public function appearances(): HasMany
    {
        return $this->hasMany(Appearance::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(FixtureReport::class);
    }
}
