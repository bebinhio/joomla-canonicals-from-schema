<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;

class CanonicalUrlsFromSitemapControllerDefault extends BaseController {
    public function display($cachable = false, $urlparams = false) {
        $view = Factory::getApplication()->input->getCmd('view', 'default');
        Factory::getApplication()->input->set('view', $view);
        parent::display($cachable, $urlparams);
    }

    public function save() {
        $input = Factory::getApplication()->input;
        $data = $input->get('canonical_url', [], 'array');

        $db = Factory::getDbo();
        foreach ($data as $id => $canonicalUrl) {
            try {
                $query = $db->getQuery(true)
                    ->update($db->quoteName('#__canonical_urls'))
                    ->set($db->quoteName('canonical_url') . ' = ' . $db->quote($canonicalUrl))
                    ->where($db->quoteName('id') . ' = ' . (int)$id);
                $db->setQuery($query);
                $db->execute();
            } catch (Exception $e) {
                Factory::getApplication()->enqueueMessage("Failed to save canonical URL for ID $id: " . $e->getMessage(), 'error');
            }
        }

        $this->setRedirect(Route::_('index.php?option=com_canonicalurlsfromsitemap&view=default', false), 'Canonical URLs saved.');
    }

    public function crawlSitemap() {
        $input = Factory::getApplication()->input;
        $sitemapUrl = $input->getString('sitemap_url');

        if (empty($sitemapUrl)) {
            Factory::getApplication()->enqueueMessage("Sitemap URL is empty.", 'error');
            $this->setRedirect('index.php?option=com_canonicalurlsfromsitemap');
            return;
        }

        // Fetch the sitemap content
        $sitemapContent = file_get_contents($sitemapUrl);

        if ($sitemapContent === false) {
            Factory::getApplication()->enqueueMessage("Failed to fetch sitemap.", 'error');
            $this->setRedirect('index.php?option=com_canonicalurlsfromsitemap');
            return;
        }

        // Parse the sitemap XML
        $sitemapXml = simplexml_load_string($sitemapContent);

        if ($sitemapXml === false) {
            Factory::getApplication()->enqueueMessage("Failed to parse sitemap.", 'error');
            $this->setRedirect('index.php?option=com_canonicalurlsfromsitemap');
            return;
        }

        foreach ($sitemapXml->url as $urlElement) {
            $url = (string) $urlElement->loc;
            $this->insertUrl($url);
        }

        Factory::getApplication()->enqueueMessage("Sitemap crawling completed.");
        $this->setRedirect('index.php?option=com_canonicalurlsfromsitemap');
    }

    private function insertUrl($url) {
        $normalizedUrl = $this->normalizeUrl($url);

        $db = Factory::getDbo();
        $query = $db->getQuery(true)
                    ->select('COUNT(*)')
                    ->from($db->quoteName('#__canonical_urls'))
                    ->where($db->quoteName('url') . ' = ' . $db->quote($normalizedUrl));
        $db->setQuery($query);
        $exists = $db->loadResult();

        if (!$exists) {
            $query = $db->getQuery(true)
                        ->insert($db->quoteName('#__canonical_urls'))
                        ->columns(array($db->quoteName('url'), $db->quoteName('canonical_url')))
                        ->values($db->quote($normalizedUrl) . ', ' . $db->quote(''));
            $db->setQuery($query);
            $db->execute();
        }
    }

    private function normalizeUrl($url) {
        return Route::_($url); // Use Route to generate SEF URL
    }
}
