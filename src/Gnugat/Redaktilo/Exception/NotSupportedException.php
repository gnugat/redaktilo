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

use Gnugat\Redaktilo\Search\SearchStrategy;

/**
 * Thrown if the pattern given to SearchEngine isn't supported by any of its
 * registered strategies.
 *
 * @api
 */
class NotSupportedException extends \LogicException implements Exception
{
    /**
     * @param SearchStrategy[][] $searchStrategies
     */
    public function __construct(
        private mixed $pattern,
        private array $searchStrategies,
    ) {
        $patternMessage = 'given pattern';
        if (is_string($this->pattern) || is_int($this->pattern)) {
            $patternMessage .= ' "'.$this->pattern.'"';
        }

        $message = sprintf(
            'The %s isn\'t supported by the Search Strategies registered in SearchEngine',
            $patternMessage,
        );

        parent::__construct($message);
    }

    public function getPattern(): mixed
    {
        return $this->pattern;
    }

    /** @return SearchStrategy[][] */
    public function getSearchStrategies(): array
    {
        return $this->searchStrategies;
    }
}
