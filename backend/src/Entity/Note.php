<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\NoteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: NoteRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ApiResource(
		operations: [
				new GetCollection(),
				new Get(),
				new Post(security: "is_granted('ROLE_USER')"),
				new Patch(security: "is_granted('WRITE_NOTE', object)"),
				new Delete(security: "is_granted('DELETE_NOTE', object)"),
		],
		normalizationContext: ['groups' => ['note:read']],
		denormalizationContext: ['groups' => ['note:write']],
		order: ['updatedAt' => 'DESC'],
)]
class Note
{
		#[ORM\Id]
		#[ORM\Column(type: 'uuid', unique: true)]
		#[ORM\GeneratedValue(strategy: 'CUSTOM')]
		#[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
		#[Groups(['note:read'])]
		public Uuid $id;

		#[ORM\Column(length: 255)]
		#[Assert\NotBlank]
		#[Assert\Length(max: 255)]
		#[Groups(['note:read', 'note:write'])]
		public string $title;

		#[ORM\Column(type: 'text')]
		#[Groups(['note:read', 'note:write'])]
		public string $contentMarkdown = '';

		#[ORM\ManyToOne(inversedBy: 'notes')]
		#[ORM\JoinColumn(nullable: false)]
		#[Groups(['note:read', 'note:write'])]
		public Category $category;

		#[ORM\ManyToOne]
		#[ORM\JoinColumn(nullable: false)]
		#[Groups(['note:read'])]
		public User $owner;

		// Öffentlich ohne Login lesbar?
		#[ORM\Column(default: false)]
		#[Groups(['note:read', 'note:write'])]
		public bool $isPublic = false;

		#[ORM\Column]
		#[Groups(['note:read'])]
		public \DateTimeImmutable $createdAt;

		#[ORM\Column]
		#[Groups(['note:read'])]
		public \DateTimeImmutable $updatedAt;

		#[ORM\OneToMany(
				targetEntity: NotePermission::class,
				mappedBy: 'note',
				cascade: ['persist', 'remove']
		)]
		#[Groups(['note:read'])]
		public Collection $permissions;

		#[ORM\OneToMany(
				targetEntity: NoteHistory::class,
				mappedBy: 'note',
				cascade: ['persist']
		)]
		#[ORM\OrderBy(['createdAt' => 'DESC'])]
		public Collection $history;

		public function __construct()
		{
				$this->createdAt   = new \DateTimeImmutable();
				$this->updatedAt   = new \DateTimeImmutable();
				$this->permissions = new ArrayCollection();
				$this->history     = new ArrayCollection();
		}

		#[ORM\PreUpdate]
		public function onUpdate(): void
		{
				$this->updatedAt = new \DateTimeImmutable();
		}
}
