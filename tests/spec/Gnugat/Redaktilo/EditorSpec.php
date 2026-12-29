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

namespace spec\Gnugat\Redaktilo;

use Gnugat\Redaktilo\Command\CommandInvoker;
use Gnugat\Redaktilo\File;
use Gnugat\Redaktilo\Search\SearchEngine;
use Gnugat\Redaktilo\Search\SearchStrategy;
use Gnugat\Redaktilo\Service\Filesystem;
use Gnugat\Redaktilo\Text;
use PhpSpec\ObjectBehavior;

class EditorSpec extends ObjectBehavior
{
    const FILENAME = '/tmp/file-to-edit.txt';

    function let(
        File $file,
        Filesystem $filesystem,
        SearchEngine $searchEngine,
        CommandInvoker $commandInvoker,
    ): void {
        $file->getFilename()->willReturn(self::FILENAME);

        $this->beConstructedWith(
            $filesystem,
            $searchEngine,
            $commandInvoker,
        );
    }

    function it_opens_existing_files(Filesystem $filesystem, File $file): void
    {
        $filesystem->exists(self::FILENAME)->willReturn(true);
        $filesystem->open(self::FILENAME)->willReturn($file);

        $this->open(self::FILENAME)->shouldReturn($file);
    }

    function it_cannot_open_new_files(Filesystem $filesystem, File $file): void
    {
        $exception = new \Gnugat\Redaktilo\Exception\FileNotFoundException(
            self::FILENAME,
        );

        $filesystem->exists(self::FILENAME)->willReturn(false);
        $filesystem->open(self::FILENAME)->willThrow($exception);

        $this->shouldThrow($exception)->duringOpen(self::FILENAME);
    }

    function it_creates_new_files(Filesystem $filesystem, File $file): void
    {
        $filesystem->exists(self::FILENAME)->willReturn(false);
        $filesystem->create(self::FILENAME)->willReturn($file);

        $this->open(self::FILENAME, true);
    }

    function it_saves_files(Filesystem $filesystem, File $file): void
    {
        $filesystem->write($file)->shouldBeCalled();

        $this->save($file);
    }

    function it_moves_the_cursor_above_the_current_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'Nobody expects the Spanish Inquisition!';
        $foundLineNumber = 4423;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findAbove($text, $pattern, null)->willReturn($foundLineNumber);
        $text->setCurrentLineNumber($foundLineNumber)->shouldBeCalled();

        $this->jumpAbove($text, $pattern);

