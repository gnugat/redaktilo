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

namespace example\Gnugat\Redaktilo;

use Gnugat\Redaktilo\EditorFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem as SymfonyFilesystem;

class BundleRoutingTest extends TestCase
{
    const CONFIG = '%s/tests/fixtures/%s/routing.yml';

    private $configPath;
    private $expectedConfigPath;

    protected function setUp(): void
    {
        $rootPath = __DIR__.'/../..';

        $sourceFilename = sprintf(self::CONFIG, $rootPath, 'sources');
        $copyFilename = sprintf(self::CONFIG, $rootPath, 'copies');
        $expectationFilename = sprintf(self::CONFIG, $rootPath, 'expectations');

        $fileCopier = new SymfonyFilesystem();
        $fileCopier->copy($sourceFilename, $copyFilename, true);

        $this->configPath = $copyFilename;
        $this->expectedConfigPath = $expectationFilename;
    }

    public function testItAddsAnnotatedRoute(): void
    {
        $editor = EditorFactory::createEditor();

        $file = $editor->open($this->configPath, true);

        $definitionLine = 'acme_demo:';
        $resourceLine = '    resource: "@AcmeDemoBundle/Controller/"';
        $typeLine = '    type: annotation';
        $prefixLine = '    prefix: /';
        $emptyLine = '';

        $editor->insertAbove($file, $definitionLine);
        $editor->insertBelow($file, $resourceLine);
        $editor->insertBelow($file, $typeLine);
        $editor->insertBelow($file, $prefixLine);
        $editor->insertBelow($file, $emptyLine);

        $editor->save($file);

        $expected = file_get_contents($this->expectedConfigPath);
        $actual = file_get_contents($this->configPath);

        $this->assertSame($expected, $actual);
    }
}
