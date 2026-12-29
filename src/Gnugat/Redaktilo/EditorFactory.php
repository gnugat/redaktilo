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

use Gnugat\Redaktilo\Service\EditorBuilder;

/**
 * @author Wouter J <wouter@wouterj.nl>
 *
 * @api
 */
final class EditorFactory
{
    /**
     * @api
     */
    public static function createBuilder(): EditorBuilder
    {
        return new EditorBuilder();
    }

    /**
     * @api
     */
    public static function createEditor(): Editor
    {
        return self::createBuilder()->getEditor();
    }
}
