<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<div class="container-fluid p-3">

  <p class="text-muted">
    <?php echo Text::sprintf('COM_AAJ_KEYWORDS_INTRO', Route::_('index.php?option=com_aaj&view=settings')); ?>
  </p>

  <form action="<?php echo Route::_('index.php?option=com_aaj'); ?>" method="post" class="card mb-4">
    <div class="card-body row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-bold" for="aaj-kw"><?php echo Text::_('COM_AAJ_KEYWORD'); ?></label>
        <input type="text" name="keyword" id="aaj-kw" class="form-control" maxlength="255" required>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold" for="aaj-kw-type"><?php echo Text::_('COM_AAJ_LINK_TO'); ?></label>
        <select name="target_type" id="aaj-kw-type" class="form-select">
          <option value="asin"><?php echo Text::_('COM_AAJ_TARGET_ASIN'); ?></option>
          <option value="search"><?php echo Text::_('COM_AAJ_TARGET_SEARCH'); ?></option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold" for="aaj-kw-val"><?php echo Text::_('COM_AAJ_TARGET_VALUE'); ?></label>
        <input type="text" name="target_value" id="aaj-kw-val" class="form-control" maxlength="255" required placeholder="B0XXXXXXXX">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold" for="aaj-kw-max"><?php echo Text::_('COM_AAJ_MAX_PER_ARTICLE'); ?></label>
        <input type="number" name="max_replacements" id="aaj-kw-max" class="form-control" min="0" value="0">
        <small class="text-muted"><?php echo Text::_('COM_AAJ_GLOBAL_LIMIT'); ?></small>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">➕ <?php echo Text::_('COM_AAJ_ADD'); ?></button>
      </div>
    </div>
    <input type="hidden" name="task" value="keywords.save">
    <?php echo HTMLHelper::_('form.token'); ?>
  </form>

  <form action="<?php echo Route::_('index.php?option=com_aaj&view=keywords'); ?>" method="post" name="adminForm" id="adminForm">
    <table class="table table-striped table-sm">
      <thead><tr>
        <th width="20"><input type="checkbox" onclick="Joomla.checkAll(this)"></th>
        <th><?php echo Text::_('COM_AAJ_KEYWORD'); ?></th><th width="140"><?php echo Text::_('COM_AAJ_COL_TYPE'); ?></th><th><?php echo Text::_('COM_AAJ_COL_TARGET'); ?></th>
        <th width="110"><?php echo Text::_('COM_AAJ_COL_MAX'); ?></th><th width="90"><?php echo Text::_('COM_AAJ_COL_STATUS'); ?></th>
      </tr></thead>
      <tbody>
      <?php if (empty($this->keywords)): ?>
        <tr><td colspan="6" class="text-center text-muted py-3"><?php echo Text::_('COM_AAJ_NO_KEYWORDS'); ?></td></tr>
      <?php else: foreach ($this->keywords as $k): ?>
        <tr>
          <td><input type="checkbox" name="cid[]" value="<?php echo (int) $k['id']; ?>" onclick="Joomla.isChecked(this.checked)"></td>
          <td><?php echo $e($k['keyword']); ?></td>
          <td><?php echo $k['target_type'] === 'search' ? Text::_('COM_AAJ_TARGET_SEARCH') : Text::_('COM_AAJ_TARGET_ASIN'); ?></td>
          <td><code><?php echo $e($k['target_value']); ?></code></td>
          <td class="text-center"><?php echo (int) $k['max_replacements'] ?: '—'; ?></td>
          <td><span class="badge bg-<?php echo $k['status'] ? 'success' : 'secondary'; ?>"><?php echo $k['status'] ? Text::_('COM_AAJ_ACTIVE') : Text::_('COM_AAJ_DISABLED'); ?></span></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
  </form>
</div>
