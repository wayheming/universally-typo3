# Universally - AI Translation for TYPO3

Translate public TYPO3 pages and add a language switcher. The extension is free to install and requires a [Universally](https://universally.com/) account. The [Free plan](https://universally.com/pricing/) includes up to 2,000 translated words.

## Requirements

- TYPO3 13.4 LTS or 14.3 LTS, PHP 8.2 or later
- A public TYPO3 website that Universally can fetch without a login
- A Universally project using JavaScript serving mode

## Install

In a Composer installation, run the following from the TYPO3 project root after the package is published.

```sh
composer require universally/typo3-universally
```

In a Classic installation, install **Universally - AI Translation** from the TYPO3 Extension Repository via **Admin Tools → Extensions**.

## Connect your site

1. In Universally, create an **Any Website** project with the site's public hostname. Pick its source and target languages, then choose **JavaScript**.
2. In TYPO3, open **Site Management → Sites** and edit your site. Add **Universally - AI Translation** to **Sets for this Site** and save.
3. Click **Edit site settings** for the same site. Under **Universally**, paste your **Public project key** and save. Use the public key from the installation tag or the same key with the `pk_` prefix. The key appears in the website's HTML.
4. In the TYPO3 toolbar, open **Clear cache → Flush frontend caches** so existing pages pick up the settings. Clear any reverse-proxy cache for the site as well.
5. Open the public website, change the language in the switcher, and open another page. Use **Check connection** in Universally to confirm the tag is reachable.
6. To disconnect, clear the **Public project key**, save, and flush the same caches.

For sites that combine Site Sets with a database TypoScript template, make sure the root template does not clear the incoming TypoScript setup. See [TYPO3 Site Sets](https://docs.typo3.org/m/typo3/reference-coreapi/13.4/en-us/ApiOverview/SiteHandling/SiteSets.html) for details.

If your Content Security Policy restricts scripts or fetches, allow `https://scripts.universally.com` in the appropriate directives.

## Translation coverage

The extension installs the Universally JavaScript switcher on the site that enables the set. Universally fetches public HTML and applies translated text in the browser. The extension uses the original page URL. Text that only exists after client-side rendering or behind a login can require separate handling. The site's backend remains outside the integration.

## License

GPL-2.0-or-later. The Universally translation service has [separate terms](https://universally.com/terms/).
