<?php

declare(strict_types=1);

namespace App\Relating\Tests;

use App\Relating\Entity\RelationshipRelationEntity;
use PHPUnit\Framework\TestCase;

final class RelationshipRelationIdentityTest extends TestCase
{
    public function testRelationIdentitiesAreTrimmedAndRequired(): void
    {
        $relation = new RelationshipRelationEntity(' relation-1 ', ' source-1 ', ' target-1 ', ' parent ');

        self::assertSame('relation-1', $relation->id());
        self::assertSame('source-1', $relation->sourceRelationshipReference());
        self::assertSame('target-1', $relation->targetRelationshipReference());
        self::assertSame('parent', $relation->relationKind());
    }

    public function testBlankRelationEndpointIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Target relationship reference cannot be empty.');

        new RelationshipRelationEntity('relation-1', 'source-1', '   ', 'parent');
    }

    public function testRelationKindCannotExceedItsColumn(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Relation kind cannot exceed 64 characters.');

        new RelationshipRelationEntity('relation-1', 'source-1', 'target-1', str_repeat('k', 65));
    }
}
