import { writable } from 'svelte/store';
import { browser }  from '$app/environment';

export type ThemeId =
	| 'bear-light'
	| 'bear-dark'
	| 'nord'
	| 'nord-dark'
	| 'solarized';

const stored = browser
	? (localStorage.getItem('opn_theme') as ThemeId ?? 'bear-light')
	: 'bear-light';

export const theme = writable<ThemeId>(stored);

theme.subscribe((value) => {
	if (!browser) return;
	document.documentElement.setAttribute('data-theme', value);
	localStorage.setItem('opn_theme', value);
});
