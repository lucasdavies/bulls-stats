<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;

#[AsCommand(
    name: 'generate:app-secret-key',
    description: 'Generates a new application secret key.'
)]
class GenerateAppSecretKeyCommand extends BaseCommand
{
    protected function handle(): int
    {
        $envFilePath = __DIR__ . '/../../../.env';

        file_put_contents($envFilePath, preg_replace(
            '/APP_SECRET=.*/',
            sprintf('APP_SECRET=%s', base64_encode(random_bytes(32))),
            file_get_contents($envFilePath)
        ));

        $this->output->writeln('<info>New application secret key generated and saved to .env file.</info>');

        return Command::SUCCESS;
    }
}
