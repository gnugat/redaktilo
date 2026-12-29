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

namespace Gnugat\Redaktilo\Command;

/**
 * Executes a task with the given input.
 *
 * @api
 */
interface Command
{
    public function getName(): string;

    /**
     * @param array<string, mixed> $input
     */
    public function execute(array $input): void;
}
