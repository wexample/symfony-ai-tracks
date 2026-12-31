<?php

namespace Wexample\SymfonyAiTracks\Service;

use DateTimeInterface;
use Wexample\SymfonyAiTracks\Entity\TrackBlock;

/**
 * The tracks some blocks make, as `tracks-view` takes them but for what each
 * is called: the application's to say, off its performer.
 */
final readonly class TrackListService
{
    /**
     * One track per performer and per place it works in, in the order their
     * first block comes.
     *
     * @param iterable<TrackBlock> $blocks
     *
     * @return list<array{
     *     id: string,
     *     performerType: string,
     *     performerId: string|null,
     *     subjectId: string|null,
     *     active: bool,
     *     blocks: list<array<string, mixed>>
     * }>
     */
    public function describe(iterable $blocks): array
    {
        $tracks = [];

        foreach ($blocks as $block) {
            $subjectId = $block->getEntityId()?->toRfc4122();
            $id = implode('/', [$subjectId, $block->getPerformerType(), $block->getPerformerId()]);

            $tracks[$id] ??= [
                'id' => $id,
                'performerType' => $block->getPerformerType(),
                'performerId' => $block->getPerformerId(),
                'subjectId' => $subjectId,
                'active' => false,
                'blocks' => [],
            ];

            $tracks[$id]['active'] = $tracks[$id]['active'] || $block->isRunning();
            $tracks[$id]['blocks'][] = $this->describeBlock($block);
        }

        return array_values($tracks);
    }

    /** @return array<string, mixed> */
    private function describeBlock(TrackBlock $block): array
    {
        return [
            'id' => $block->getId()->toRfc4122(),
            'title' => $block->getTitle(),
            'state' => $block->getState()->value,
            'after' => $block->getAfter(),
            'durationEstimated' => $block->getDurationEstimated(),
            'dateStarted' => $this->date($block->getDateStarted()),
            'dateEstimated' => $this->date($block->getDateEstimated()),
            'dateEnded' => $this->date($block->getDateEnded()),
            'error' => $block->getError(),
        ];
    }

    private function date(?DateTimeInterface $date): ?string
    {
        return $date?->format(DATE_ATOM);
    }
}
