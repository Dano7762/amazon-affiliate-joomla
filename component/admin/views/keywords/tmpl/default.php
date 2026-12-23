<?php
defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<div class="container-fluid p-3">

  <p class="text-muted">
    Keywords found in articles are turned into Amazon affiliate links (product page for an ASIN, or an Amazon search).
    Existing links, headings (unless enabled), code blocks and <code>{aaj}</code> shortcodes are left untouched.
    Options: <a href="<?php echo Route::_('index.php?option=com_aaj&view=settings'); ?>">Settings → Auto Linker</a>.
  </p>

  <form action="<?php echo Route::_('index.php?option=com_aaj'); ?>" method="post" class="card mb-4">
    <div class="card-body row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-bold" for="aaj-kw">Keyword</label>
        <input type="text" name="keyword" id="aaj-kw" class="form-control" maxlength="255" required>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold" for="aaj-kw-type">Link to</label>
        <select name="target_type" id="aaj-kw-type" class="form-select">
          <option value="asin">Product (ASIN)</option>
          <option value="search">Amazon search</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold" for="aaj-kw-val">ASIN / search terms</label>
        <input type="text" name="target_value" id="aaj-kw-val" class="form-control" maxlength="255" required placeholder="B0XXXXXXXX">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold" for="aaj-kw-max">Max per article</label>
        <input type="number" name="max_replacements" id="aaj-kw-max" class="form-control" min="0" value="0">
        <small class="text-muted">0 = global limit</small>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">➕ Add</button>
      </div>
    </div>
    <input type="hidden" name="task" value="keywords.save">
    <?php echo HTMLHelper::_('form.token'); ?>
  </form>

  <form action="<?php echo Route::_('index.php?option=com_aaj&view=keywords'); ?>" method="post" name="adminForm" id="adminForm">
    <table class="table table-striped table-sm">
      <thead><tr>
        <th width="20"><input type="checkbox" onclick="Joomla.checkAll(this)"></th>
        <th>Keyword</th><th width="140">Type</th><th>Target</th>
        <th width="110">Max / article</th><th width="90">Status</th>
      </tr></thead>
      <tbody>
      <?php if (empty($this->keywords)): ?>
        <tr><td colspan="6" class="text-center text-muted py-3">No keywords yet.</td></tr>
      <?php else: foreach ($this->keywords as $k): ?>
        <tr>
          <td><input type="checkbox" name="cid[]" value="<?php echo (int) $k['id']; ?>" onclick="Joomla.isChecked(this.checked)"></td>
          <td><?php echo $e($k['keyword']); ?></td>
          <td><?php echo $k['target_type'] === 'search' ? 'Amazon search' : 'Product (ASIN)'; ?></td>
          <td><code><?php echo $e($k['target_value']); ?></code></td>
          <td class="text-center"><?php echo (int) $k['max_replacements'] ?: '—'; ?></td>
          <td><span class="badge bg-<?php echo $k['status'] ? 'success' : 'secondary'; ?>"><?php echo $k['status'] ? 'Active' : 'Disabled'; ?></span></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
  </form>
</div>
