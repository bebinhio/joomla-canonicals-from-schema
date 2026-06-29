<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Log\Log;

class CanonicalUrlsFromSitemapModelDefault extends ListModel {
    protected function populateState($ordering = null, $direction = null) {
        $app = Factory::getApplication();

        // Load the limit and start parameters
        $limit = $app->getUserStateFromRequest($this->context . '.list.limit', 'list[limit]', $app->get('list_limit', 20), 'uint');
        $this->setState('list.limit', $limit);

        $start = $app->getUserStateFromRequest($this->context . '.list.start', 'limitstart', 0, 'uint');
        $this->setState('list.start', $start);

        $search = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
        $this->setState('filter.search', $search);

        // Log the populated state
        $logMessage = "Pagination State - Limit: $limit, Start: $start, Request: " . json_encode($app->input->getArray());
        Log::add($logMessage, Log::DEBUG, 'com_canonicalurlsfromsitemap');

        // Call the parent populateState method
        parent::populateState($ordering, $direction);
    }

    protected function getListQuery() {
        $db = Factory::getDbo();
        $query = $db->getQuery(true)
                    ->select('*')
                    ->from($db->quoteName('#__canonical_urls'));

        // Apply ordering and direction
        $ordering = $this->getState('list.ordering', 'id');
        $direction = $this->getState('list.direction', 'ASC');
        $query->order($db->quoteName($ordering) . ' ' . $db->escape($direction));

        // Filter by search in url or canonical_url
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            $search = $db->quote('%' . $db->escape($search, true) . '%');
            $query->where('(' . $db->quoteName('url') . ' LIKE ' . $search . 
                          ' OR ' . $db->quoteName('canonical_url') . ' LIKE ' . $search . ')');
        }

        // Add pagination limits
        $limit = $this->getState('list.limit');
        $start = $this->getState('list.start');
        $query->setLimit($limit, $start);

        // Log the query for debugging
        $logMessage = "SQL Query: " . $query->dump();
        Log::add($logMessage, Log::DEBUG, 'com_canonicalurlsfromsitemap');

        return $query;
    }

    public function getPagination() {
        // Initialize the pagination object
        $total = $this->getTotal();
        $limitstart = $this->getState('list.start');
        $limit = $this->getState('list.limit');
        $pagination = new JPagination($total, $limitstart, $limit);

        return $pagination;
    }

    public function getItems() {
        $items = parent::getItems();
        return $items;
    }
}
