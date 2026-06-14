<?php
// backend/src/Security/Voter/NoteVoter.php

namespace App\Security\Voter;

use App\Entity\Note;
use App\Entity\User;
use App\Entity\NotePermission;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class NoteVoter extends Voter
{
		// Aktionen, über die der Voter entscheidet
		const READ  = 'NOTE_READ';
		const WRITE = 'NOTE_WRITE';
		const VIEW  = 'NOTE_VIEW';   // in Liste sichtbar

		protected function supports(string $attribute, mixed $subject): bool
		{
				return in_array($attribute, [self::READ, self::WRITE, self::VIEW])
						&& $subject instanceof Note;
		}

		protected function voteOnAttribute(
				string         $attribute,
				mixed          $subject,
				TokenInterface $token
		): bool {
				/** @var Note $note */
				$note = $subject;

				// Öffentliche Notizen darf jeder lesen/sehen
				if ($note->isPublic && $attribute !== self::WRITE) {
						return true;
				}

				/** @var User|null $user */
				$user = $token->getUser();

				// Ab hier muss man eingeloggt sein
				if (!$user instanceof User) {
						return false;
				}

				// Eigentümer darf alles
				if ($note->owner === $user) {
						return true;
				}

				// Berechtigungen der Note prüfen
				foreach ($note->permissions as $permission) {
						if ($permission->user !== $user) {
								continue;
						}

						return match($attribute) {
								self::READ  => $permission->canRead,
								self::WRITE => $permission->canWrite,
								self::VIEW  => $permission->canSee,
								default     => false,
						};
				}

				return false;
		}
}
