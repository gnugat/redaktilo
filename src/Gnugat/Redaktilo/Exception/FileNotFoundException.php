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
 * Thrown if the file couldn't be opened.
 *
 * @api
 */
class FileNotFoundException extends \RuntimeException implements Exception
{
    public function __construct(
        private string $path,
        ?\Throwable $previous = null,
    ) {
        $message = sprintf('Failed to open "%s" because it does not exist.', $this->path);

        parent::__construct($message, 0, $previous);
    }

    public function getPath(): string
    {
        return $this->path;
    }
}
