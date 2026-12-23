<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FixtureController extends BaseController
{
    #[Route('/fixtures/{id}', name: 'fixtures.show', methods: ['GET'])]
    public function show(int $id): Response
    {
        $fixture = Fixture::with('reports')->find($id);

        $lineup = $fixture->appearances()
            ->selected()
            ->with('player:id,forename,surname')
            ->get()
            ->sortBy('player.surname', SORT_NATURAL | SORT_FLAG_CASE)
            ->groupBy('status');

        return $this->render([
            'title' => $fixture->title,
            'fixture' => $fixture,
            'lineup' => $lineup,
        ]);
    }
}
