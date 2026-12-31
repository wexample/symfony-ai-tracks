<?php

namespace Wexample\SymfonyAiTracks\Enum;

/**
 * Where a block stands.
 */
enum TrackBlockState: string
{
    /** Not started: its turn has not come. */
    case Pending = 'pending';

    case Running = 'running';

    case Complete = 'complete';

    /** Over without having done what it was for: what follows it waits. */
    case Failed = 'failed';

    /** The state a word stands for; one nobody knows says of nothing that it ran. */
    public static function fromWord(?string $word): self
    {
        return self::tryFrom((string) $word) ?? self::Pending;
    }
}
