# Redaktilo Code Reference

* [Editor API](#editor-api)
    * [Filesystem operations](#filesystem-operations)
    * [Content navigation](#content-navigation)
    * [Content manipulation](#content-manipulation)
    * [Commands](#commands)
* [Text API](#text-api)
    * [Side note on LineBreak](#side-note-on-linebreak)
* [File API](#file-api)

## Editor API

The main stateless service:

```php
<?php

namespace Gnugat\Redaktilo;

class Editor
{
    public function open(string $filename, bool $force = false): File;
    public function save(File $file, ?string $filename = null): void;

    // Throw Gnugat\Redaktilo\Exception\PatternNotFoundException
    public function jumpAbove(Text $text, mixed $pattern, ?int $location = null): void;
    public function jumpBelow(Text $text, mixed $pattern, ?int $location = null): void;
    public function hasBelow(Text $text, mixed $pattern, ?int $location = null): bool;
    public function hasAbove(Text $text, mixed $pattern, ?int $location = null): bool;

    public function insertAbove(Text $text, string $addition, ?int $location = null): void;
    public function insertBelow(Text $text, string $addition, ?int $location = null): void;
    public function replace(Text $text, callable $replacement, ?int $location = null): void;
    public function replaceAll(Text $text, string $pattern, string $replacement): void;
    public function remove(Text $text, ?int $location = null): void;

    public function run(string $name, array $input): void; // Throws Gnugat\Redaktilo\Exception\CommandNotFoundException
}
```

You can create one instance and use it everywhere:

```php
<?php
require_once __DIR__.'/vendor/autoload.php';

use Gnugat\Redaktilo\EditorFactory;

$editor = EditorFactory::createEditor();
```

### Filesystem operations

Trying to open a non existing file will raise an exception, except if `true` is
passed as the second parameter. In any case nothing will happen on the
filesystem until the `save` method is called.

```php
<?php
require_once __DIR__.'/vendor/autoload.php';

use Gnugat\Redaktilo\EditorFactory;

$editor = EditorFactory::createEditor();
try {
    $file = $editor->open('/tmp/new.txt');
} catch (\Gnugat\Redaktilo\Exception\FileNotFoundException $e) {
    // The file doesn't exist
}
$file = $editor->open('/tmp/new.txt', true); // Forces file creation when it doesn't exist

// ... Make some manipulation on the file

$editor->save($file); // Actually writes on the filesystem
```

### Content navigation

`Editor` relies on `SearchEngine` in order to find a given pattern in a `Text`
and provides by default the following `SearchStrategies`:

* regular expression
* strict equality (`===`)

If the pattern isn't found, or if the pattern isn't supported by any strategies
an exception will be thrown. If the pattern is found, the `Text`'s current line
number will be set to it.

The search is done relatively to the current line (or, if the third argument is
given, to the given location): `jumpAbove` will start from it and then the line
above, etc until the top is reached while `jumpBelow` will go downward until the
bottom is reached.

In order to check the presence of a pattern without having to jump to the line
found, `hasAbove` and `hasBelow` methods can be used: it doesn't throw any
exceptions (checks from top to bottom).

```php
<?php
require_once __DIR__.'/vendor/autoload.php';

use Gnugat\Redaktilo\EditorFactory;

$editor = EditorFactory::createEditor();
$file = $editor->open('/tmp/life-of-brian.txt', true);
try {
    $editor->jumpAbove($file, '[A guard sniggers]'); // strict equality
} catch (\Gnugat\Redaktilo\Exception\NotSupportedException $e) {
    // The pattern isn't supported by any registered strategy (shouldn't occur often)
} catch (\Gnugat\Redaktilo\Exception\PatternNotFoundException $e) {
    // The pattern hasn't been found in the file
}
if ($editor->hasBelow($file, '/sniggers/', 0)) { // regular expression
    // The pattern exists.
}
```

> **Note**: to jump to a given line number, you can directly use:
> `$text->setCurrentLineNumber($x);`.

### Content manipulation

Manipulations are done by default to the current line (or, if the third argument
is given, to the given location).

Inserting a new line will set the current one to it.

```php
<?php
require_once __DIR__.'/vendor/autoload.php';

use Gnugat\Redaktilo\EditorFactory;

$replace = function (string $line): string {
    return strtoupper($line);
};

$editor = EditorFactory::createEditor();
$spamMenu = $editor->open('/tmp/spam-menu.txt', true);
$editor->insertAbove($spamMenu, 'Egg'); // Current line number: 0
$editor->insertBelow($spamMenu, 'Bacon'); // Current line number: 1
$editor->replace($spamMenu, $replace);
$editor->replaceAll($spamMenu, '/.+/', 'Spam');
$editor->remove($spamMenu); // Current line number: 1

$editor->save($spamMenu, '/tmp/spam-menu.txt'); // Necessary to actually apply the changes on the filesystem
```

### Commands

You can define your own commands and use them through `Editor#run()`.

## Text API

One of the main entity:

```php
<?php

namespace Gnugat\Redaktilo;

class Text
{
    // factory methods
    public static function fromString(string $string): static;
    public static function fromArray(array $lines, string $lineBreak = PHP_EOL): static;

    public function getLines(): array;
    public function setLines(array $lines): void;
    public function getLength(): int;

    public function getLineBreak(): string;
    public function setLineBreak(string $lineBreak): void;

    public function map(callable $callback): void;

    // Throws InvalidLineNumberException if $lineNumber is negative, or not lower than the length
    public function setCurrentLineNumber(int $lineNumber): void;
    public function getCurrentLineNumber(): int;
    public function incrementCurrentLineNumber(int $number): void;
    public function decrementCurrentLineNumber(int $number): void;

    // Throws InvalidLineNumberException if $lineNumber is negative, or not lower than the length
    public function getLine(?int $lineNumber = null): string;
    public function setLine(string $line, ?int $lineNumber = null): void;
}
```

> **Important**: `lines` is an array of string stripped from their line break
> character.

If you need to manipulate a simple string you can use `Text::fromString`:

```php
<?php
require_once __DIR__.'/vendor/autoload.php';

use Gnugat\Redaktilo\Text;

$text = Text::fromString("why do witches burn?\n...because they're made of... wood?\n");
```

> **Important**: please note that upon creation, the current line number is
> initialized to the first line: `0` (array indexed).

### Side note on Line Breaks

A `StringUtil::detectLineBreak` method is used to find the line break, this is
done using the following rules:

* `\r\n` for windows
* `\n` for any other operating system
* `PHP_EOL` if no line ending has been found

## File API

The other main entity:

```php
<?php

namespace Gnugat\Redaktilo;

class File extends Text
{
    public function getFilename(): ?string;
    public function setFilename(string $filename): void;

    // ... (Text methods)
}
```

The best way to create it is to use the `Editor`:

```php
<?php
require_once __DIR__.'/vendor/autoload.php';

use Gnugat\Redaktilo\EditorFactory;

$editor = EditorFactory::createEditor();
$file = $editor->open('/tmp/and-now-for-something-completly-different.txt');
// ... Edit the file
$editor->save($file); // Actually writes on the filesystem
```

## Next readings

* [Vocabulary](04-vocabulary.md)
* [Extending](05-extending.md)
* [Exceptions](06-exceptions.md)
* [Flat PHP vs Redaktilo](07-flat-php.md)

## Previous readings

* [README](../README.md)
* [Tutorial](01-tutorial.md)
* [Use cases](02-use-cases.md)
