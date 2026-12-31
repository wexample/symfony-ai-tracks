<?php

namespace Wexample\SymfonyAiTracks\Entity\Traits\Manipulator;

use Wexample\SymfonyAiTracks\Entity\TrackBlock;
use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;

trait TrackBlockEntityManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return TrackBlock::class;
    }
}
