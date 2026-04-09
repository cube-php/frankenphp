<?php

namespace Cube\Packages\Frankenphp\Commands;

use Cube\App\App;
use Cube\App\Directory;
use Cube\Commands\BaseCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

#[AsCommand(
    name: 'frankenphp:serve',
    description: 'Start up frankenphp server',
    help: 'This command starts up a frankenphp server'
)]
class ServerCommand extends BaseCommand
{
    protected static $defaultName = 'frankenphp:serve';

    public function configure(): void
    {
        $this
            ->addOption('port', 'p', InputOption::VALUE_OPTIONAL, 'Port', '8081')
            ->addOption('worker', 'w', InputOption::VALUE_NONE, 'Start in development mode')
            ->addOption('public', 'g', InputOption::VALUE_NONE, 'Public mode')
            ->addOption('no-watcher', 'e', InputOption::VALUE_NONE, 'No watcher mode');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $host = env('FRANKENPHP_HOST', '127.0.0.1');

        $options = $input->getOptions();
        $worker_mode = $options['worker'] ?? false;
        $watcher_mode = !$options['no-watcher'] ?? true;
        $port = env('SERVE_PORT', $options['port'] ?? '8081');

        $host = match (true) {
            $options['public'] => $this->getLocalIp(),
            default => '127.0.0.1',
        };

        $url = concat($host, ':', $port);
        $msg = concat(
            'App running on http://',
            $url,
            $worker_mode ? ' in worker mode' : ' in classic mode',
            $watcher_mode ? ' with watcher' : ' without watcher'
        );
        $output->writeln(concat('<info>', $msg, '</info>'));

        $webroot = App::getPath(Directory::PATH_WEBROOT);
        $process = array(
            'frankenphp',
            'php-server',
        );

        if ($worker_mode) {
            $process[] = '--worker';
            $process[] = $webroot . '/index.php';
        }

        $process[] = '--root=' . $webroot;
        $process[] = '--listen=:' . $port;

        $root = App::getPath(Directory::PATH_ROOT);

        if ($watcher_mode) {
            $process[] = concat('--watch=', $root, '/**/*.php');
        }

        //die(implode(' ', $process));
        $process = new Process($process);
        $process->setTimeout(0);
        $process->run(function ($type, $buffer) use ($output): void {
            $output->writeln($buffer);
        });

        return BaseCommand::SUCCESS;
    }

    protected function getLocalIp(): string
    {
        $sock = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        socket_connect($sock, "8.8.8.8", 53);
        socket_getsockname($sock, $name);

        return $name;
    }
}
