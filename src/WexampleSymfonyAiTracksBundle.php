<?php

namespace Wexample\SymfonyAiTracks;

use Wexample\SymfonyHelpers\Class\AbstractBundle;
use Wexample\SymfonyHelpers\Interface\LoaderBundleInterface;

/**
 * Who does what, side by side over time: one track each, time going sideways.
 * Front-end only: the bundle exists so that the loader finds its assets. Who
 * the tracks are, and what runs on them, is the application's to say.
 */
class WexampleSymfonyAiTracksBundle extends AbstractBundle implements LoaderBundleInterface
{
}
