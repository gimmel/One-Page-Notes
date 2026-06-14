<script lang="ts">
	import { onMount, onDestroy } from 'svelte';
	import { EditorView, basicSetup } from 'codemirror';
	import { markdown }              from '@codemirror/lang-markdown';
	import { oneDark }               from '@codemirror/theme-one-dark';
	import { marked }                from 'marked';

	export let content = '';
	export let onChange: (value: string) => void = () => {};

	let editorEl: HTMLDivElement;
	let previewEl: HTMLDivElement;
	let view: EditorView;

	$: if (previewEl) {
		previewEl.innerHTML = marked.parse(content) as string;
	}

	onMount(() => {
		view = new EditorView({
			doc: content,
			extensions: [
				basicSetup,
				markdown(),
				oneDark,
				EditorView.updateListener.of((update) => {
					if (update.docChanged) {
						content = update.state.doc.toString();
						onChange(content);
					}
				}),
			],
			parent: editorEl,
		});
	});

	onDestroy(() => view?.destroy());
</script>

<div class="editor-split">
	<div class="editor-split__pane editor-split__pane--markdown">
		<div class="pane-label">Markdown</div>
		<div bind:this={editorEl} class="codemirror-wrapper" />
	</div>

	<div class="editor-split__divider" />

	<div class="editor-split__pane editor-split__pane--preview">
		<div class="pane-label">Vorschau</div>
		<div bind:this={previewEl} class="markdown-preview" />
	</div>
</div>

<style>
	.editor-split {
		display: grid;
		grid-template-columns: 1fr 3px 1fr;
		height: 100%;
		overflow: hidden;
	}

	.editor-split__pane {
		display: flex;
		flex-direction: column;
		overflow: hidden;
	}

	.editor-split__divider {
		background: var(--color-border);
		cursor: col-resize;
	}

	.pane-label {
		font-size: 0.75rem;
		color: var(--color-text-muted);
		padding: 4px 10px;
		background: var(--color-surface-alt);
		border-bottom: 1px solid var(--color-border);
	}

	.codemirror-wrapper {
		flex: 1;
		overflow: auto;
	}

	.markdown-preview {
		flex: 1;
		overflow: auto;
		padding: 16px;
	}

	/* Markdown-Styling */
	.markdown-preview :global(h1) { font-size: 1.8rem; margin: 0 0 1rem; }
	.markdown-preview :global(h2) { font-size: 1.4rem; margin: 1.5rem 0 0.75rem; }
	.markdown-preview :global(pre) {
		background: var(--color-surface-alt);
		padding: 12px;
		border-radius: 4px;
		overflow-x: auto;
	}
	.markdown-preview :global(code) {
		font-family: 'Fira Code', monospace;
		font-size: 0.9em;
	}
	.markdown-preview :global(blockquote) {
		border-left: 3px solid var(--color-accent);
		margin: 0;
		padding-left: 1rem;
		color: var(--color-text-muted);
	}
</style>
