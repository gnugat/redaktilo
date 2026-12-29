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

use Gnugat\Redaktilo\Exception\DifferentLineBreaksFoundException;
use Gnugat\Redaktilo\Exception\InvalidLineNumberException;
use Gnugat\Redaktilo\Util\StringUtil;

/**
 * Redaktilo's base entity representing a collection of lines: each line is
 * stripped from its line break character.
 * This character is centralized in a property.
 *
 * When Text is created, the current line number is set to 0.
 *
 * @api
 */
class Text
{
    /** @var array<int, string> */
    protected array $lines;

    protected int $length;

    protected int $currentLineNumber = 0;

    /**
     * @param array<int, string> $lines
     */
    protected function __construct(
        array $lines,
        protected string $lineBreak = PHP_EOL,
    ) {
        $this->setLines($lines);
    }

    /**
     * Creates a Text instance from a string.
     */
    public static function fromString(string $string): static
    {
        try {
            $lineBreak = StringUtil::detectLineBreak($string);
        } catch (DifferentLineBreaksFoundException $e) {
            $lineBreak = $e->getNumberLineBreakOther() >= $e->getNumberLineBreakWindows()
                ? StringUtil::LINE_BREAK_OTHER
                : StringUtil::LINE_BREAK_WINDOWS;
        }

        return new static(StringUtil::breakIntoLines($string), $lineBreak);
    }

    /**
     * Creates a Text instance from an array of lines.
     *
     * @param array<int, string> $lines
     */
    public static function fromArray(array $lines, string $lineBreak = PHP_EOL): static
    {
        return new static($lines, $lineBreak);
    }

    /**
     * @return array<int, string>
     *
     * @api
     */
    public function getLines(): array
    {
        return $this->lines;
    }

    /**
     * @param array<int, string> $lines
     *
     * @api
     */
    public function setLines(array $lines): void
    {
        $this->lines = $lines;
        $this->length = count($lines);
    }

    /**
     * @api
     */
    public function getLength(): int
    {
        return $this->length;
    }

    /**
     * @api
     */
    public function getLineBreak(): string
    {
        return $this->lineBreak;
    }

    /**
     * @api
     */
    public function setLineBreak(string $lineBreak): void
    {
        $this->lineBreak = $lineBreak;
    }

    /**
     * @api
     */
    public function getCurrentLineNumber(): int
    {
        return $this->currentLineNumber;
    }

    /**
     * @throws InvalidLineNumberException if $lineNumber is negative
     * @throws InvalidLineNumberException if $lineNumber is greater or equal than the number of lines
     *
     * @api
     */
    public function setCurrentLineNumber(int $lineNumber): void
    {
        $this->checkIfLineNumberIsValid($lineNumber);
        $this->currentLineNumber = $lineNumber;
    }

    /**
     * @throws InvalidLineNumberException if $lineNumber is negative
     * @throws InvalidLineNumberException if $lineNumber is greater or equal than the number of lines
     *
     * @api
     */
    public function getLine(?int $lineNumber = null): string
    {
        $lineNumber ??= $this->currentLineNumber;
        $this->checkIfLineNumberIsValid($lineNumber);

        return $this->lines[$lineNumber];
    }

    /**
     * @throws InvalidLineNumberException if $lineNumber is negative
     * @throws InvalidLineNumberException if $lineNumber is greater or equal than the number of lines
     *
     * @api
     */
    public function setLine(string $line, ?int $lineNumber = null): void
    {
        $lineNumber ??= $this->currentLineNumber;
        $this->checkIfLineNumberIsValid($lineNumber);
        $this->lines[$lineNumber] = $line;
    }

    /**
     * Calls the given callback for each line in Text.
     */
    public function map(callable $callback): void
    {
        for ($i = 0; $this->checkIfLineNumberIsValid($i, false); ++$i) {
            $this->setCurrentLineNumber($i);
            $callback($this->getLine($i), $i, $this);
        }
    }

    /**
     * @throws InvalidLineNumberException if $number is negative
     * @throws InvalidLineNumberException if $number is greater or equal than the length
     * @throws InvalidLineNumberException if the result would be greater or equal than the length
     *
     * @api
     */
    public function incrementCurrentLineNumber(int $number): void
    {
        $this->checkIfLineNumberIsValid($number);
        $newCurrentLineNumber = $this->currentLineNumber + $number;
        $this->checkIfLineNumberIsValid($newCurrentLineNumber);
        $this->currentLineNumber = $newCurrentLineNumber;
    }

    /**
     * @throws InvalidLineNumberException if $number is negative
     * @throws InvalidLineNumberException if $number is greater or equal than the length
     * @throws InvalidLineNumberException if the result would be negative
     *
     * @api
     */
    public function decrementCurrentLineNumber(int $number): void
    {
        $this->checkIfLineNumberIsValid($number);
        $newCurrentLineNumber = $this->currentLineNumber - $number;
        $this->checkIfLineNumberIsValid($newCurrentLineNumber);
        $this->currentLineNumber = $newCurrentLineNumber;
    }

    /**
     * @throws InvalidLineNumberException if $lineNumber is negative
     * @throws InvalidLineNumberException if $lineNumber is greater or equal than the length
     */
    protected function checkIfLineNumberIsValid(int $lineNumber, bool $throw = true): bool
    {
        if ($lineNumber < 0) {
            $e = new InvalidLineNumberException($lineNumber, $this, 'The line number should be positive');
        } elseif ($lineNumber >= $this->length) {
            $e = new InvalidLineNumberException($lineNumber, $this, 'The line number should be strictly lower than the number of lines');
        }

        if (isset($e)) {
            if ($throw) {
                throw $e;
            }

            return false;
        }

        return true;
    }
}
