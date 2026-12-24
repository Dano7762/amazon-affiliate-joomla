<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
?>
<form action="<?php echo \Joomla\CMS\Router\Route::_('index.php?option=com_aaj'); ?>" method="post" name="adminForm" id="adminForm">
<div class="container-fluid p-3">
  <div class="d-flex justify-content-between mb-3">
    <div class="d-flex gap-2">
      <input type="text" id="aaj-asin" class="form-control form-control-sm" style="width:180px" placeholder="<?php echo Text::_('COM_AAJ_ENTER_ASIN'); ?>">
      <button type="button" class="btn btn-sm btn-primary" id="aaj-fetch"><?php echo Text::_('COM_AAJ_FETCH_PRODUCT'); ?></button>
    </div>
    <small class="text-muted align-self-center"><?php echo Text::sprintf('COM_AAJ_PRODUCTS_COUNT', $this->total); ?></small>
  </div>
  <div id="aaj-msg" class="mb-2" style="display:none"></div>
  <table class="table table-striped table-sm">
    <thead><tr>
      <th width="20"><input type="checkbox" onclick="Joomla.checkAll(this)"></th>
      <th width="60"><?php echo Text::_('COM_AAJ_COL_IMAGE'); ?></th><th><?php echo Text::_('COM_AAJ_COL_TITLE'); ?></th><th width="120">ASIN</th>
      <th width="90"><?php echo Text::_('COM_AAJ_COL_PRICE'); ?></th><th width="80"><?php echo Text::_('COM_AAJ_COL_RATING'); ?></th><th width="140"><?php echo Text::_('COM_AAJ_COL_UPDATED'); ?></th>
    </tr></thead>
    <tbody>
    <?php if (empty($this->products)): ?>
      <tr><td colspan="7" class="text-center text-muted py-3"><?php echo Text::_('COM_AAJ_NO_PRODUCTS'); ?></td></tr>
    <?php else: foreach ($this->products as $p):
        $imgs = json_decode($p['image_ids'] ?? '{}', true); ?>
      <tr>
        <td><input type="checkbox" name="cid[]" value="<?php echo (int)$p['id']; ?>" onclick="Joomla.isChecked(this.checked)"></td>
        <td><?php if (!empty($imgs['small'])): ?><img src="<?php echo htmlspecialchars($imgs['small']); ?>" height="45"><?php endif; ?></td>
        <td><strong><?php echo htmlspecialchars($p['title'] ?? ''); ?></strong></td>
        <td><code><?php echo htmlspecialchars($p['asin']); ?></code></td>
        <td><?php echo htmlspecialchars(($p['currency']??'').' '.($p['price']??'')); ?></td>
        <td><?php echo $p['rating'] ? '⭐ '.number_format((float)$p['rating'],1) : '—'; ?></td>
        <td><small><?php echo htmlspecialchars($p['date_updated']??''); ?></small></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<input type="hidden" name="task" value="">
<input type="hidden" name="boxchecked" value="0">
<?php echo \Joomla\CMS\HTML\HTMLHelper::_('form.token'); ?>
</form>
<script>
document.getElementById('aaj-fetch')?.addEventListener('click', function() {
  var asin = document.getElementById('aaj-asin').value.trim();
  if (!asin) return;
  var msg = document.getElementById('aaj-msg');
  msg.style.display='block'; msg.className='alert alert-info'; msg.textContent=<?php echo json_encode(Text::_('COM_AAJ_LOADING')); ?>;
  fetch('index.php?option=com_aaj&task=api.fetchAsin&<?php echo \Joomla\CMS\Session\Session::getFormToken(); ?>=1&asin='+encodeURIComponent(asin))
    .then(r=>r.json()).then(d=>{
      msg.className = d.success ? 'alert alert-success' : 'alert alert-danger';
      msg.textContent = d.success ? '✅ '+d.data.title : '❌ '+d.message;
      if (d.success) setTimeout(()=>location.reload(), 1000);
    })
    .catch(() => { msg.className = 'alert alert-danger'; msg.textContent = '❌ ' + <?php echo json_encode(Text::_('COM_AAJ_REQUEST_FAILED')); ?>; });
});
</script>
