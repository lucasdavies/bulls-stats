<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Season;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PlayerSeasonController extends BaseController
{
    #[Route('/players/{id}/seasons/{season}', name: 'players_seasons.show', methods: ['GET'])]
    public function show(int $id, string $season): Response
    {
        $player = Player::findOrFail($id);

        $season = Season::where('start_year', (int) substr($season, 0, 4))->firstOrFail();

        $appearances = $season->appearances()
            ->where('appearances.player_id', $player->id)
            ->selected()
            ->with(['fixture.competition', 'fixture.opponentTeam'])
            ->orderBy('fixtures.kick_off')
            ->orderBy('fixtures.id')
            ->get();

        $overview = $appearances
            ->filter(fn ($appearance) => $appearance->started || $appearance->subbed_on)
            ->groupBy('fixture.competition_id')
            ->map(fn ($rows): array => [
                'competition' => $rows->first()->fixture->competition->name,
                'starts' => $rows->where('started', true)->count(),
                'subs' => $rows->where('subbed_on', true)->count(),
                'goals' => $rows->sum('goals'),
            ]);

        return $this->render([
            'title' => $player->name,
            'season' => $season,
            'overview' => $overview,
            'matches' => $appearances->unique('fixture_id'),
        ]);
    }
}
