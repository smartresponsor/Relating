<?php

declare(strict_types=1);

namespace App\Relating\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'relating_relationship_relation')]
#[ORM\Index(columns: ['source_relationship_reference'], name: 'idx_relating_relation_source')]
#[ORM\Index(columns: ['target_relationship_reference'], name: 'idx_relating_relation_target')]
class RelationshipRelationEntity extends RelationAbstractRelatingEntity
{
    #[ORM\Column(type: 'string', length: 36)]
    private string $sourceRelationshipReference;

    #[ORM\Column(type: 'string', length: 36)]
    private string $targetRelationshipReference;

    #[ORM\Column(type: 'string', length: 64)]
    private string $relationKind;

    public function __construct(string $id, string $sourceRelationshipReference, string $targetRelationshipReference, string $relationKind)
    {
        $this->bootEntity($id);
        $this->sourceRelationshipReference = $this->requiredText($sourceRelationshipReference, 'Source relationship reference', 36);
        $this->targetRelationshipReference = $this->requiredText($targetRelationshipReference, 'Target relationship reference', 36);
        $this->relationKind = $this->requiredText($relationKind, 'Relation kind', 64);
    }

    public function sourceRelationshipReference(): string
    {
        return $this->sourceRelationshipReference;
    }

    public function targetRelationshipReference(): string
    {
        return $this->targetRelationshipReference;
    }

    public function relationKind(): string
    {
        return $this->relationKind;
    }
}