        $searchStrategy->findAbove($text, $pattern, null)->willReturn(false);
        $exception = '\Gnugat\Redaktilo\Exception\PatternNotFoundException';
        $this->shouldThrow($exception)->duringJumpAbove($text, $pattern);
    }

    function it_moves_the_cursor_above_the_given_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'Nobody expects the Spanish Inquisition!';
        $foundLineNumber = 4423;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findAbove($text, $pattern, 0)->willReturn($foundLineNumber);
        $text->setCurrentLineNumber($foundLineNumber)->shouldBeCalled();

        $this->jumpAbove($text, $pattern, 0);

        $searchStrategy->findAbove($text, $pattern, 0)->willReturn(false);
        $exception = '\Gnugat\Redaktilo\Exception\PatternNotFoundException';
        $this->shouldThrow($exception)->duringJumpAbove($text, $pattern, 0);
    }

    function it_moves_the_cursor_below_the_current_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'No one expects the Spanish inquisition!';
        $foundLineNumber = 42;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findBelow($text, $pattern, null)->willReturn($foundLineNumber);
        $text->setCurrentLineNumber($foundLineNumber)->shouldBeCalled();

        $this->jumpBelow($text, $pattern);

        $searchStrategy->findBelow($text, $pattern, null)->willReturn(false);
        $exception = '\Gnugat\Redaktilo\Exception\PatternNotFoundException';
        $this->shouldThrow($exception)->duringJumpBelow($text, $pattern);
    }

    function it_moves_the_cursor_below_the_given_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'No one expects the Spanish inquisition!';
        $foundLineNumber = 42;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findBelow($text, $pattern, 0)->willReturn($foundLineNumber);
        $text->setCurrentLineNumber($foundLineNumber)->shouldBeCalled();

        $this->jumpBelow($text, $pattern, 0);

        $searchStrategy->findBelow($text, $pattern, 0)->willReturn(false);
        $exception = '\Gnugat\Redaktilo\Exception\PatternNotFoundException';
        $this->shouldThrow($exception)->duringJumpBelow($text, $pattern, 0);
    }

    function it_checks_pattern_existence_above_the_current_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'Nobody expects the Spanish Inquisition!';
        $foundLineNumber = 4423;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findAbove($text, $pattern, null)->willReturn($foundLineNumber);

        $this->hasAbove($text, $pattern)->shouldBe(true);

        $searchStrategy->findAbove($text, $pattern, null)->willReturn(false);
        $this->hasAbove($text, $pattern)->shouldBe(false);
    }

    function it_checks_pattern_existence_above_the_given_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'Nobody expects the Spanish Inquisition!';
        $foundLineNumber = 4423;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findAbove($text, $pattern, 0)->willReturn($foundLineNumber);

        $this->hasAbove($text, $pattern, 0)->shouldBe(true);

        $searchStrategy->findAbove($text, $pattern, 0)->willReturn(false);
        $this->hasAbove($text, $pattern, 0)->shouldBe(false);
    }

    function it_checks_pattern_existence_below_the_current_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'No one expects the Spanish inquisition!';
        $foundLineNumber = 42;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findBelow($text, $pattern, null)->willReturn($foundLineNumber);

        $this->hasBelow($text, $pattern)->shouldBe(true);

        $searchStrategy->findBelow($text, $pattern, null)->willReturn(false);
        $this->hasBelow($text, $pattern)->shouldBe(false);
    }

    function it_checks_pattern_existence_below_the_given_line(
        SearchEngine $searchEngine,
        SearchStrategy $searchStrategy,
        Text $text,
    ): void {
        $pattern = 'No one expects the Spanish inquisition!';
        $foundLineNumber = 42;

        $searchEngine->resolve($pattern)->willReturn($searchStrategy);
        $searchStrategy->findBelow($text, $pattern, 0)->willReturn($foundLineNumber);

        $this->hasBelow($text, $pattern, 0)->shouldBe(true);

        $searchStrategy->findBelow($text, $pattern, 0)->willReturn(false);
        $this->hasBelow($text, $pattern, 0)->shouldBe(false);
    }

    function it_inserts_lines_above_the_current_one(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $addition = 'We are the knights who say Ni!';
        $input = [
            'text' => $text,
            'location' => null,
            'addition' => $addition,
        ];

        $commandInvoker->run('insert_above', $input)->shouldBeCalled();

        $this->insertAbove($text, $addition);
    }

    function it_inserts_lines_above_the_given_one(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $lineNumber = 43;
        $addition = 'We are the knights who say Ni!';
        $input = [
            'text' => $text,
            'location' => $lineNumber,
            'addition' => $addition,
        ];

        $commandInvoker->run('insert_above', $input)->shouldBeCalled();

        $this->insertAbove($text, $addition, $lineNumber);
    }

    function it_inserts_lines_below_the_current_one(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $addition = 'We are the knights who say Ni!';
        $input = [
            'text' => $text,
            'location' => null,
            'addition' => $addition,
        ];

        $commandInvoker->run('insert_below', $input)->shouldBeCalled();

        $this->insertBelow($text, $addition);
    }

    function it_inserts_lines_below_the_given_one(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $lineNumber = 43;
        $addition = 'We are the knights who say Ni!';
        $input = [
            'text' => $text,
            'location' => $lineNumber,
            'addition' => $addition,
        ];

        $commandInvoker->run('insert_below', $input)->shouldBeCalled();

        $this->insertBelow($text, $addition, $lineNumber);
    }

    function it_replaces_the_current_line(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $replacement = fn (string $line): string => 'We are knights who say Ni!';
        $input = [
            'text' => $text,
            'location' => null,
            'replacement' => $replacement,
        ];

        $commandInvoker->run('replace', $input)->shouldBeCalled();

        $this->replace($text, $replacement);
    }

    function it_replaces_the_given_line(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $lineNumber = 43;
        $replacement = fn (string $line): string => 'We are knights who say Ni!';
        $input = [
            'text' => $text,
            'location' => $lineNumber,
            'replacement' => $replacement,
        ];

        $commandInvoker->run('replace', $input)->shouldBeCalled();

        $this->replace($text, $replacement, $lineNumber);
    }

    function it_replaces_all_occurences(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $pattern = '/*/';
        $replacement = 'Spam';
        $input = [
            'text' => $text,
            'pattern' => $pattern,
            'replacement' => $replacement,
        ];

        $commandInvoker->run('replace_all', $input)->shouldBeCalled();

        $this->replaceAll($text, $pattern, $replacement);
    }

    function it_removes_the_current_line(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $input = [
            'text' => $text,
            'location' => null,
        ];

        $commandInvoker->run('remove', $input)->shouldBeCalled();

        $this->remove($text);
    }

    function it_removes_the_given_line(
        CommandInvoker $commandInvoker,
        Text $text,
    ): void {
        $lineNumber = 43;
        $input = [
            'text' => $text,
            'location' => $lineNumber,
        ];

        $commandInvoker->run('remove', $input)->shouldBeCalled();

        $this->remove($text, $lineNumber);
    }

    function it_runs_a_command(CommandInvoker $commandInvoker): void
    {
        $name = 'walk_in_a_silly_way';
        $input = [];

        $commandInvoker->run($name, $input)->shouldBeCalled();

        $this->run($name, $input);
    }
}
