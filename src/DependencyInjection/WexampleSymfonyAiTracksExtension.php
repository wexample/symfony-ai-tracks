<?php

namespace Wexample\SymfonyAiTracks\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\SymfonyAiTracks\Interface\TrackPerformerInterface;
use Wexample\SymfonyHelpers\DependencyInjection\AbstractWexampleSymfonyExtension;

class WexampleSymfonyAiTracksExtension extends AbstractWexampleSymfonyExtension
{
    public function load(
        array $configs,
        ContainerBuilder $container
    ): void {
        $this->loadConfig(__DIR__, $container);

        // A service implementing the interface is a performer, whichever
        // bundle ships it: the tag the registry collects follows.
        $container
            ->registerForAutoconfiguration(TrackPerformerInterface::class)
            ->addTag(TrackPerformerInterface::TAG);
    }
}
