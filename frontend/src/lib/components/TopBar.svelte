<script lang="ts">
	import { _ } from 'svelte-i18n';
	import {
		FolderPlus, FolderMinus, FolderEdit,
		FilePlus, SortAsc, Clock,
		Save, Edit2, Eye, Users,
		Globe, History, Settings, LogIn, LogOut
	} from 'lucide-svelte';
	import { auth } from '$lib/stores/auth';
</script>

<header class="topbar">

	<div class="topbar__section topbar__section--categories">
		<button title={$_('topbar.category.new')}>
			<FolderPlus size={18} />
		</button>
		<button title={$_('topbar.category.rename')}>
			<FolderEdit size={18} />
		</button>
		<button title={$_('topbar.category.delete')}>
			<FolderMinus size={18} />
		</button>
	</div>

	<div class="topbar__section topbar__section--list">
		<button title={$_('topbar.list.sort_alpha')}>
			<SortAsc size={18} />
		</button>
		<button title={$_('topbar.list.sort_newest')}>
			<Clock size={18} />
		</button>
	</div>

	<div class="topbar__section topbar__section--viewer">
		<button title={$_('topbar.note.new')}>
			<FilePlus size={18} />
		</button>
		<button title={$_('topbar.note.editor')}>
			<Edit2 size={18} />
		</button>
		<button title={$_('topbar.note.preview')}>
			<Eye size={18} />
		</button>
		<button title={$_('topbar.note.save')}>
			<Save size={18} />
		</button>
		<button title={$_('topbar.note.permissions')}>
			<Users size={18} />
		</button>
		<button title={$_('topbar.note.publish')}>
			<Globe size={18} />
		</button>
		<button title={$_('topbar.note.history')}>
			<History size={18} />
		</button>

		<div class="topbar__spacer" />

		<button title={$_('topbar.app.settings')}>
			<Settings size={18} />
		</button>

		{#if $auth.user}
			<span class="topbar__username">{$auth.user.displayName}</span>
			<button title={$_('topbar.app.logout')}>
				<LogOut size={18} />
			</button>
		{:else}
			<button title={$_('topbar.app.login')}>
				<LogIn size={18} />
			</button>
		{/if}
	</div>

</header>


<style>
	.topbar {
		display: flex;
		align-items: center;
		height: 44px;
		background: var(--color-surface);
		border-bottom: 1px solid var(--color-border);
		flex-shrink: 0;
	}

	.topbar__section {
		display: flex;
		align-items: center;
		gap: 2px;
		padding: 0 8px;
		height: 100%;
		border-right: 1px solid var(--color-border);
	}

	/* Viewer-Section füllt den restlichen Platz */
	.topbar__section--viewer {
		flex: 1;
		border-right: none;
	}

	.topbar__spacer {
		flex: 1;
	}

	.topbar__username {
		font-size: 0.85rem;
		color: var(--color-text-muted);
		padding: 0 6px;
	}

	button {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 32px;
		height: 32px;
		border: none;
		background: transparent;
		border-radius: 4px;
		cursor: pointer;
		color: var(--color-text);
		transition: background 0.15s;
	}

	button:hover {
		background: var(--color-hover);
	}
</style>
