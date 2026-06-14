<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ApiResource(
		operations: [
				new GetCollection(
						uriTemplate: '/notes/{noteId}/history',
						security: "is_granted('READ_NOTE', object)"
				),
		],
		normalizationContext: ['groups' => ['history:read']],
)]
class NoteHistory
{
		#[ORM\Id]
		#[ORM\Column(type: 'uuid', unique: true)]
		#[ORM\GeneratedValue(strategy: 'CUSTOM')]
		#[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
		#[Groups(['history:read'])]
		public Uuid $id;

		#[ORM\ManyToOne(inversedBy: 'history')]
		#[ORM\JoinColumn(nullable: false)]
		public Note $note;

		#[ORM\ManyToOne]
		#[Groups(['history:read'])]
		public User $changedBy;

		// Diff im unified-diff-Format
		#[ORM\Column(type: 'text')]
		#[Groups(['history:read'])]
		public string $diff;

		// Vollständiger Inhalt zum Zeitpunkt der Änderung
		// (ermöglicht Restore ohne Diff-Replay)
		#[ORM\Column(type: 'text')]
		#[Groups(['history:read'])]
		public string $contentSnapshot;

		// Was wurde geändert?
		#[ORM\Column(length: 50)]
		#[Groups(['history:read'])]
		public string $changeType; // 'content', 'title', 'category', 'permissions'

		#[ORM\Column]
		#[Groups(['history:read'])]
		public \DateTimeImmutable $createdAt;

		public function __construct()
		{
				$this->createdAt = new \DateTimeImmutable();
		}
}
