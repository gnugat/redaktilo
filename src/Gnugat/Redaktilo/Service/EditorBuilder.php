<?php

declare(strict_types=1);

/*
 * This file is part of the Redaktilo project.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Gnugat\Redaktilo\Service;

use Gnugat\Redaktilo\Command\Command;
use Gnugat\Redaktilo\Command\CommandInvoker;
use Gnugat\Redaktilo\Command\LineInsertAboveCommand;
use Gnugat\Redaktilo\Command\LineInsertBelowCommand;
use Gnugat\Redaktilo\Command\LineRemoveCommand;
use Gnugat\Redaktilo\Command\LineReplaceAllCommand;
use Gnugat\Redaktilo\Command\LineReplaceCommand;
use Gnugat\Redaktilo\Command\Sanitizer\LocationSanitizer;
use Gnugat\Redaktilo\Command\Sanitizer\TextSanitizer;
use Gnugat\Redaktilo\Editor;
use Gnugat\Redaktilo\Search\LineRegexSearchStrategy;
use Gnugat\Redaktilo\Search\SameSearchStrategy;
use Gnugat\Redaktilo\Search\SearchEngine;
use Gnugat\Redaktilo\Search\SearchStrategy;
use Symfony\Component\Filesystem\Filesystem as SymfonyFilesystem;

/**
 * @author Wouter J <wouter@wouterj.nl>
 */
final class EditorBuilder
{
    private ?SearchEngine $searchEngine = null;

    /** @var SearchStrategy[][] */
    private array $searchStrategies = [];

    private ?CommandInvoker $commandInvoker = null;

    /** @var Command[] */
    private array $commands = [];

    public function getEditor(): Editor
    {
        $contentFactory = new ContentFactory();

        return new Editor(
            new Filesystem(new SymfonyFilesystem(), $contentFactory),
            $this->searchEngine ?? $this->createSearchEngine(),
            $this->commandInvoker ?? $this->createCommandInvoker($contentFactory),
        );
    }

    public function addSearchStrategy(SearchStrategy $searchStrategy, int $priority = 0): self
    {
        $this->searchStrategies[$priority][] = $searchStrategy;

        return $this;
    }

    public function setSearchEngine(SearchEngine $searchEngine): self
    {
        $this->searchEngine = $searchEngine;

        return $this;
    }

    public function addCommand(Command $command): self
    {
        $this->commands[] = $command;

        return $this;
    }

    public function setCommandInvoker(CommandInvoker $commandInvoker): self
    {
        $this->commandInvoker = $commandInvoker;

        return $this;
    }

    private function createSearchEngine(): SearchEngine
    {
        $searchEngine = new SearchEngine();
        $searchEngine->registerStrategy(new LineRegexSearchStrategy(), 20);
        $searchEngine->registerStrategy(new SameSearchStrategy(), 10);

        foreach ($this->searchStrategies as $priority => $searchStrategies) {
            foreach ($searchStrategies as $searchStrategy) {
                $searchEngine->registerStrategy($searchStrategy, $priority);
            }
        }

        return $searchEngine;
    }

    private function createCommandInvoker(ContentFactory $contentFactory): CommandInvoker
    {
        $textSanitizer = new TextSanitizer();
        $locationSanitizer = new LocationSanitizer($textSanitizer);

        $commandInvoker = new CommandInvoker();
        $commandInvoker->addCommand(new LineInsertAboveCommand($textSanitizer, $locationSanitizer));
        $commandInvoker->addCommand(new LineInsertBelowCommand($textSanitizer, $locationSanitizer));
        $commandInvoker->addCommand(new LineReplaceAllCommand($contentFactory, $textSanitizer));
        $commandInvoker->addCommand(new LineReplaceCommand($textSanitizer, $locationSanitizer));
        $commandInvoker->addCommand(new LineRemoveCommand($textSanitizer, $locationSanitizer));

        foreach ($this->commands as $command) {
            $commandInvoker->addCommand($command);
        }

        return $commandInvoker;
    }
}
