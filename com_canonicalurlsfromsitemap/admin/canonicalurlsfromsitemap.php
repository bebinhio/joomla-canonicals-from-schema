<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

class CanonicalUrlsFromSitemapHelper {
    public static function createTable() {
        $db = Factory::getDbo();
        $query = "CREATE TABLE IF NOT EXISTS `#__canonical_urls` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `url` varchar(255) NOT NULL,
            `canonical_url` varchar(255) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `url` (`url`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
        $db->setQuery($query);
        $db->execute();
    }

    public static function dropTable() {
        $db = Factory::getDbo();
        $query = "DROP TABLE IF EXISTS `#__canonical_urls`;";
        $db->setQuery($query);
        $db->execute();
    }
}

// Create the table if it doesn't exist
CanonicalUrlsFromSitemapHelper::createTable();

JLoader::registerPrefix('CanonicalUrlsFromSitemap', JPATH_COMPONENT_ADMINISTRATOR);

$controller = JControllerLegacy::getInstance('CanonicalUrlsFromSitemap');
$controller->execute(Factory::getApplication()->input->getCmd('task'));
$controller->redirect();
