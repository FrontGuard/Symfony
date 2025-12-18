<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Delete;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ApiResource(
    operations: [
        new Get(
            security: "is_granted('ROLE_USER')"
        ),
        new GetCollection(
            security: "is_granted('ROLE_USER')"
        ),
        new Post(
            uriTemplate: '/friendships/send-request',
            security: "is_granted('ROLE_USER')",
            name: 'friendship_send_request'
        ),
        new Post(
            uriTemplate: '/friendships/{id}/accept',
            security: "is_granted('ROLE_USER')",
            name: 'friendship_accept'
        ),
        new Post(
            uriTemplate: '/friendships/{id}/reject',
            security: "is_granted('ROLE_USER')",
            name: 'friendship_reject'
        ),
        new Delete(
            security: "is_granted('ROLE_USER')"
        )
    ],
    normalizationContext: ['groups' => ['friendship:read']]
)]
class Friendship
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['friendship:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    #[Groups(['friendship:read'])]
    private ?string $status = 'pending';

    #[ORM\Column]
    #[Groups(['friendship:read'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['friendship:read'])]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['friendship:read'])]
    private ?User $friend = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $v): static { $this->status = $v; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }

    public function getFriend(): ?User { return $this->friend; }
    public function setFriend(?User $u): static { $this->friend = $u; return $this; }
}
