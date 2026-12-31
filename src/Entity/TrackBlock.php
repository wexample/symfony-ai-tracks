<?php

namespace Wexample\SymfonyAiTracks\Entity;

use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyAiTracks\Enum\TrackBlockState;
use Wexample\SymfonyAiTracks\Repository\TrackBlockRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Traits\HasTitleTrait;
use Wexample\SymfonyHelpers\Entity\Traits\LinkedToEntityTrait;

/**
 * Something that takes time: what it is, who does it, and what it comes after.
 *
 * It does not do the work, it names who does: a type the application knows,
 * and which one where there are several. The same performer is one track, which
 * nothing keeps: the blocks say which tracks there are. Where it is done, what
 * the application holds, is its linked entity (`LinkedToEntityTrait`).
 */
#[ORM\Entity(repositoryClass: TrackBlockRepository::class)]
#[ORM\Table(name: 'track_block')]
#[ORM\Index(columns: ['entity_type', 'entity_id'])]
#[ORM\Index(columns: ['state', 'date_ended'])]
class TrackBlock extends AbstractEntity
{
    use HasTitleTrait;
    use LinkedToEntityTrait;

    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $performerType;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    protected ?string $performerId = null;

    /**
     * What the performer is asked, in its own terms.
     *
     * @var array<string, mixed>
     */
    #[ORM\Column(type: Types::JSON)]
    protected array $options = [];

    /**
     * The blocks to be complete before it starts, by identifier: one of them
     * may be gone.
     *
     * @var list<string>
     */
    #[ORM\Column(name: 'after_blocks', type: Types::JSON)]
    protected array $after = [];

    #[ORM\Column(type: Types::STRING, length: 16, enumType: TrackBlockState::class)]
    protected TrackBlockState $state = TrackBlockState::Pending;

    /** How long it should take, in seconds, for a performer that can tell. */
    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $durationEstimated = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateCreated = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateStarted = null;

    /** When it should be over, for a performer that can tell. */
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateEstimated = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateEnded = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $error = null;

    public function getPerformerType(): string
    {
        return $this->performerType;
    }

    public function setPerformerType(string $performerType): static
    {
        $this->performerType = $performerType;

        return $this;
    }

    public function getPerformerId(): ?string
    {
        return $this->performerId;
    }

    public function setPerformerId(?string $performerId): static
    {
        $this->performerId = $performerId;

        return $this;
    }

    /** @return array<string, mixed> */
    public function getOptions(): array
    {
        return $this->options;
    }

    /** @param array<string, mixed> $options */
    public function setOptions(array $options): static
    {
        $this->options = $options;

        return $this;
    }

    /** @return list<string> */
    public function getAfter(): array
    {
        return $this->after;
    }

    /** @param list<string> $after */
    public function setAfter(array $after): static
    {
        $this->after = $after;

        return $this;
    }

    public function getState(): TrackBlockState
    {
        return $this->state;
    }

    public function setState(TrackBlockState $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function isRunning(): bool
    {
        return TrackBlockState::Running === $this->state;
    }

    public function getDurationEstimated(): ?float
    {
        return $this->durationEstimated;
    }

    public function setDurationEstimated(?float $durationEstimated): static
    {
        $this->durationEstimated = $durationEstimated;

        return $this;
    }

    public function getDateCreated(): ?DateTimeInterface
    {
        return $this->dateCreated;
    }

    public function setDateCreated(?DateTimeInterface $dateCreated): static
    {
        $this->dateCreated = $dateCreated;

        return $this;
    }

    public function getDateStarted(): ?DateTimeInterface
    {
        return $this->dateStarted;
    }

    public function setDateStarted(?DateTimeInterface $dateStarted): static
    {
        $this->dateStarted = $dateStarted;

        return $this;
    }

    public function getDateEstimated(): ?DateTimeInterface
    {
        return $this->dateEstimated;
    }

    public function setDateEstimated(?DateTimeInterface $dateEstimated): static
    {
        $this->dateEstimated = $dateEstimated;

        return $this;
    }

    public function getDateEnded(): ?DateTimeInterface
    {
        return $this->dateEnded;
    }

    public function setDateEnded(?DateTimeInterface $dateEnded): static
    {
        $this->dateEnded = $dateEnded;

        return $this;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): static
    {
        $this->error = $error;

        return $this;
    }
}
