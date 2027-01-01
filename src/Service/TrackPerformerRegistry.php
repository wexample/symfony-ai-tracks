<?php

namespace Wexample\SymfonyAiTracks\Service;

use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Contracts\Translation\TranslatorInterface;
use Wexample\SymfonyAiTracks\Interface\TrackPerformerInterface;

/**
 * The performers known here, collected from every bundle.
 */
final readonly class TrackPerformerRegistry
{
    /** @param iterable<TrackPerformerInterface> $performers */
    public function __construct(
        #[AutowireIterator(TrackPerformerInterface::TAG)]
        private iterable $performers,
        private TranslatorInterface $translator,
    ) {
    }

    /**
     * What the browser is told of each, its words in the reader's language.
     *
     * @return list<array{name: string, label: string, icon: string, formRoute: string|null, openable: bool}>
     */
    public function describe(): array
    {
        $described = [];

        foreach ($this->performers as $performer) {
            $described[] = [
                'name' => $performer->getName(),
                'label' => $this->translator->trans($performer->getLabel()),
                'icon' => $performer->getIcon(),
                'formRoute' => $performer->getFormRoute(),
                'openable' => $performer->isOpenable(),
            ];
        }

        return $described;
    }
}
