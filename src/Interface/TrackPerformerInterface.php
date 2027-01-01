<?php

namespace Wexample\SymfonyAiTracks\Interface;

/**
 * Who carries out the blocks of a type: how it is shown, and where a block of
 * its own is asked for. Any service implementing it is known to the tracks —
 * a bundle ships its performers as it ships its pages.
 */
interface TrackPerformerInterface
{
    public const string TAG = 'wexample_symfony_ai_tracks.performer';

    /** What the blocks name it by (`TrackBlock::getPerformerType()`). */
    public function getName(): string;

    /** A translation key, or the words themselves. */
    public function getLabel(): string;

    /** An icon of the design system: `ph:bold/timer`. */
    public function getIcon(): string;

    /**
     * The page asking for what a block of its own needs, opened over the
     * tracks: exposed to the browser. Null for one whose blocks are not added
     * by hand.
     */
    public function getFormRoute(): ?string;

    /**
     * Whether what a block of its did can be looked at, once started: pressed,
     * it is then told to the application, which opens it.
     */
    public function isOpenable(): bool;
}
