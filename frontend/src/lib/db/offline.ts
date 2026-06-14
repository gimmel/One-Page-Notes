// frontend/src/lib/db/offline.ts

import Dexie, { type Table } from 'dexie';

export interface OfflineNote {
	id:              string;
	categoryId:      string;
	title:           string;
	contentMarkdown: string;
	isPublic:        boolean;
	updatedAt:       string;
	syncStatus:      'synced' | 'pending' | 'conflict';
}

export interface OfflineCategory {
	id:         string;
	name:       string;
	icon?:      string;
	sortOrder:  number;
	syncStatus: 'synced' | 'pending';
}

export class OnePageNotesDatabase extends Dexie {
	notes!:      Table<OfflineNote>;
	categories!: Table<OfflineCategory>;

	constructor() {
		super('one-page-notes');   // ← Name der IndexedDB im Browser

		this.version(1).stores({
			notes:      'id, categoryId, updatedAt, syncStatus',
			categories: 'id, name, syncStatus',
		});
	}
}

export const db = new OnePageNotesDatabase();

// Sync-Logik: pending-Einträge zum Server schicken
export async function syncPending(apiClient: any): Promise<void> {
	const pending = await db.notes
		.where('syncStatus')
		.equals('pending')
		.toArray();

	for (const note of pending) {
		try {
			await apiClient.patch(`/notes/${note.id}`, {
				title:           note.title,
				contentMarkdown: note.contentMarkdown,
			});
			await db.notes.update(note.id, { syncStatus: 'synced' });
		} catch (e) {
			// Bei Konflikt: als 'conflict' markieren
			await db.notes.update(note.id, { syncStatus: 'conflict' });
		}
	}
}
