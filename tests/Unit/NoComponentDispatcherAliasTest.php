<?php

declare(strict_types=1);

namespace Nowo\SepaPaymentBundle\Tests\Unit;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

use function file_get_contents;
use function str_contains;
use function str_ends_with;

/**
 * Symfony 8.2 deprecates the autowiring alias of the component EventDispatcherInterface. Nothing in src/ may type-hint it
 * (the contracts interface or Psr's is enough to dispatch) or wire it by id; an aliased import, used for instanceof
 * checks of hasListeners(), is fine.
 */
final class NoComponentDispatcherAliasTest extends TestCase
{
    public function testSourcesDoNotAutowireTheComponentDispatcherAlias(): void
    {
        $offenders = [];
        $files     = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../../src', FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $path = (string) $file;
            if (!str_ends_with($path, '.php') && !str_ends_with($path, '.yaml') && !str_ends_with($path, '.xml')) {
                continue;
            }
            $code = (string) file_get_contents($path);
            // PHP: the plain import (an `as` alias, used for instanceof checks of hasListeners(), is fine). Config: any mention.
            $plain = str_contains($code, 'use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;');
            $wired = !str_ends_with($path, '.php') && str_contains($code, 'Component\\EventDispatcher\\EventDispatcherInterface');
            if ($plain || $wired) {
                $offenders[] = $path;
            }
        }

        self::assertSame([], $offenders);
    }
}
