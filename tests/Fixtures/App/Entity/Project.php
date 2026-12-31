<?php

namespace Wexample\SymfonyAiTracks\Tests\Fixtures\App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;

/**
 * Something the application holds, with something running in it.
 */
#[ORM\Entity]
class Project extends AbstractEntity
{
}
