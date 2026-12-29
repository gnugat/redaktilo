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

namespace Gnugat\Redaktilo\Service;

use Gnugat\Redaktilo\Exception\FileNotFoundException;
use Gnugat\Redaktilo\Exception\IOException;
use Gnugat\Redaktilo\Exception\NoFilenameGivenException;
use Gnugat\Redaktilo\File;
use Symfony\Component\Filesystem\Exception\IOException as SymfonyIOException;
use Symfony\Component\Filesystem\Filesystem as SymfonyFilesystem;

/**
 * Manages actual operations on the filesystem using File as a data source.
 */
class Filesystem
{
    public function __construct(
        private SymfonyFilesystem $symfonyFilesystem,
        private ContentFactory $contentFactory,
    ) {
    }

    /**
     * Makes a File out of an existing file.
     *
     * @throws FileNotFoundException
     */
    public function open(string $filename): File
    {
        if (!$this->exists($filename) || false === $content = file_get_contents($filename)) {
            throw new FileNotFoundException($filename);
        }

        return $this->makeFile($filename, $content);
    }

    /**
     * Makes a File out of a new file.
     *
     * @see exists()
     *
     * @throws IOException if the path isn't accessible
     */
    public function create(string $filename): File
    {
        if ($this->exists($filename)) {
            $message = sprintf('Failed to create "%s" because its path is not accessible.', $filename);

            throw new IOException($filename, $message);
        }

        return $this->makeFile($filename, '');
    }

    private function makeFile(string $filename, string $content): File
    {
        $file = File::fromString($content);
        $file->setFilename($filename);

        return $file;
    }

    /**
     * Possible reasons of failure:
     * + path doesn't exists
     * + path isn't accessible.
     */
    public function exists(string $filename): bool
    {
        return file_exists($filename);
    }

    /**
     * Atomically writes the given File's content on the actual file.
     *
     * @throws IOException              if the file cannot be written to
     * @throws NoFilenameGivenException if the file has no filename
     */
    public function write(File $file): void
    {
        $filename = $file->getFilename();
        if (null === $filename) {
            throw new NoFilenameGivenException();
        }
        $content = $this->contentFactory->make($file);

        try {
            $this->symfonyFilesystem->dumpFile($filename, $content);
        } catch (SymfonyIOException $e) {
            $message = sprintf('Failed to write "%s".', $filename);

            throw new IOException($filename, $message, $e);
        }
    }
}
