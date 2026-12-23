<?php

declare(strict_types=1);

namespace App\View;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('renderAttributes', self::renderAttributes(...), ['is_safe' => ['html']]),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('is_route', [AppRuntime::class, 'isRoute']),
        ];
    }

    private static function renderAttributes(array $attributes): string
    {
        $filtered = array_filter($attributes, fn($v) => $v !== null);

        return $filtered
                |> array_keys(...)
                |> (fn($x) => array_map(fn($name, $value) => htmlspecialchars($name, ENT_QUOTES) . '="' . htmlspecialchars((string)$value, ENT_QUOTES) . '"', $x, $filtered))
                |> (fn($x) => implode(' ', $x));
    }
}
