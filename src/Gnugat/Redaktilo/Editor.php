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

namespace Gnugat\Redaktilo;

use Gnugat\Redaktilo\Command\CommandInvoker;
use Gnugat\Redaktilo\Exception\PatternNotFoundException;
use Gnugat\Redaktilo\Search\SearchEngine;
use Gnugat\Redaktilo\Service\Filesystem;

/**
 * Provides convenient methods for the following filesystem operations:.
 *
 * + opening/creating files
 * + createing text
 * + saving files
 *
 * Provides convenient methods for the following text operations:
 *
 * + looking for given lines and setting the current one to it
 * + inserting given lines above/below the current one or the given one
 * + replacing the current line or the given one
 * + removing the current line or the given one
 *
 * @api
 */
class Editor
{
    public function __construct(
        private Filesystem $filesystem,
        private SearchEngine $searchEngine,
        private CommandInvoker $commandInvoker,
    ) {
    }

    /**
     * By default opens existing files only, but can be forced to create new ones.
     *
     * @throws Exception\FileNotFoundException If the file hasn't been found
     *
     * @api
     */
    public function open(string $filename, bool $force = false): File
    {
        if (!$this->filesystem->exists($filename) && $force) {
            return $this->filesystem->create($filename);
        }

        return $this->filesystem->open($filename);
    }

    /**
     * File changes are made in memory only, until this methods actually applies
     * them on the filesystem.
     *
     * @throws Exception\IOException              If the file cannot be written to
     * @throws Exception\NoFilenameGivenException If the file has no filename
     *
     * @api
     */
    public function save(File $file, ?string $filename = null): void
    {
        if (null !== $filename) {
            $file->setFilename($filename);
        }

        $this->filesystem->write($file);
    }

    /**
     * Searches the given pattern in the Text above the current line.
     * If the pattern is found, the current line is set to it.
     *
     * @throws PatternNotFoundException        If the pattern hasn't been found
     * @throws Exception\NotSupportedException If the given pattern isn't supported by any registered strategy
     *
     * @api
     */
    public function jumpAbove(Text $text, mixed $pattern, ?int $location = null): void
    {
        $searchStrategy = $this->searchEngine->resolve($pattern);
        $foundLineNumber = $searchStrategy->findAbove($text, $pattern, $location);
        if (false === $foundLineNumber) {
            throw new PatternNotFoundException($pattern, $text);
        }

        $text->setCurrentLineNumber($foundLineNumber);
    }

    /**
     * Searches the given pattern in the Text below the current line.
     * If the pattern is found, the current line is set to it.
     *
     * @throws PatternNotFoundException        If the pattern hasn't been found
     * @throws Exception\NotSupportedException If the given pattern isn't supported by any registered strategy
     *
     * @api
     */
    public function jumpBelow(Text $text, mixed $pattern, ?int $location = null): void
    {
        $searchStrategy = $this->searchEngine->resolve($pattern);
        $foundLineNumber = $searchStrategy->findBelow($text, $pattern, $location);
        if (false === $foundLineNumber) {
            throw new PatternNotFoundException($pattern, $text);
        }

        $text->setCurrentLineNumber($foundLineNumber);
    }

    /**
     * Checks the presence of the given pattern in the Text above the current
     * line.
     *
     * @throws Exception\NotSupportedException If the given pattern isn't supported by any registered strategy
     *
     * @api
     */
    public function hasAbove(Text $text, mixed $pattern, ?int $location = null): bool
    {
        $searchStrategy = $this->searchEngine->resolve($pattern);
        $foundLineNumber = $searchStrategy->findAbove($text, $pattern, $location);

        return false !== $foundLineNumber;
    }

    /**
     * Checks the presence of the given pattern in the Text below the current
     * line.
     *
     * @throws Exception\NotSupportedException If the given pattern isn't supported by any registered strategy
     *
     * @api
     */
    public function hasBelow(Text $text, mixed $pattern, ?int $location = null): bool
    {
        $searchStrategy = $this->searchEngine->resolve($pattern);
        $foundLineNumber = $searchStrategy->findBelow($text, $pattern, $location);

        return false !== $foundLineNumber;
    }

    /**
     * Inserts the given line above the given line number
     * (or above the current one if none provided).
     * Note: the current line is then set to the new one.
     *
     * @api
     */
    public function insertAbove(Text $text, string $addition, ?int $location = null): void
    {
        $input = [
            'text' => $text,
            'location' => $location,
            'addition' => $addition,
        ];
        $this->commandInvoker->run('insert_above', $input);
    }

    /**
     * Inserts the given addition below the given line number
     * (or below the current one if none provided).
     * Note: the current line is then set to the new one.
     *
     * @api
     */
    public function insertBelow(Text $text, string $addition, ?int $location = null): void
    {
        $input = [
            'text' => $text,
            'location' => $location,
            'addition' => $addition,
        ];
        $this->commandInvoker->run('insert_below', $input);
    }

    /**
     * Replaces the line at the given line number
     * (or at the current one if none provided) with the line returned by the given
     * replacement, which receives the original line.
     *
     * @api
     */
    public function replace(Text $text, callable $replacement, ?int $location = null): void
    {
        $input = [
            'text' => $text,
            'location' => $location,
            'replacement' => $replacement,
        ];
        $this->commandInvoker->run('replace', $input);
    }

    /**
     * Replaces all the occurences which match the given pattern with the given
     * replacement.
     *
     * @api
     */
    public function replaceAll(Text $text, string $pattern, string $replacement): void
    {
        $input = [
            'text' => $text,
            'pattern' => $pattern,
            'replacement' => $replacement,
        ];
        $this->commandInvoker->run('replace_all', $input);
    }

    /**
     * Removes the line at the given location
     * (or at the current one if none provided).
     *
     * @api
     */
    public function remove(Text $text, ?int $location = null): void
    {
        $input = [
            'text' => $text,
            'location' => $location,
        ];
        $this->commandInvoker->run('remove', $input);
    }

    /**
     * Provides access to the CommandInvoker.
     *
     * @param array<string, mixed> $input
     *
     * @throws Exception\CommandNotFoundException If the command isn't found in the CommandInvoker
     *
     * @api
     */
    public function run(string $name, array $input): void
    {
        $this->commandInvoker->run($name, $input);
    }
}
