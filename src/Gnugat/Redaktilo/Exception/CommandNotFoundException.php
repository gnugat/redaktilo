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

namespace Gnugat\Redaktilo\Exception;

/**
 * Thrown if the name given to CommandInvoker isn't in its collection.
 *
 * @api
 */
class CommandNotFoundException extends \LogicException implements Exception
{
    /**
     * @param \Gnugat\Redaktilo\Command\Command[] $commands
     */
    public function __construct(
        private string $name,
        private array $commands,
    ) {
        $message = sprintf('The command "%s" was not found in CommandInvoker', $this->name);

        parent::__construct($message);
    }

    public function getName(): string
    {
        return $this->name;
    }

    /** @return \Gnugat\Redaktilo\Command\Command[] */
    public function getCommands(): array
    {
        return $this->commands;
    }
}
