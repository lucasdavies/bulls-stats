<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use InvalidArgumentException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;

abstract class BaseController extends AbstractController
{
    public function __construct(
        private readonly RequestStack $requestStack
    )
    {
    }

    protected function render(string|array $view = '', array $parameters = [], ?Response $response = null): Response
    {
        // If a view name is not provided, try to get it from the name of the current route.
        $currentRequest = $this->requestStack->getCurrentRequest();
        $routeName = $currentRequest?->attributes->get('_route');

        // If $view is an array, then it is mostly likely an array of parameters to be passed to the view.
        if (is_array($view)) {
            // If both $view and $parameters are non-empty arrays, throw an exception.
            if (! empty($parameters)) {
                throw new InvalidArgumentException('Cannot supply two sets of parameters to the view.');
            }

            $parameters = $view;
            $view = '';
        }

        return parent::render(str_replace('.', '/', $view ?: $routeName) . '.html.twig', $parameters, $response);
    }
}
