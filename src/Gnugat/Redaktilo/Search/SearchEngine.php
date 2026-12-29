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

namespace Gnugat\Redaktilo\Search;

use Gnugat\Redaktilo\Exception\NotSupportedException;

/**
 * Provides the SearchStrategy which supports the given pattern.
 */
class SearchEngine
{
    /** @var SearchStrategy[][] */
    private array $searchStrategies = [];

    private bool $isSorted = false;

    public function registerStrategy(SearchStrategy $searchStrategy, int $priority = 0): void
    {
        $this->searchStrategies[$priority][] = $searchStrategy;
        $this->isSorted = false;
    }

    /**
     * @throws NotSupportedException If the pattern isn't supported by any registered strategy
     */
    public function resolve(mixed $pattern): SearchStrategy
    {
        if (!$this->isSorted) {
            $this->sortStrategies();
        }

        foreach ($this->searchStrategies as $searchStrategies) {
            foreach ($searchStrategies as $searchStrategy) {
                if ($searchStrategy->supports($pattern)) {
                    return $searchStrategy;
                }
            }
        }

        throw new NotSupportedException($pattern, $this->searchStrategies);
    }

    /**
     * Sort registered strategies according to their priority.
     */
    private function sortStrategies(): void
    {
        krsort($this->searchStrategies);
        $this->isSorted = true;
    }
}
