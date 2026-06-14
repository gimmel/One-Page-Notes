<?php

namespace App\Security\Voter;

use App\Entity\Note;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class NoteVoter extends Voter
{
		const READ              = 'READ_NOTE';
		const WRITE             = 'WRITE_NOTE';
		const DELETE            = 'DELETE_NOTE';
		const MANAGE_PERMISSIONS = 'MANAGE_PERMISSIONS';

		protected function supports(string $attribute, mixed $subject): bool
		{
				return in_array($attribute, [
						self::READ,
						self::WRITE,
						self::DELETE,
						self::MANAGE_PERMISSIONS,
				]) && $subject instanceof Note;
		}

		protected function voteOnAttribute(
				string $attribute,
				mixed $subject,
				TokenInterface $token
		): bool {
				/** @var Note $note */
				$note = $subject;
				$user = $token->getUser();

				// Öffentliche Notizen kann jeder lesen
				if ($attribute === self::READ && $note->isPublic) {
						return true;
				}

				// Ab hier muss man eingeloggt sein
				if (!$user instanceof User) {
						return false;
				}

				// Owner darf alles
				if ($note->owner === $user) {
						return true;
				}

				// Permission-Check
				foreach ($note->permissions as $permission) {
						if ($permission->user !== $user) {
								continue;
						}
						return match($attribute) {
								self::READ               => $permission->canRead,
								self::WRITE              => $permission->canWrite,
								self::MANAGE_PERMISSIONS => false, // nur Owner
								self::DELETE             => false, // nur Owner
								default                  => false,
						};
				}

				return false;
		}
}
