<?php

use App\Kernel;
use Symfony\Component\Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload_runtime.php';

new Dotenv()->bootEnv(dirname(__DIR__) . '/.env');

return static fn(array $context): Kernel => new Kernel($context['APP_ENV'], (bool)$context['APP_DEBUG']);
