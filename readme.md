# Canonical URLs from Sitemap (Joomla Extension)

A specialized Joomla extension to manage cross-domain canonical links and import URLs directly from your Sitemap XML. This package contains both the management Component and the System Plugin responsible for injecting tags into the `<head>` document.

## Key Features

- **Cross-Domain Canonicalization:** Assign canonical links pointing to external domains, perfect for multi-language ecosystems split across multiple domains.
- **Sitemap Importer:** Easily populate your database by crawling any valid `sitemap.xml`.
- **Searchable Database:** A clean, easy-to-use search filter within the Joomla backend.
- **Joomla 3, 4 & 5 Compatible:** Designed to bridge the gap and work properly across multiple major Joomla releases.
- **PRO Ready:** The database is pre-structured to support custom `<title>` and `<meta robots>` editing in the future PRO versions.

## Installation

Currently, this repository consists of two separate extensions.
1. Zip the `com_canonicalurlsfromsitemap` directory and install it via the Joomla Extension Manager.
2. Zip the `plg_system_canonicalurls` directory and install it via the Joomla Extension Manager.
3. Make sure to **Enable** the `System - Canonical URLs` plugin in the Plugin Manager.

*(Note: Future versions may include a `pkg_` wrapper to install both simultaneously).*

## Usage

1. Go to **Components -> Canonical URLs**.
2. At the bottom of the list, enter the URL of your sitemap (e.g. `https://example.com/sitemap.xml`) and click **Crawl Sitemap**.
3. All URLs will be fetched and listed.
4. Use the search bar to find specific URLs and add your custom canonical URL in the provided input field.
5. Click **Save**. The System Plugin will immediately start injecting the `rel="canonical"` tag on the frontend for the matched URLs.

## Requirements

- PHP 7.4 or newer (PHP 8.x recommended)
- Joomla 3.8+, 4.x, or 5.x

## License

This project is licensed under the MIT License.
