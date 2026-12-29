# Backward Compatibility breaks in 3.0

This file describes the steps to follow in order to migrate your projects from
Redaktilo 2 to Redaktilo 3.0.

The changes done in 3.0 can be found in [CHANGELOG](./CHANGELOG.md).

The PHP and Symfony requirements are the same as in Redaktilo 2.1: PHP 8.0 or more,
and Symfony Filesystem 5.4 to 8.

## Type hints

All methods now have types for their arguments and return values, and all files
declare strict types.

If you only call Redaktilo's methods with the types given in the
[reference](doc/03-reference.md), you don't have anything to change. Otherwise:

* `Editor#insertAbove()` and `Editor#insertBelow()` only accept a string. To insert
  many lines, call them once per line
* `Editor#replace()` only accepts a callable. To set a line to a given string, use
  `Text#setLine()`
* `Text` methods throw a `TypeError` when the line number isn't an integer. They used
  to throw an `InvalidLineNumberException`, which is still thrown when the line number
  is negative or higher than the last line
* `Text#map()` throws a `TypeError` when its argument isn't a callable. It used to
  throw an `InvalidArgumentException`

If you have classes that implement Redaktilo's interfaces, add the same types to their
methods:

```php
interface SearchStrategy
{
    public function findAbove(Text $text, mixed $pattern, ?int $location = null): int|false;
    public function findBelow(Text $text, mixed $pattern, ?int $location = null): int|false;
    public function supports(mixed $pattern): bool;
}

interface Command
{
    public function getName(): string;
    public function execute(array $input): void;
}

interface InputSanitizer
{
    public function sanitize(array $input): mixed;
}
```

If you have classes that extend Redaktilo's, add the types of the methods they override.

## PHP and line number searches

The following classes were deprecated in 1.7, and have been removed:

* `Search\LineNumberSearchStrategy`
* `Search\PhpSearchStrategy`
* `Search\Php\Token`
* `Search\Php\TokenBuilder`
* `Service\TextToPhpConverter`, which was only used by `PhpSearchStrategy`

Searching for a number with `Editor#jumpBelow()`, `Editor#jumpAbove()`,
`Editor#hasBelow()` or `Editor#hasAbove()` now throws a `NotSupportedException`. To move
the current line, use one of these methods instead:

```php
// Before
$editor->jumpBelow($text, 3);
$editor->jumpAbove($text, 3);

// After
$text->incrementCurrentLineNumber(3);
$text->decrementCurrentLineNumber(3);
```

To go to a given line, use `Text#setCurrentLineNumber()`.

## Filesystem

`Service\Filesystem` now needs a `ContentFactory` as its second argument. You don't have
anything to change if you create `Editor` with `EditorFactory`.
