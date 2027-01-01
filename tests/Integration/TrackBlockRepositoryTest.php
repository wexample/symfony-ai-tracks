<?php

namespace Wexample\SymfonyAiTracks\Tests\Integration;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Wexample\SymfonyAiTracks\Entity\TrackBlock;
use Wexample\SymfonyAiTracks\Enum\TrackBlockState;
use Wexample\SymfonyAiTracks\Repository\TrackBlockRepository;
use Wexample\SymfonyAiTracks\Service\TrackListService;
use Wexample\SymfonyAiTracks\Tests\Fixtures\App\Entity\Project;

class TrackBlockRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    private TrackBlockRepository $blocks;

    private TrackListService $list;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get('doctrine')->getManager();
        (new SchemaTool($this->entityManager))->createSchema($this->entityManager->getMetadataFactory()->getAllMetadata());
        $this->blocks = self::getContainer()->get('test.track_block_repository');
        $this->list = self::getContainer()->get('test.track_list_service');
    }

    public function testWhatIsLeftOrRecentIsLiveTheOldestFirst(): void
    {
        $project = $this->persist(new Project());
        $this->block($project, 'Over long ago', '2026-01-01')->setState(TrackBlockState::Complete)->setDateEnded(new DateTime('2026-01-01'));
        $this->block($project, 'Waiting', '2026-05-03');
        $this->block($project, 'Running', '2026-01-02')->setState(TrackBlockState::Running);
        $this->block($project, 'Failed lately', '2026-05-02')->setState(TrackBlockState::Failed)->setDateEnded(new DateTime('2026-05-02'));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->assertSame(
            ['Running', 'Failed lately', 'Waiting'],
            array_map(static fn (TrackBlock $block): string => $block->getTitle(), $this->blocks->findLiveSince(new DateTime('2026-05-01')))
        );
        $this->assertCount(4, $this->blocks->findBySubject($project));
        $this->assertEquals([$project->getId()], $this->blocks->findSubjectIdsLeft(Project::class));
        $this->assertCount(4, $this->blocks->findBySubjectClass(Project::class));
        $this->assertSame([], $this->blocks->findBySubject($this->persist(new Project())));
    }

    public function testATrackIsAPerformerInOnePlace(): void
    {
        $here = $this->persist(new Project());
        $there = $this->persist(new Project());

        $tracks = $this->list->describe([
            $this->block($here, 'First', '2026-05-01')->setState(TrackBlockState::Complete),
            $this->block($there, 'Elsewhere', '2026-05-01'),
            $this->block($here, 'Second', '2026-05-01')->setState(TrackBlockState::Running)->setDateStarted(new DateTime('2026-05-01 10:00:00+00:00')),
            $this->block($here, 'Another one', '2026-05-01')->setPerformerId('b'),
        ]);

        $this->assertSame([['First', 'Second'], ['Elsewhere'], ['Another one']], array_map(
            static fn (array $track): array => array_column($track['blocks'], 'title'),
            $tracks
        ));
        $this->assertSame([true, false, false], array_column($tracks, 'active'));
        $this->assertSame('2026-05-01T10:00:00+00:00', $tracks[0]['blocks'][1]['dateStarted']);
        $this->assertSame($here->getId()->toRfc4122(), $tracks[0]['subjectId']);
    }

    public function testEachPerformerIsDescribedForTheBrowser(): void
    {
        $this->assertSame(
            [['name' => 'timer', 'label' => 'Timer', 'icon' => 'ph:bold/timer', 'formRoute' => null, 'openable' => false]],
            self::getContainer()->get('test.track_performer_registry')->describe()
        );
    }

    private function block(
        Project $project,
        string $title,
        string $created
    ): TrackBlock {
        return $this->persist($this->blocks->createNewTrackBlock('timer', $title, $project)->setDateCreated(new DateTime($created)));
    }

    /**
     * @template T of object
     *
     * @param T $entity
     *
     * @return T
     */
    private function persist(object $entity): object
    {
        $this->entityManager->persist($entity);

        return $entity;
    }
}
