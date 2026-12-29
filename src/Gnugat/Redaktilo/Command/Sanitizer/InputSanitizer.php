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

namespace Gnugat\Redaktilo\Command\Sanitizer;

/**
 * Implementations are used by Commands to sanitize the given input.
 *
 * @api
 */
interface InputSanitizer
{
    /**
     * @param array<string, mixed> $input
     */
    public function sanitize(array $input): mixed;
}
