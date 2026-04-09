<?php

namespace Cube\Packages\Frankenphp\Commands;

use Cube\Commands\BaseCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'frankenphp:setup',
    description: 'Setup frankenphp config',
    help: 'This command helps setup frankenphp config file'
)]
class SetupCommand extends BaseCommand
{

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('<info>Frankenphp setup complete!</info>');
        return BaseCommand::SUCCESS;
    }
}
