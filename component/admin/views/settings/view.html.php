<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Component\ComponentHelper;

class AajViewSettings
{
    public array $config  = [];
    public bool  $apiReady = false;
    public array $stores  = [];

    public function __construct(array $config = [], array $paths = []) {}

    public function display($tpl = null): void
    {
        ToolbarHelper::title(Text::_('COM_AAJ_TITLE_SETTINGS'), 'cog');
        ToolbarHelper::apply('settings.save', 'JTOOLBAR_SAVE');

        $p = ComponentHelper::getParams('com_aaj');
        $this->config = [
            'api_key'               => $p->get('api_key', ''),
            'api_secret'            => $p->get('api_secret', ''),
            'api_tag'               => $p->get('api_tag', ''),
            'api_country'           => $p->get('api_country', 'com'),
            'api_status'            => (bool) $p->get('api_status', false),
            'cache_duration'        => (int)  $p->get('cache_duration', 720),
            'shortcode_tag'         => $p->get('shortcode_tag', 'aaj'),
            'disclaimer'            => $p->get('disclaimer', ''),
            'title_length'          => (int)  $p->get('title_length', 100),
            'button_style'          => $p->get('button_style', 'amazon'),
            'box_template'          => $p->get('box_template', 'horizontal'),
            'bestseller_template'   => $p->get('bestseller_template', 'horizontal'),
            'new_releases_template' => $p->get('new_releases_template', 'horizontal'),
            'autolink_enabled'           => (int) $p->get('autolink_enabled', 1),
            'autolink_replacement_limit' => (int) $p->get('autolink_replacement_limit', 2),
            'autolink_max_links'         => (int) $p->get('autolink_max_links', 6),
            'autolink_target'            => $p->get('autolink_target', '_blank'),
            'autolink_rel'               => $p->get('autolink_rel', 'sponsored nofollow'),
            'autolink_css_class'         => $p->get('autolink_css_class', ''),
            'autolink_in_headings'       => (int) $p->get('autolink_in_headings', 0),
            'autolink_in_listings'       => (int) $p->get('autolink_in_listings', 0),
            'autolink_in_modules'        => (int) $p->get('autolink_in_modules', 1),
        ];
        $this->apiReady = $this->config['api_status'];
        $this->stores = [
            'com'=>Text::_('COM_AAJ_STORE_COM'),'ca'=>Text::_('COM_AAJ_STORE_CA'),'co.uk'=>Text::_('COM_AAJ_STORE_CO_UK'),
            'de'=>Text::_('COM_AAJ_STORE_DE'),'fr'=>Text::_('COM_AAJ_STORE_FR'),'it'=>Text::_('COM_AAJ_STORE_IT'),'es'=>Text::_('COM_AAJ_STORE_ES'),
            'co.jp'=>Text::_('COM_AAJ_STORE_CO_JP'),'com.au'=>Text::_('COM_AAJ_STORE_COM_AU'),'in'=>Text::_('COM_AAJ_STORE_IN'),
            'com.br'=>Text::_('COM_AAJ_STORE_COM_BR'),'com.mx'=>Text::_('COM_AAJ_STORE_COM_MX'),'nl'=>Text::_('COM_AAJ_STORE_NL'),
            'pl'=>Text::_('COM_AAJ_STORE_PL'),'se'=>Text::_('COM_AAJ_STORE_SE'),'ae'=>Text::_('COM_AAJ_STORE_AE'),'sg'=>Text::_('COM_AAJ_STORE_SG'),
        ];

        $tmpl = __DIR__ . '/tmpl/default.php';
        if (is_file($tmpl)) include $tmpl;
    }
}
