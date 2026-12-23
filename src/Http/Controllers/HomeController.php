<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'home', methods: ['GET'])]
class HomeController extends BaseController
{
    public function __invoke(): Response
    {
        return $this->render([
            'title' => 'Home',
            'content' => 'This is the home page.',
        ]);
    }
}
