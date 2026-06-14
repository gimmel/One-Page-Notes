<script lang="ts">
	import TopBar from '$lib/components/TopBar.svelte';
</script>

<div class="app">
	<TopBar />
	<slot />
</div>

<style>
	.app {
		display: flex;
		flex-direction: column;
		height: 100dvh;
		overflow: hidden;
	}
</style>
