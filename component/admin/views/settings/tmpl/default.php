<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
$token = Factory::getApplication()->getFormToken();
$cfg   = $this->config;

$associateLinks = [
    'com'    => 'https://affiliate-program.amazon.com/assoc_credentials/home',
    'ca'     => 'https://associates.amazon.ca/assoc_credentials/home',
    'co.uk'  => 'https://affiliate-program.amazon.co.uk/assoc_credentials/home',
    'de'     => 'https://partnernet.amazon.de/assoc_credentials/home',
    'fr'     => 'https://partenaires.amazon.fr/assoc_credentials/home',
    'it'     => 'https://programma-affiliazione.amazon.it/assoc_credentials/home',
    'es'     => 'https://afiliados.amazon.es/assoc_credentials/home',
    'co.jp'  => 'https://affiliate-program.amazon.co.jp/assoc_credentials/home',
    'com.au' => 'https://affiliate-program.amazon.com.au/assoc_credentials/home',
    'in'     => 'https://affiliate-program.amazon.in/assoc_credentials/home',
    'com.br' => 'https://associados.amazon.com.br/assoc_credentials/home',
    'com.mx' => 'https://afiliados.amazon.com.mx/assoc_credentials/home',
    'nl'     => 'https://partnernet.amazon.nl/assoc_credentials/home',
    'pl'     => 'https://affiliate-program.amazon.pl/assoc_credentials/home',
    'se'     => 'https://affiliate-program.amazon.se/assoc_credentials/home',
    'ae'     => 'https://affiliate-program.amazon.ae/assoc_credentials/home',
    'sg'     => 'https://affiliate-program.amazon.sg/assoc_credentials/home',
];
$currentLink = $associateLinks[$cfg['api_country']] ?? $associateLinks['fr'];

// v3 (Login with Amazon) credentials, same rule as AmazonApi
$isOAuth = str_starts_with($cfg['api_key'] ?? '', 'amzn');
?>
<style>
.aaj-tabs  { display:flex; gap:4px; border-bottom:2px solid var(--color-border-tertiary); margin-bottom:20px; }
.aaj-tab   { padding:8px 18px; cursor:pointer; border:1px solid transparent; border-bottom:none;
             border-radius:4px 4px 0 0; background:var(--color-background-secondary);
             color:var(--color-text-secondary); font-weight:500; font-size:14px; user-select:none; }
.aaj-tab:hover  { background:var(--color-background-tertiary); }
.aaj-tab.active { background:var(--color-background-primary); border-color:var(--color-border-secondary);
                  border-bottom-color:var(--color-background-primary); margin-bottom:-2px;
                  color:var(--color-text-info); }
.aaj-pane  { display:none; }
.aaj-pane.active { display:block; }
.aaj-info  { background:var(--color-background-info); border:1px solid var(--color-border-info);
             border-radius:8px; padding:14px 18px; margin-bottom:16px; font-size:13px;
             color:var(--color-text-primary); }
.aaj-info h6 { margin:0 0 8px; font-size:14px; font-weight:500; color:var(--color-text-info); }
.aaj-info ol { margin:4px 0 0 18px; padding:0; line-height:1.8; }
.aaj-badge { display:inline-block; padding:2px 8px; border-radius:10px; font-size:11px;
             font-weight:500; vertical-align:middle; }
.aaj-badge-oauth   { background:var(--color-background-success); color:var(--color-text-success);
                     border:1px solid var(--color-border-success); }
.aaj-badge-classic { background:var(--color-background-secondary); color:var(--color-text-secondary);
                     border:1px solid var(--color-border-secondary); }
</style>

<form action="<?php echo Route::_('index.php?option=com_aaj&task=settings.save'); ?>"
      method="post" name="adminForm" id="adminForm">
