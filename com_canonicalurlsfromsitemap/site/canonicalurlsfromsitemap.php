<?php
defined('_JEXEC') or die;

class PlgSystemcanonicalurlsfromsitemap extends JPlugin {
    public function onBeforeCompileHead() {
        $app = JFactory::getApplication();
        if ($app->isClient('administrator')) {
            return;
        }

        $uri = JUri::getInstance();
        $url = $uri->toString(['path', 'query']);

        $db = JFactory::getDbo();
        $query = $db->getQuery(true)
                    ->select($db->quoteName('canonical_url'))
                    ->from($db->quoteName('#__canonical_urls'))
                    ->where($db->quoteName('url') . ' = ' . $db->quote($url));

        $db->setQuery($query);
        $canonicalUrl = $db->loadResult();

        if (!$canonicalUrl) {
            $canonicalUrl = JUri::current();
        }

        $document = JFactory::getDocument();
        $document->addCustomTag('<link rel="canonical" href="' . htmlspecialchars($canonicalUrl) . '" />');
    }
}
