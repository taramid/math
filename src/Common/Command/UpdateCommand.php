<?php

declare(strict_types=1);

namespace App\Common\Command;

use App\Common\Contract\UpdateTaskInterface;
use App\Common\Event\UpdateTaskEvent;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsCommand(name: 'app:update', description: 'Initialize and keep it up to date')]
final class UpdateCommand
{
    private ?SymfonyStyle $io = null;

    /** @param iterable<UpdateTaskInterface> $tasks */
    public function __invoke(
        SymfonyStyle $io,
        #[AutowireIterator(UpdateTaskInterface::class)]
        iterable $tasks = [],
    ): int {
        $this->io = $io;

        try {
            foreach ($tasks as $task) {
                $task->update();
            }
        } finally {
            // Prevent state leak across requests in long-running workers (e.g., FrankenPHP)
            $this->io = null;
        }

        return Command::SUCCESS;
    }

    #[AsEventListener]
    public function onUpdateTask(UpdateTaskEvent $event): void
    {
        if (null === $this->io) {
            return;
        }

        $shortName = new \ReflectionClass($event->taskName)->getShortName();
        $this->io->text(sprintf('%-44s %s', "<info>$shortName</info>", $event->message));
    }
}