<div style="max-width:920px;padding:20px 10px;">

  <?php if ($cfg['api_status']): ?>
  <div class="alert alert-success mb-3">
    ✅ <strong><?php echo Text::_('COM_AAJ_API_CONNECTED'); ?></strong>
    <?php echo Text::_('COM_AAJ_STORE'); ?> <strong>amazon.<?php echo htmlspecialchars($cfg['api_country']); ?></strong>
    &nbsp;|&nbsp; <?php echo Text::_('COM_AAJ_TAG'); ?> <strong><?php echo htmlspecialchars($cfg['api_tag']); ?></strong>
    &nbsp;|&nbsp; <?php echo Text::_('COM_AAJ_CREDENTIALS_TYPE'); ?> <span class="aaj-badge <?php echo $isOAuth ? 'aaj-badge-oauth' : 'aaj-badge-classic'; ?>">
      <?php echo $isOAuth ? 'v3 (Login with Amazon)' : 'v2 (Cognito)'; ?>
    </span>
  </div>
  <?php endif; ?>

  <div class="aaj-tabs">
    <div class="aaj-tab active" data-tab="api">🔑 <?php echo Text::_('COM_AAJ_TAB_API'); ?></div>
    <div class="aaj-tab" data-tab="general">⚙️ <?php echo Text::_('COM_AAJ_TAB_GENERAL'); ?></div>
    <div class="aaj-tab" data-tab="output">🎨 <?php echo Text::_('COM_AAJ_TAB_OUTPUT'); ?></div>
    <div class="aaj-tab" data-tab="autolink">🔗 <?php echo Text::_('COM_AAJ_TAB_AUTOLINK'); ?></div>
  </div>

  <!-- ======================================================
       TAB API
  ====================================================== -->
  <div class="aaj-pane active" id="aaj-pane-api">

    <div class="aaj-info">
      <h6>📋 <?php echo Text::_('COM_AAJ_HELP_TITLE'); ?></h6>
      <ol>
        <li><?php echo Text::sprintf('COM_AAJ_HELP_1', $currentLink); ?></li>
        <li><?php echo Text::_('COM_AAJ_HELP_2'); ?></li>
        <li><?php echo Text::_('COM_AAJ_HELP_3'); ?></li>
        <li><?php echo Text::_('COM_AAJ_HELP_4'); ?></li>
        <li><?php echo Text::_('COM_AAJ_HELP_5'); ?></li>
      </ol>
      <p style="margin:8px 0 0;font-size:12px;color:var(--color-text-secondary)">
        💡 <?php echo Text::_('COM_AAJ_HELP_FORMAT'); ?>
      </p>
    </div>

    <div class="card">
      <div class="card-body">

        <div class="row mb-3 align-items-center">
          <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_AMAZON_STORE'); ?></label>
          <div class="col-md-5">
            <select name="jform[api_country]" class="form-select" id="aaj-country-select">
              <?php foreach ($this->stores as $code => $label): ?>
              <option value="<?php echo htmlspecialchars($code); ?>"<?php echo $cfg['api_country']===$code?' selected':''; ?>>
                <?php echo htmlspecialchars($label); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="row mb-3 align-items-center">
          <label class="col-md-3 col-form-label fw-bold">
            Client ID
          </label>
          <div class="col-md-6">
            <input type="text" name="jform[api_key]" class="form-control font-monospace"
                   value="<?php echo htmlspecialchars($cfg['api_key']); ?>"
                   placeholder="amzn1.application-oa2-client.xxx"
                   autocomplete="off" style="font-size:12px;">
          </div>
        </div>

        <div class="row mb-3 align-items-center">
          <label class="col-md-3 col-form-label fw-bold">
            Client Secret
          </label>
          <div class="col-md-6">
            <div class="input-group">
              <input type="password" name="jform[api_secret]" class="form-control font-monospace"
                     id="aaj-secret" value="<?php echo htmlspecialchars($cfg['api_secret']); ?>"
                     autocomplete="new-password" style="font-size:12px;">
              <button type="button" class="btn btn-outline-secondary" id="aaj-toggle-secret" title="<?php echo Text::_('COM_AAJ_SHOW_HIDE'); ?>">👁</button>
            </div>
          </div>
        </div>

        <div class="row mb-4 align-items-center">
          <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_ASSOCIATE_TAG'); ?></label>
          <div class="col-md-4">
            <input type="text" name="jform[api_tag]" class="form-control"
                   value="<?php echo htmlspecialchars($cfg['api_tag']); ?>"
                   placeholder="<?php echo Text::_('COM_AAJ_TAG_EXAMPLE'); ?>">
            <small class="text-muted"><?php echo Text::_('COM_AAJ_ASSOCIATE_TAG_DESC'); ?></small>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 offset-md-3">
            <button type="button" class="btn btn-outline-primary px-4" id="aaj-test-api">
              🔌 <?php echo Text::_('COM_AAJ_TEST_CONNECTION'); ?>
            </button>
            <span id="aaj-test-result" class="ms-3 fw-bold"></span>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- ======================================================
       TAB GENERAL
  ====================================================== -->
  <div class="aaj-pane" id="aaj-pane-general">
    <div class="card"><div class="card-body">

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_SHORTCODE_TAG'); ?></label>
        <div class="col-md-4">
          <input type="text" name="jform[shortcode_tag]" class="form-control"
                 value="<?php echo htmlspecialchars($cfg['shortcode_tag']); ?>">
          <small class="text-muted"><?php echo Text::_('COM_AAJ_SHORTCODE_TAG_DESC'); ?></small>
        </div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_CACHE_DURATION'); ?></label>
        <div class="col-md-3">
          <div class="input-group">
            <input type="number" name="jform[cache_duration]" class="form-control"
                   value="<?php echo (int)$cfg['cache_duration']; ?>" min="1" max="8760">
            <span class="input-group-text"><?php echo Text::_('COM_AAJ_HOURS'); ?></span>
          </div>
          <small class="text-muted"><?php echo Text::_('COM_AAJ_CACHE_DURATION_DESC'); ?></small>
        </div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_DISCLAIMER'); ?></label>
        <div class="col-md-6">
          <textarea name="jform[disclaimer]" class="form-control" rows="2"><?php echo htmlspecialchars($cfg['disclaimer']); ?></textarea>
          <small class="text-muted"><?php echo Text::_('COM_AAJ_DISCLAIMER_DESC'); ?></small>
        </div>
      </div>

    </div></div>
  </div>

  <!-- ======================================================
       TAB OUTPUT
  ====================================================== -->
  <div class="aaj-pane" id="aaj-pane-output">
    <div class="card"><div class="card-body">

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_TITLE_LENGTH'); ?></label>
        <div class="col-md-3">
          <div class="input-group">
            <input type="number" name="jform[title_length]" class="form-control"
                   value="<?php echo (int)$cfg['title_length']; ?>" min="0">
            <span class="input-group-text"><?php echo Text::_('COM_AAJ_CHARS'); ?></span>
          </div>
          <small class="text-muted"><?php echo Text::_('COM_AAJ_NO_LIMIT'); ?></small>
        </div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_BUTTON_STYLE'); ?></label>
        <div class="col-md-4">
          <select name="jform[button_style]" class="form-select">
            <option value="amazon"<?php echo $cfg['button_style']==='amazon'?' selected':''; ?>><?php echo Text::_('COM_AAJ_STYLE_AMAZON'); ?></option>
            <option value="standard"<?php echo $cfg['button_style']==='standard'?' selected':''; ?>><?php echo Text::_('COM_AAJ_STYLE_STANDARD'); ?></option>
          </select>
        </div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_DEFAULT_TEMPLATE'); ?></label>
        <div class="col-md-4">
          <select name="jform[box_template]" class="form-select">
            <option value="horizontal"<?php echo $cfg['box_template']==='horizontal'?' selected':''; ?>><?php echo Text::_('COM_AAJ_TPL_HORIZONTAL'); ?></option>
            <option value="vertical"<?php echo $cfg['box_template']==='vertical'?' selected':''; ?>><?php echo Text::_('COM_AAJ_TPL_VERTICAL'); ?></option>
            <option value="list"<?php echo $cfg['box_template']==='list'?' selected':''; ?>><?php echo Text::_('COM_AAJ_TPL_LIST'); ?></option>
          </select>
        </div>
      </div>

    </div></div>
  </div>

  <!-- ======================================================
       TAB AUTO LINKER
  ====================================================== -->
  <div class="aaj-pane" id="aaj-pane-autolink">
    <div class="card"><div class="card-body">
      <input type="hidden" name="jform[autolink_form]" value="1">

      <p class="text-muted"><?php echo Text::sprintf('COM_AAJ_AUTOLINK_INTRO', Route::_('index.php?option=com_aaj&view=keywords')); ?></p>

      <?php foreach ([
          'autolink_enabled'     => ['COM_AAJ_AL_ENABLED', 'COM_AAJ_AL_ENABLED_DESC'],
          'autolink_in_headings' => ['COM_AAJ_AL_HEADINGS', 'COM_AAJ_AL_HEADINGS_DESC'],
          'autolink_in_listings' => ['COM_AAJ_AL_LISTINGS', 'COM_AAJ_AL_LISTINGS_DESC'],
          'autolink_in_modules'  => ['COM_AAJ_AL_MODULES', 'COM_AAJ_AL_MODULES_DESC'],
      ] as $name => [$label, $help]): ?>
      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold" for="aaj-<?php echo $name; ?>"><?php echo Text::_($label); ?></label>
        <div class="col-md-9">
          <input type="checkbox" class="form-check-input" id="aaj-<?php echo $name; ?>" name="jform[<?php echo $name; ?>]" value="1"<?php echo $cfg[$name] ? ' checked' : ''; ?>>
          <small class="text-muted ms-2"><?php echo Text::_($help); ?></small>
        </div>
      </div>
      <?php endforeach; ?>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_REPLACEMENT_LIMIT'); ?></label>
        <div class="col-md-2">
          <input type="number" name="jform[autolink_replacement_limit]" class="form-control" min="0"
                 value="<?php echo (int)$cfg['autolink_replacement_limit']; ?>">
        </div>
        <div class="col-md-7"><small class="text-muted"><?php echo Text::_('COM_AAJ_REPLACEMENT_LIMIT_DESC'); ?></small></div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_MAX_LINKS'); ?></label>
        <div class="col-md-2">
          <input type="number" name="jform[autolink_max_links]" class="form-control" min="0"
                 value="<?php echo (int)$cfg['autolink_max_links']; ?>">
        </div>
        <div class="col-md-7"><small class="text-muted"><?php echo Text::_('COM_AAJ_MAX_LINKS_DESC'); ?></small></div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_LINK_TARGET'); ?></label>
        <div class="col-md-3">
          <select name="jform[autolink_target]" class="form-select">
            <option value="_blank"<?php echo $cfg['autolink_target']==='_blank'?' selected':''; ?>><?php echo Text::_('COM_AAJ_TARGET_BLANK'); ?></option>
            <option value="_self"<?php echo $cfg['autolink_target']==='_self'?' selected':''; ?>><?php echo Text::_('COM_AAJ_TARGET_SELF'); ?></option>
          </select>
        </div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_LINK_REL'); ?></label>
        <div class="col-md-4">
          <input type="text" name="jform[autolink_rel]" class="form-control"
                 value="<?php echo htmlspecialchars($cfg['autolink_rel']); ?>">
        </div>
        <div class="col-md-5"><small class="text-muted"><?php echo Text::_('COM_AAJ_LINK_REL_DESC'); ?></small></div>
      </div>

      <div class="row mb-3 align-items-center">
        <label class="col-md-3 col-form-label fw-bold"><?php echo Text::_('COM_AAJ_CSS_CLASS'); ?></label>
        <div class="col-md-4">
          <input type="text" name="jform[autolink_css_class]" class="form-control"
                 value="<?php echo htmlspecialchars($cfg['autolink_css_class']); ?>">
        </div>
        <div class="col-md-5"><small class="text-muted"><?php echo Text::_('COM_AAJ_CSS_CLASS_DESC'); ?></small></div>
      </div>
    </div></div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4">💾 <?php echo Text::_('COM_AAJ_SAVE_SETTINGS'); ?></button>
    <a href="<?php echo Route::_('index.php?option=com_aaj&view=dashboard'); ?>" class="btn btn-outline-secondary">← <?php echo Text::_('COM_AAJ_MENU_DASHBOARD'); ?></a>
  </div>

