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
            uriTemplate: '/media/upload',
            security: "is_granted('ROLE_USER')",
            name: 'media_upload'
        ),
        new Delete(
            security: "is_granted('ROLE_USER')"
        )
    ],
    normalizationContext: ['groups' => ['media:read']]
)]
class Media
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['media:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['media:read'])]
    private ?string $url = null;

    #[ORM\Column(length: 20)]
    #[Groups(['media:read'])]
    private ?string $type = null;

    #[ORM\Column]
    #[Groups(['media:read'])]
    private ?\DateTimeImmutable $uploadedAt = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['media:read'])]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Post::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['media:read'])]
    private ?Post $post = null;

    public function __construct()
    {
        $this->uploadedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getUrl(): ?string { return $this->url; }
    public function setUrl(string $v): static { $this->url = $v; return $this; }

    public function getType(): ?string { return $this->type; }
    public function setType(string $v): static { $this->type = $v; return $this; }

    public function getUploadedAt(): ?\DateTimeImmutable { return $this->uploadedAt; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): static { $this->user = $u; return $this; }

    public function getPost(): ?Post { return $this->post; }
    public function setPost(?Post $p): static { $this->post = $p; return $this; }
}
