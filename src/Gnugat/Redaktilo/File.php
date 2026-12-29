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

/**
 * Redaktilo's base entity representing a file: it is a Text which has a
 * filename (which is the absolute path with the file name).
 *
 * @api
 */
class File extends Text
{
    private ?string $filename = null;

    /**
     * @api
     */
    public function getFilename(): ?string
    {
        return $this->filename;
    }

    /**
     * @api
     */
    public function setFilename(string $filename): void
    {
        $this->filename = $filename;
    }
}
