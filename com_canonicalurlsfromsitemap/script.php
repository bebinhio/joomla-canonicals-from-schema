<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerScript;

class com_canonicalurlsfromsitemapInstallerScript extends InstallerScript
{
    public function postflight($type, $parent)
    {
        // Enable the canonical URL plugin
        $db = Factory::getDbo();
        $query = $db->getQuery(true)
            ->update($db->quoteName('#__extensions'))
            ->set($db->quoteName('enabled') . ' = 1')
            ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
            ->where($db->quoteName('folder') . ' = ' . $db->quote('system'))
            ->where($db->quoteName('element') . ' = ' . $db->quote('canonicalurls'));
        $db->setQuery($query);
        $db->execute();
    }

    public function uninstall($parent)
    {
        // Drop the canonical_urls table upon uninstallation
        $db = Factory::getDbo();
        $query = $db->getQuery(true)
            ->drop($db->quoteName('#__canonical_urls'));
        $db->setQuery($query);
        $db->execute();
    }
}
