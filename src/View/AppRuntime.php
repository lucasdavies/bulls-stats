<?php

declare(strict_types=1);

namespace App\View;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Twig\Extension\RuntimeExtensionInterface;

readonly class AppRuntime implements RuntimeExtensionInterface
{
    public function __construct(
        private RequestStack $requestStack,
        private UrlGeneratorInterface $urlGenerator,
    )
    {
    }

    public function isRoute(string $name, array $params = []): bool
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request || $request->attributes->get('_route') !== $name) {
            return false;
        }

        return $request->getRequestUri() === $this->urlGenerator->generate($name, $params);
    }
}
