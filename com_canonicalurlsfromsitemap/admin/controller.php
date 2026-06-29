<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;

class canonicalurlsfromsitemapController extends BaseController {
    public function display($cachable = false, $urlparams = false) {
        $view = Factory::getApplication()->input->getCmd('view', 'default');
        Factory::getApplication()->input->set('view', $view);
        parent::display($cachable, $urlparams);
    }

    public function uninstall() {
        canonicalurlsfromsitemapHelper::dropTable();
    }
}
