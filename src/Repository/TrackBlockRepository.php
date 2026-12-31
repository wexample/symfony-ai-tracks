<?php

namespace Wexample\SymfonyAiTracks\Repository;

use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;
use Wexample\SymfonyAiTracks\Entity\TrackBlock;
use Wexample\SymfonyAiTracks\Entity\Traits\Manipulator\TrackBlockEntityManipulatorTrait;
use Wexample\SymfonyAiTracks\Enum\TrackBlockState;
use Wexample\SymfonyHelpers\Entity\Interfaces\AbstractEntityInterface;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * The blocks of the tracks, wherever they are done.
 *
 * @method TrackBlock|null find($id, $lockMode = null, $lockVersion = null)
 */
class TrackBlockRepository extends AbstractRepository
{
    use TrackBlockEntityManipulatorTrait;

    private const array STATES_LEFT = [TrackBlockState::Pending->value, TrackBlockState::Running->value];

    /** A block whose turn has not come, done by $performerType in $subject. */
    public function createNewTrackBlock(
        string $performerType,
        string $title,
        ?AbstractEntityInterface $subject = null
    ): TrackBlock {
        $block = (new TrackBlock())->setPerformerType($performerType)->setTitle($title);

        return $subject ? $block->setLinkedEntity($subject) : $block;
    }

    /**
     * @return list<TrackBlock> what is left to do, runs, or was over since
     *                          then, whatever it is done in: the oldest first
     */
    public function findLiveSince(DateTimeInterface $since): array
    {
        return $this->createQueryBuilder('block')
            ->where('block.state IN (:left)')
            ->orWhere('block.dateEnded >= :since')
            ->setParameter('left', self::STATES_LEFT)
            ->setParameter('since', $since, Types::DATETIME_MUTABLE)
            ->orderBy('block.dateCreated', 'ASC')
            ->addOrderBy('block.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param class-string $class
     *
     * @return list<Uuid> the subjects of that class with something left to do, or running
     */
    public function findSubjectIdsLeft(string $class): array
    {
        return array_column($this->createQueryBuilder('block')
            ->select('DISTINCT block.entityId')
            ->where('block.state IN (:left)')
            ->andWhere('block.entityType = :type')
            ->setParameter('left', self::STATES_LEFT)
            ->setParameter('type', $class)
            ->getQuery()
            ->getResult(), 'entityId');
    }

    /** That block, and only if it is done in $subject. */
    public function findOneOfSubject(
        AbstractEntityInterface $subject,
        Uuid $id
    ): ?TrackBlock {
        return $this->findOneBy([
            'id' => $id,
            'entityType' => $this->getEntityManager()->getClassMetadata($subject::class)->getName(),
            'entityId' => $subject->getId(),
        ]);
    }

    /** @return list<TrackBlock> those done in $subject */
    public function findBySubject(AbstractEntityInterface $subject): array
    {
        return $this->createQueryBuilder('block')
            ->where('block.entityType = :type')
            ->andWhere('block.entityId = :id')
            // A proxy is mapped as the class it stands for.
            ->setParameter('type', $this->getEntityManager()->getClassMetadata($subject::class)->getName())
            ->setParameter('id', $subject->getId(), UuidType::NAME)
            ->getQuery()
            ->getResult();
    }

    /**
     * @param class-string $class
     *
     * @return list<TrackBlock> those done in any subject of that class
     */
    public function findBySubjectClass(string $class): array
    {
        return $this->findBy(['entityType' => $class]);
    }
}