</div>
<input type="hidden" name="task" value="settings.save">
<?php echo \Joomla\CMS\HTML\HTMLHelper::_('form.token'); ?>
</form>

<script>
(function () {
    document.querySelectorAll('.aaj-tab').forEach(function(tab) {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.aaj-tab').forEach(function(t){ t.classList.remove('active'); });
            document.querySelectorAll('.aaj-pane').forEach(function(p){ p.classList.remove('active'); });
            this.classList.add('active');
            var pane = document.getElementById('aaj-pane-' + this.dataset.tab);
            if (pane) pane.classList.add('active');
        });
    });

    var secret = document.getElementById('aaj-secret');
    var toggle = document.getElementById('aaj-toggle-secret');
    if (toggle && secret) {
        toggle.addEventListener('click', function() {
            secret.type = secret.type === 'password' ? 'text' : 'password';
        });
    }

    var links = <?php echo json_encode($associateLinks); ?>;
    var sel   = document.getElementById('aaj-country-select');
    var link  = document.getElementById('aaj-assoc-link');
    if (sel) {
        sel.addEventListener('change', function() {
            if (link) link.href = links[this.value] || links['fr'];
        });
    }

    var testBtn = document.getElementById('aaj-test-api');
    var testRes = document.getElementById('aaj-test-result');
    if (testBtn) {
        testBtn.addEventListener('click', function() {
            testBtn.disabled = true;
            testBtn.textContent = '⏳ ' + <?php echo json_encode(Text::_('COM_AAJ_TESTING')); ?>;
            testRes.textContent = '';
            var f = document.adminForm;
            var body = new URLSearchParams({
                api_key:     f.querySelector('[name="jform[api_key]"]').value,
                api_secret:  f.querySelector('[name="jform[api_secret]"]').value,
                api_tag:     f.querySelector('[name="jform[api_tag]"]').value,
                api_country: f.querySelector('[name="jform[api_country]"]').value,
                '<?php echo $token; ?>': '1'
            });
            fetch('index.php?option=com_aaj&task=settings.testApi&format=json', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded'},
                body: body
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                // textContent: the message may quote Amazon's raw response
                testRes.style.color = d.success ? 'var(--color-text-success)' : 'var(--color-text-danger)';
                testRes.textContent = (d.success ? '✅ ' : '❌ ') + d.message;
            })
            .catch(function(e){
                testRes.style.color = 'var(--color-text-danger)';
                testRes.textContent = '❌ ' + e.message;
            })
            .finally(function(){
                testBtn.disabled = false;
                testBtn.textContent = '🔌 ' + <?php echo json_encode(Text::_('COM_AAJ_TEST_CONNECTION')); ?>;
            });
        });
    }
})();
</script>
