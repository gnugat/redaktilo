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

use Gnugat\Redaktilo\Exception\InvalidLineNumberException;

class LocationSanitizer implements InputSanitizer
{
    public function __construct(
        private TextSanitizer $textSanitizer,
    ) {
    }

    /**
     * @param array<string, mixed> $input
     *
     * @throws InvalidLineNumberException If the location isn't a positive integer lower than the number of lines
     */
    public function sanitize(array $input): int
    {
        $text = $this->textSanitizer->sanitize($input);
        $location = $input['location'] ?? null;
        if (null === $location) {
            return $text->getCurrentLineNumber();
        }
        if (!is_int($location)) {
            throw new InvalidLineNumberException($location, $text, 'The line number should be an integer');
        }
        if ($location < 0) {
            throw new InvalidLineNumberException($location, $text, 'The line number should be positive');
        }
        if ($location >= $text->getLength()) {
            throw new InvalidLineNumberException($location, $text, 'The line number should be strictly lower than the number of lines');
        }

        return $location;
    }
}
