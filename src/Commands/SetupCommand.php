<?php

namespace Cube\Packages\Frankenphp\Commands;

use Cube\Commands\BaseCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SetupCommand extends BaseCommand
{

    protected static $defaultName = 'frankenphp:setup';

    public function configure()
    {
        $this
            ->setDescription('Setup swoole config')
            ->setHelp('This command helps setup swoole config file');
    }

    public function execute(InputInterface $input, OutputInterface $output)
    {
        $output->writeln('<info>Frankenphp setup complete!</info>');
        return BaseCommand::SUCCESS;
    }
}
