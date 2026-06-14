<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Patch;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ApiResource(
		operations: [
				new Post(security: "is_granted('MANAGE_PERMISSIONS', object.note)"),
				new Patch(security: "is_granted('MANAGE_PERMISSIONS', object.note)"),
				new Delete(security: "is_granted('MANAGE_PERMISSIONS', object.note)"),
		],
		normalizationContext: ['groups' => ['permission:read']],
		denormalizationContext: ['groups' => ['permission:write']],
)]
class NotePermission
{
		#[ORM\Id]
		#[ORM\Column(type: 'uuid', unique: true)]
		#[ORM\GeneratedValue(strategy: 'CUSTOM')]
		#[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
		#[Groups(['permission:read', 'note:read'])]
		public Uuid $id;

		#[ORM\ManyToOne(inversedBy: 'permissions')]
		#[ORM\JoinColumn(nullable: false)]
		public Note $note;

		#[ORM\ManyToOne]
		#[ORM\JoinColumn(nullable: false)]
		#[Groups(['permission:read', 'permission:write', 'note:read'])]
		public User $user;

		// Rechte als einzelne Flags – einfach erweiterbar
		#[ORM\Column(default: true)]
		#[Groups(['permission:read', 'permission:write', 'note:read'])]
		public bool $canRead = true;

		#[ORM\Column(default: false)]
		#[Groups(['permission:read', 'permission:write', 'note:read'])]
		public bool $canWrite = false;

		// Sichtbarkeit: darf der User die Note in Listen sehen?
		#[ORM\Column(default: true)]
		#[Groups(['permission:read', 'permission:write', 'note:read'])]
		public bool $canSee = true;
}
