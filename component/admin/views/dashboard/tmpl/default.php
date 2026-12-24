<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
?>
<div class="container-fluid p-3">
  <div class="row mb-3">
    <div class="col-auto">
      <img src="<?php echo \Joomla\CMS\Uri\Uri::root(true); ?>/media/com_aaj/img/aaj-illustration.png" alt="AAJ - Amazon Affiliate for Joomla" height="180">
    </div>
    <div class="col">
      <h2><?php echo Text::_('COM_AAJ_HEADING'); ?></h2>
      <?php if (!$this->apiReady): ?>
        <div class="alert alert-warning">
          ⚠️ <?php echo Text::_('COM_AAJ_API_NOT_CONFIGURED'); ?>
          <a href="<?php echo \Joomla\CMS\Router\Route::_('index.php?option=com_aaj&view=settings'); ?>" class="btn btn-sm btn-warning ms-2"><?php echo Text::_('COM_AAJ_CONFIGURE_API'); ?></a>
        </div>
      <?php else: ?>
        <div class="alert alert-success">✅ <?php echo Text::_('COM_AAJ_API_CONNECTED_FULL'); ?></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="row g-3">
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <div class="fs-1 fw-bold text-primary"><?php echo $this->totalProducts; ?></div>
        <div><?php echo Text::_('COM_AAJ_CACHED_PRODUCTS'); ?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <div class="fs-1 fw-bold text-info"><?php echo $this->totalLists; ?></div>
        <div><?php echo Text::_('COM_AAJ_CACHED_LISTS'); ?></div>
      </div>
    </div>
  </div>
  <div class="card mt-4">
    <div class="card-header"><strong><?php echo Text::_('COM_AAJ_SHORTCODE_REFERENCE'); ?></strong></div>
    <div class="card-body">
      <p><code>{aaj type="box" asin="B0ABC12345"}</code> — <?php echo Text::_('COM_AAJ_REF_BOX'); ?></p>
      <p><code>{aaj type="box" asin="B001,B002" template="vertical"}</code> — <?php echo Text::_('COM_AAJ_REF_BOXES'); ?></p>
      <p><code>{aaj type="link" asin="B0ABC12345" title="<?php echo Text::_('COM_AAJ_REF_TITLE'); ?>"}</code> — <?php echo Text::_('COM_AAJ_REF_LINK'); ?></p>
      <p><code>{aaj type="bestseller" category="283155" items="5"}</code> — <?php echo Text::_('COM_AAJ_REF_BESTSELLER'); ?></p>
      <p><code>{aaj type="new_releases" category="283155" items="5"}</code> — <?php echo Text::_('COM_AAJ_REF_NEW'); ?></p>
      <p><code>{aaj type="field" asin="B0ABC12345" field="price"}</code> — <?php echo Text::_('COM_AAJ_REF_FIELD'); ?></p>
    </div>
  </div>
</div>
