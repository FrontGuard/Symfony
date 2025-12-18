<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Delete;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ApiResource(
    operations: [
        new GetCollection(
            security: "is_granted('ROLE_USER')"
        ),
        new Post(
            uriTemplate: '/group-members/add',
            security: "is_granted('ROLE_USER')",
            name: 'group_member_add'
        ),
        new Delete(
            security: "is_granted('ROLE_USER')"
        )
    ],
    normalizationContext: ['groups' => ['group_member:read']]
)]
class GroupMember
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['group_member:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: GroupEntity::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['group_member:read'])]
    private ?GroupEntity $group = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['group_member:read'])]
    private ?User $user = null;

    #[ORM\Column]
    #[Groups(['group_member:read'])]
    private ?\DateTimeImmutable $joinedAt = null;

    public function __construct()
    {
        $this->joinedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getGroup(): ?GroupEntity { return $this->group; }
    public function setGroup(?GroupEntity $g): static { $this->group = $g; return $this; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }

    public function getJoinedAt(): ?\DateTimeImmutable { return $this->joinedAt; }
}
