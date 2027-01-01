<?php

namespace Wexample\SymfonyAiTracks\Tests\Fixtures\App\Service;

use Wexample\SymfonyAiTracks\Interface\TrackPerformerInterface;

class TimerPerformer implements TrackPerformerInterface
{
    public function getName(): string
    {
        return 'timer';
    }

    public function getLabel(): string
    {
        return 'Timer';
    }

    public function getIcon(): string
    {
        return 'ph:bold/timer';
    }

    public function getFormRoute(): ?string
    {
        return null;
    }

    public function isOpenable(): bool
    {
        return false;
    }
}
