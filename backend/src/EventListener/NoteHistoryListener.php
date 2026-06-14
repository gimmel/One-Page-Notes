<?php
// backend/src/EventListener/NoteHistoryListener.php

namespace App\EventListener;

use App\Entity\Note;
use App\Entity\NoteHistory;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Bundle\SecurityBundle\Security;

#[AsEntityListener(event: Events::preUpdate, entity: Note::class)]
class NoteHistoryListener
{
		public function __construct(
				private readonly Security               $security,
				private readonly EntityManagerInterface $em,
		) {}

		public function preUpdate(Note $note, LifecycleEventArgs $args): void
		{
				$changes     = $args->getObjectManager()
														->getUnitOfWork()
														->getEntityChangeSet($note);

				$trackedFields = ['title', 'contentMarkdown', 'category', 'isPublic'];
				$relevant      = array_intersect_key($changes, array_flip($trackedFields));

				if (empty($relevant)) {
						return;
				}

				/** @var \App\Entity\User|null $user */
				$user = $this->security->getUser();

				foreach ($relevant as $field => [$oldValue, $newValue]) {
						$entry = new NoteHistory();
						$entry->note      = $note;
						$entry->changedBy = $user;
						$entry->changedAt = new \DateTimeImmutable();
						$entry->field     = $field;
						$entry->oldValue  = $this->serialize($oldValue);
						$entry->newValue  = $this->serialize($newValue);
						$entry->changeType = $this->classifyField($field);

						$this->em->persist($entry);
				}
				// kein flush nötig – Doctrine macht das im selben Transaction
		}

		private function serialize(mixed $value): string
		{
				if ($value === null)   return '';
				if (is_bool($value))   return $value ? 'true' : 'false';
				if (is_object($value)) return (string) $value->getId();
				return (string) $value;
		}

		private function classifyField(string $field): string
		{
				return match($field) {
						'title'           => 'title',
						'contentMarkdown' => 'content',
						'category'        => 'category',
						'isPublic'        => 'permissions',
						default           => 'other',
				};
		}
}
