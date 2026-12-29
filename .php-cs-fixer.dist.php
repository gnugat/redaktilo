<?php

/**
 * PHP CS Fixer documentation:
 * - Homepage: https://cs.symfony.com/
 * - List of all available rules: https://cs.symfony.com/doc/rules/index.html
 * - List of all available rule sets: https://cs.symfony.com/doc/ruleSets/index.html
 * - Find / Compare / See History rules: https://mlocati.github.io/php-cs-fixer-configurator
 *
 * To inspect a specific rule (e.g. `blank_line_before_statement`), run:
 *
 * ```console
 * > php-cs-fixer describe blank_line_before_statement
 * ```
 *
 * ------------------------------------------------------------------------------
 *
 * `new \PhpCsFixer\Finder()` is equivalent to:
 *
 * ```php
 * \Symfony\Component\Finder\Finder::create()
 *     ->files()
 *     ->name('/\.php$/')
 *     ->exclude('vendor')
 *     ->ignoreVCSIgnored(true) // Follow rules establish in .gitignore
 *     ->ignoreDotFiles(false) // Do not ignore files starting with `.`, like `.php-cs-fixer-dist.php`
 * ;
 * ```
 */

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude('tests/fixtures')
;

return (new PhpCsFixer\Config())
    ->setRules([
        '@Symfony' => true,
        '@PHP8x0Migration' => true,

        // Risky rule (it changes how scalar arguments are converted), hence `setRiskyAllowed`
        'declare_strict_types' => true,

        // [Symfony] defaults to `['arrays']`, we add `arguments` and `parameters` (PHP 8.0)
        'trailing_comma_in_multiline' => ['elements' => ['arrays', 'arguments', 'parameters']],

        // [Symfony] defaults to `['elements' => ['const', 'method', 'property']]`
        // We exclude `method` for phpspec (no visibility keyword)
        // We exclude `const` because we support PHP 8.0 (const visibility is optional)
        'modifier_keywords' => ['elements' => ['property']],
    ])
    ->setRiskyAllowed(true)
    ->setUsingCache(true)
    ->setFinder($finder)
;
