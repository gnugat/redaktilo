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

namespace spec\Gnugat\Redaktilo;

use PhpSpec\ObjectBehavior;

class EditorFactorySpec extends ObjectBehavior
{
    function it_creates_default_editor_instances(): void
    {
        $this->createEditor()->shouldReturnAnInstanceOf('Gnugat\Redaktilo\Editor');
    }

    function it_creates_builders(): void
    {
        $this->createBuilder()->shouldReturnAnInstanceOf('Gnugat\Redaktilo\Service\EditorBuilder');
    }
}
