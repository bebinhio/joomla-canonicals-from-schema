<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Router\Route;

class PlgSystemCanonicalurls extends CMSPlugin
{
    protected $app;

    public function onBeforeCompileHead()
    {
        // Only execute in frontend
        if ($this->app->isClient('administrator')) {
            return;
        }

        // Get the current full URL (including scheme, host, path, and query)
        $uri = Uri::getInstance();
        $currentUrl = $uri->toString(['scheme', 'host', 'path', 'query']);
        
        // Check if the URL ends with a trailing slash
        $endsWithSlash = substr($currentUrl, -1) === '/';
        
        // Normalize the URL, with the second parameter indicating whether to trim the trailing slash
        $normalizedUrl = $this->normalizeUrl($currentUrl, !$endsWithSlash);

        // Get the database connection
        $db = Factory::getDbo();

        // Query to check if the normalized current URL is in the canonical URLs table
        $query = $db->getQuery(true)
            ->select($db->quoteName('canonical_url'))
            ->from($db->quoteName('#__canonical_urls'))
            ->where($db->quoteName('url') . ' = ' . $db->quote($normalizedUrl));

        $db->setQuery($query);
        $canonicalUrl = $db->loadResult();

        // Determine the final canonical URL
        $finalCanonicalUrl = $canonicalUrl ? $canonicalUrl : $normalizedUrl;

        // Add the canonical URL to the document head
        $doc = Factory::getDocument();
        $doc->addHeadLink($finalCanonicalUrl, 'canonical');
    }

    private function normalizeUrl($url, $trimTrailingSlash = true)
    {
        // Ensure the URL is a full URL with scheme and host
        if (!preg_match('/^https?:\/\//', $url)) {
            $url = Uri::root() . ltrim($url, '/');
        }

        // Parse the URL to remove language code
        $parsedUrl = parse_url($url);
        $path = $parsedUrl['path'];

        // Generate SEF URL without language code
        $sefUrl = Route::_($path, false);

        // Normalize the URL by optionally trimming the trailing slash
        if ($trimTrailingSlash) {
            // Remove trailing slash if present
            $sefUrl = rtrim($sefUrl, '/');
        }

        // Rebuild the URL with scheme, host, and normalized path
        $normalizedUrl = $parsedUrl['scheme'] . '://' . $parsedUrl['host'] . $sefUrl;

        // Add query string if present
        if (!empty($parsedUrl['query'])) {
            $normalizedUrl .= '?' . $parsedUrl['query'];
        }

        // Remove trailing slashes and convert to lowercase
        $normalizedUrl = strtolower($normalizedUrl);

        return $normalizedUrl;
    }
}
