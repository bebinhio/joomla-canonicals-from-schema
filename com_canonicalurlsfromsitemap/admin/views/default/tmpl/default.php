<?php
defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;

$items = $this->items;
$pagination = $this->pagination;
?>
<div class="text-center mb-4">
    <img src="<?php echo Joomla\CMS\Uri\Uri::root(); ?>administrator/components/com_canonicalurlsfromsitemap/images/cc_logo.png" alt="Canonical URLs Logo" style="max-height: 80px; margin-bottom: 20px;" />
</div>
<form action="<?php echo Route::_('index.php?option=com_canonicalurlsfromsitemap'); ?>" method="post" id="adminForm" name="adminForm">
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-5 offset-md-7">
            <div class="input-group">
                <input type="text" name="filter_search" id="filter_search" class="form-control" value="<?php echo $this->escape($this->filter_search); ?>" placeholder="Search URL..." />
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary" onclick="document.adminForm.limitstart.value=0; document.adminForm.submit();">Search</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('filter_search').value=''; document.adminForm.limitstart.value=0; document.adminForm.submit();">Clear</button>
                </div>
            </div>
        </div>
    </div>
<table class="table table-striped">
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 40%;">URL</th>
                <th style="width: 45%;">Canonical URL</th>
                <th style="width: 10%; text-align: center;">Open</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item) : ?>
                <tr>
                    <td><?php echo $item->id; ?></td>
                    <td style="word-break: break-all;"><?php echo $item->url; ?></td>
                    <td><input type="text" class="form-control w-100" style="width: 100%; min-width: 350px;" name="canonical_url[<?php echo $item->id; ?>]" value="<?php echo $item->canonical_url; ?>"></td>
                    <td class="text-center">
                        <a href="<?php echo $item->url; ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Open Link in new tab">
                            <span class="icon-eye" aria-hidden="true"></span>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="pagination">
        <?php echo $pagination->getListFooter(); ?>
    </div>
    <input type="hidden" name="limitstart" id="limitstart" value="<?php echo $this->state->get('list.start'); ?>" />
    <input type="hidden" name="list[limit]" value="<?php echo $this->state->get('list.limit'); ?>" />
    <input type="hidden" name="task" value="">
    <input type="hidden" name="debug" value="form_submitted">
    <button type="button" class="btn btn-primary" onclick="document.adminForm.task.value='default.save'; document.adminForm.submit();">Save</button>
    <?php echo HTMLHelper::_('form.token'); ?>
</form>

<!-- Sitemap URL input form -->
<form action="index.php?option=com_canonicalurlsfromsitemap&task=default.crawlSitemap" method="post" id="sitemapForm" name="sitemapForm">
    <label for="sitemapUrl">Sitemap URL:</label>
    <input type="text" name="sitemap_url" id="sitemapUrl" class="form-control" required>
    <button type="submit" class="btn btn-primary">Crawl Sitemap</button>
    <?php echo HTMLHelper::_('form.token'); ?>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.pagination a').forEach(function(el) {
        el.addEventListener('click', function(event) {
            event.preventDefault();
            var limitstartMatch = this.getAttribute('onclick').match(/document.adminForm.limitstart.value=(\d+);/);
            // var limitstartMatch = this.getAttribute('href').match(/limitstart=(\d+)/);
            if (limitstartMatch && limitstartMatch[1]) {
                var limitstart = limitstartMatch[1];
                document.getElementById('limitstart').value = limitstart;
                console.log('Setting limitstart in form:', limitstart);
                document.getElementById('adminForm').submit();
            } else {
                console.log('Failed to extract limitstart value from:', this.getAttribute('onclick'));
            }
        });
    });
});

</script>
