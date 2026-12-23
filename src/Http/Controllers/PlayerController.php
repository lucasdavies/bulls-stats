<?php

namespace App\Http\Controllers;

use App\Models\Appearance;
use App\Models\Fixture;
use App\Models\Player;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PlayerController extends BaseController
{
    #[Route('/players', name: 'players.index', methods: ['GET'])]
    public function index(): Response
    {
        // search + first letter

        $careerStats = Appearance::query()
            ->join('fixtures', 'fixtures.id', '=', 'appearances.fixture_id')
            ->played()
            ->select('appearances.player_id')
            ->selectRaw('MIN(fixtures.kick_off) AS first_match_date, MAX(fixtures.kick_off) AS last_match_date')
            ->selectRaw('COUNT(DISTINCT appearances.fixture_id) AS total_appearances, SUM(appearances.goals) AS total_goals')
            ->groupBy('appearances.player_id');

        $players = Player::query()
            ->leftJoinSub($careerStats, 'career_stats', 'career_stats.player_id', '=', 'players.id')
            ->select('players.id', 'players.forename', 'players.surname', 'career_stats.first_match_date', 'career_stats.last_match_date')
            ->withSigningDate()
            ->selectRaw('COALESCE(career_stats.total_appearances, 0) AS total_appearances')
            ->selectRaw('COALESCE(career_stats.total_goals, 0) AS total_goals')
            ->orderBy('players.surname')
            ->get();

        return $this->render([
            'title' => 'Players',
            'players' => $players,
        ]);
    }

    #[Route('/players/{id}', name: 'players.show', methods: ['GET'])]
    public function show(int $id): Response
    {
        $player = Player::query()->select('players.*')->withSigningDate()->findOrFail($id);

        $playedFixtures = Fixture::with('opponentTeam', 'competition')
            ->whereHas('appearances', fn ($query) => $query
                ->where('appearances.player_id', $player->id)
                ->played());

        return $this->render([
            'title' => $player->name,
            'player' => $player,
            'signedDate' => $player->signed_date,
            'firstAppearance' => (clone $playedFixtures)->orderBy('kick_off')->orderBy('id')->first(),
            'lastAppearance' => $playedFixtures->orderByDesc('kick_off')->orderByDesc('id')->first(),
        ]);
    }
}
