<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ORM\Table(name: 'post_like')]
#[ApiResource(
    operations: [
        new Post(
            uriTemplate: '/likes/toggle/{post}',
            security: "is_granted('ROLE_USER')",
            name: 'post_like_toggle'
        )
    ],
    normalizationContext: ['groups' => ['post_like:read']]
)]
class PostLike
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['post_like:read'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['post_like:read'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['post_like:read'])]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Post::class, inversedBy: 'likes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['post_like:read'])]
    private ?Post $post = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }

    public function getPost(): ?Post { return $this->post; }
    public function setPost(?Post $p): static { $this->post = $p; return $this; }
}
