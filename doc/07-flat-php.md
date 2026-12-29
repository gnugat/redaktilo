# Flat PHP vs Redaktilo

This chapter shows how to edit a file with PHP's own functions, then how to do the
same thing with Redaktilo:

* [Opening and saving a file](#opening-and-saving-a-file)
* [Finding a line](#finding-a-line)
* [Inserting a line](#inserting-a-line)
* [Replacing a line](#replacing-a-line)
* [Removing a line](#removing-a-line)
* [Previous readings](#previous-readings)

The examples follow each other, and all edit this `monty-menu.txt` file:

    Bacon
    Egg
    Sausage

Line numbers start at 0, in both versions.

## Opening and saving a file

With flat PHP, we need to split the content into lines. To put them back together
when saving, we also need to know which line break the file uses:

```php
<?php

$filename = 'monty-menu.txt';

$content = file_get_contents($filename);
if (false === $content) {
    throw new \RuntimeException("Could not read $filename");
}
$lineBreak = str_contains($content, "\r\n") ? "\r\n" : "\n";
$lines = explode($lineBreak, $content);

// ... Edit the lines

file_put_contents($filename, implode($lineBreak, $lines));
```

With Redaktilo, `Editor` detects the line break when opening the file, and uses it
again when saving:

```php
<?php
require_once __DIR__.'/vendor/autoload.php';

use Gnugat\Redaktilo\EditorFactory;

$editor = EditorFactory::createEditor();
$file = $editor->open('monty-menu.txt');

// ... Edit the file

$editor->save($file);
```

`Editor#open()` throws a `FileNotFoundException` if the file doesn't exist.

## Finding a line

Let's find `Egg`, below the first line. With flat PHP, we keep the line number in a
variable, and check that the line has been found:

```php
$linesBelow = array_slice($lines, 1, null, true);
$lineNumber = array_search('Egg', $linesBelow, true);
if (false === $lineNumber) {
    throw new \RuntimeException('Could not find Egg');
}
```

With Redaktilo, the file keeps track of the current line. It's the first one when we
open the file, and `Editor#jumpBelow()` moves it to the line found:

```php
$editor->jumpBelow($file, 'Egg');
```

`Editor#jumpBelow()` throws a `PatternNotFoundException` if there's no such line.

To use a regular expression, we need `preg_grep` with flat PHP:

```php
$found = preg_grep('/^Eg/', array_slice($lines, 1, null, true));
if ([] === $found) {
    throw new \RuntimeException('Could not find a line starting with Eg');
}
$lineNumber = array_key_first($found);
```

With Redaktilo, it's the same method. The third argument is the line to start from,
the search begins on the line below it:

```php
$editor->jumpBelow($file, '/^Eg/', 0);
```

## Inserting a line

Let's add `Spam` below `Egg`. With flat PHP, we use `array_splice` with the number of
the line that follows, then update our variable to be on the new line:

```php
array_splice($lines, $lineNumber + 1, 0, 'Spam');
++$lineNumber;
```

With Redaktilo, the new line becomes the current one:

```php
$editor->insertBelow($file, 'Spam');
```

## Replacing a line

Let's put `Spam` in upper case. With flat PHP:

```php
$lines[$lineNumber] = strtoupper($lines[$lineNumber]);
```

With Redaktilo, we give a callback that receives the current line:

```php
$editor->replace($file, fn ($line) => strtoupper($line));
```

If the new line doesn't depend on the old one, we can use `Text#setLine()`:

```php
$file->setLine('SPAM');
```

## Removing a line

Let's remove `Bacon`, the first line. With flat PHP:

```php
array_splice($lines, 0, 1);
```

With Redaktilo, we can give the line number instead of using the current line:

```php
$editor->remove($file, 0);
```

Once saved, the file contains the following, with both versions:

    Egg
    SPAM
    Sausage

## Previous readings

* [README](../README.md)
* [Tutorial](01-tutorial.md)
* [Use cases](02-use-cases.md)
* [Reference](03-reference.md)
* [Vocabulary](04-vocabulary.md)
* [Extending](05-extending.md)
* [Exceptions](06-exceptions.md)
