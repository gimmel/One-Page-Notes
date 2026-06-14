<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
#[ApiResource(
		operations: [
				new GetCollection(),
				new Get(),
				new Post(security: "is_granted('ROLE_USER')"),
				new Patch(security: "is_granted('EDIT_CATEGORY', object)"),
				new Delete(security: "is_granted('EDIT_CATEGORY', object)"),
		],
		normalizationContext: ['groups' => ['category:read']],
		denormalizationContext: ['groups' => ['category:write']],
)]
class Category
{
		#[ORM\Id]
		#[ORM\Column(type: 'uuid', unique: true)]
		#[ORM\GeneratedValue(strategy: 'CUSTOM')]
		#[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
		#[Groups(['category:read', 'note:read'])]
		public Uuid $id;

		#[ORM\Column(length: 100)]
		#[Assert\NotBlank]
		#[Assert\Length(max: 100)]
		#[Groups(['category:read', 'category:write', 'note:read'])]
		public string $name;

		#[ORM\ManyToOne]
		#[ORM\JoinColumn(nullable: false)]
		#[Groups(['category:read'])]
		public User $owner;

		#[ORM\Column(nullable: true)]
		#[Groups(['category:read', 'category:write'])]
		public ?string $icon = null;       // z.B. Lucide-Icon-Name

		#[ORM\Column(default: 0)]
		#[Groups(['category:read', 'category:write'])]
		public int $sortOrder = 0;

		#[ORM\Column]
		#[Groups(['category:read'])]
		public \DateTimeImmutable $createdAt;

		#[ORM\OneToMany(targetEntity: Note::class, mappedBy: 'category')]
		public Collection $notes;

		public function __construct()
		{
				$this->createdAt = new \DateTimeImmutable();
				$this->notes     = new ArrayCollection();
		}
}
