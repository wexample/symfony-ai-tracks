<?php

namespace Wexample\SymfonyAiTracks\Tests\Fixtures\App;

use Wexample\SymfonyAiTracks\WexampleSymfonyAiTracksBundle;
use Wexample\SymfonyTesting\Tests\Fixtures\AbstractFixtureKernel;

class AppKernel extends AbstractFixtureKernel
{
    protected function getFixtureDir(): string
    {
        return __DIR__;
    }

    protected function getExtraBundles(): iterable
    {
        return [
            new WexampleSymfonyAiTracksBundle(),
        ];
    }

    protected function getConfigFiles(): array
    {
        return [__DIR__.'/config/config.yaml'];
    }
}
