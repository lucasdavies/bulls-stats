<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Season;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SeasonController extends BaseController
{
    #[Route('/seasons', name: 'seasons.index', methods: ['GET'])]
    public function index(): Response
    {
        $seasons = Season::all();

        return $this->render([
            'title' => 'Seasons',
            'seasons' => $seasons,
        ]);
    }

    #[Route('/seasons/{slug}', name: 'seasons.show', methods: ['GET'])]
    public function show(string $slug): Response
    {
        $startYear = (int) substr($slug, 0, 4);

        $season = Season::with(['fixtures.competition', 'fixtures.opponentTeam', 'transfers.player'])
            ->where('start_year', $startYear)
            ->firstOrFail();

        $fixtures = $season->fixtures->whereNotNull('result');

        $competitions = $fixtures
            ->pluck('competition')
            ->unique('id');

        $overview = $fixtures
            ->groupBy('competition_id')
            ->map(fn ($fixtures): array => [
                'played' => $fixtures->count(),
                'won' => $fixtures->where('result', 'W')->count(),
                'drawn' => $fixtures->where('result', 'D')->count(),
                'lost' => $fixtures->where('result', 'L')->count(),
                'goals_for' => $fixtures->sum('hereford_goals'),
                'goals_against' => $fixtures->sum('opponent_goals'),
            ]);

        $totalsByPlayer = $season->playerCompetitionTotals()->groupBy('player_id');

        $players = Player::query()
            ->whereKey($totalsByPlayer->keys()->all())
            ->get(['id', 'forename', 'surname'])
            ->sortBy('surname')
            ->map(function (Player $player) use ($totalsByPlayer): array {
                $totals = $totalsByPlayer[$player->id];

                return [
                    'player' => $player,
                    'competitions' => $totals->keyBy('competition_id'),
                    'total' => [
                        'starts' => $totals->sum('starts'),
                        'subs' => $totals->sum('subs'),
                        'goals' => $totals->sum('goals'),
                    ],
                ];
            });

        return $this->render([
            'title' => sprintf('%s season', $season->name),
            'season' => $season,
            'overview' => $overview,
            'competitions' => $competitions,
            'transfersByDate' => $season->transfers->groupBy('signing_date'),
            'players' => $players,
        ]);
    }
}
