import { browser } from '$app/environment';
import { init, register, getLocaleFromNavigator } from 'svelte-i18n';

register('en', () => import('./locales/en.json'));
register('de', () => import('./locales/de.json'));
register('fr', () => import('./locales/fr.json'));

export function setupI18n(): void {
	init({
		fallbackLocale: 'en',
		initialLocale:  browser
			? (localStorage.getItem('opn_locale') ?? getLocaleFromNavigator())
			: 'en',
	});
}
