<script lang="ts">
	import CategoryPanel from '$lib/components/CategoryPanel.svelte';
	import NoteList      from '$lib/components/NoteList.svelte';
	import NoteViewer    from '$lib/components/NoteViewer.svelte';

	import { selectedCategory } from '$lib/stores/categories';
	import { selectedNote }     from '$lib/stores/notes';
</script>

<main class="workspace">

	<section class="panel panel--categories">
		<CategoryPanel />
	</section>

	<section class="panel panel--list">
		<NoteList />
	</section>

	<section class="panel panel--viewer">
		<NoteViewer />
	</section>

</main>

<style>
	.workspace {
		display: grid;
		/* Kategorien: so schmal wie nötig
			 Notizliste: Minimum 180px
			 Viewer:     nimmt den Rest */
		grid-template-columns: min-content minmax(180px, 260px) 1fr;
		flex: 1;
		overflow: hidden;
	}

	.panel {
		display: flex;
		flex-direction: column;
		overflow: hidden;
		border-right: 1px solid var(--color-border);
	}

	.panel--viewer {
		border-right: none;
	}
</style>
