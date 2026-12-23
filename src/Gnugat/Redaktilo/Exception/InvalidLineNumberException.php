<?php

/*
 * This file is part of the Redaktilo project.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Gnugat\Redaktilo\Exception;

use Gnugat\Redaktilo\Text;

/**
 * Thrown if the given line number isn't a positive integer strictly inferior to
 * the total number of lines in text.
 *
 * @api
 */
class InvalidLineNumberException extends InvalidArgumentException
{
    /**
     * @param string $message
     */
    public function __construct(private $lineNumber, private Text $text, $message)
    {
        parent::__construct($message);
    }

    public function getLineNumber()
    {
        return $this->lineNumber;
    }

    /** @return Text */
    public function getText()
    {
        return $this->text;
    }
}
