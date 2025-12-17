<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class GroupMember
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: GroupEntity::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?GroupEntity $group = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $joinedAt = null;

    public function getId(): ?int { return $this->id; }

    public function getGroup(): ?GroupEntity { return $this->group; }
    public function setGroup(?GroupEntity $g): static { $this->group = $g; return $this; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }

    public function getJoinedAt(): ?\DateTimeImmutable { return $this->joinedAt; }
    public function setJoinedAt(\DateTimeImmutable $v): static { $this->joinedAt = $v; return $this; }
}
