# Exceptions

All the exceptions thrown in Redaktilo live in the `Gnugat\Redaktilo\Exception`
namespace and implement a common interface allowing you to catch any of them
easily:

```php
<?php

try {

    // any operations made with Redaktilo

} catch (\Gnugat\Redaktilo\Exception\Exception $e) { ... }
```

Redaktilo's exceptions all have a descriptive message allowing developers to
understand what went wrong. If the message is not enough, use their getter
to get more context.

Here's the list of the exceptions that can be thrown:

* [CommandNotFoundException](#commandnotfoundexception)
* [NotSupportedException](#notsupportedexception)
* [PatternNotFoundException](#patternnotfoundexception)
* [InvalidLineNumberException](#invalidlinenumberexception)
* [DifferentLineBreaksFoundException](#differentlinebreaksfoundexception)
* [FileNotFoundException](#filenotfoundexception)
* [IOException](#ioexception)
* [InvalidArgumentException](#invalidargumentexception)

## CommandNotFoundException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class CommandNotFoundException extends \LogicException implements Exception
{
    public function getName(): string;
    public function getCommands(): array;
}
```

## NotSupportedException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class NotSupportedException extends \LogicException implements Exception
{
    public function getPattern(): mixed;
    public function getSearchStrategies(): array;
}
```

## PatternNotFoundException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class PatternNotFoundException extends \RuntimeException implements Exception
{
    public function getPattern(): mixed;
    public function getText(): Text;
}
```

## InvalidLineNumberException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class InvalidLineNumberException extends InvalidArgumentException
{
    public function getLineNumber(): mixed;
    public function getText(): Text;
}
```

## DifferentLineBreaksFoundException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class DifferentLineBreaksFoundException extends \RuntimeException implements Exception
{
    public function getString(): string;
    public function getNumberLineBreakOther(): int;
    public function getNumberLineBreakWindows(): int;
}
```

## FileNotFoundException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class FileNotFoundException extends \RuntimeException implements Exception
{
    public function getPath(): string;
}
```

## IOException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class IOException extends \RuntimeException implements Exception
{
    public function getPath(): string;
}
```

## InvalidArgumentException

```php
<?php

namespace Gnugat\Redaktilo\Exception;

class InvalidArgumentException extends \InvalidArgumentException implements Exception
{
}
```

## Next readings

* [Flat PHP vs Redaktilo](07-flat-php.md)

## Previous readings

* [README](../README.md)
* [Tutorial](01-tutorial.md)
* [Use cases](02-use-cases.md)
* [Reference](03-reference.md)
* [Vocabulary](04-vocabulary.md)
* [Extending](05-extending.md)
