<?php
defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Plugin\PluginHelper;

// The content plugin does the rendering: without it the raw shortcode would show up
if (!PluginHelper::isEnabled('content', 'aaj')) {
    return;
}

$type = $params->get('type', 'box');
$atts = ['type' => $type, 'template' => $params->get('template', 'widget-small')];

if ($type === 'box') {
    $atts['asin'] = $params->get('asin', '');
} else {
    $atts['category'] = $params->get('category', '');
    $atts['items']    = (int) $params->get('items', 5);
}

$shortcode = '{aaj';
foreach ($atts as $name => $value) {
    $shortcode .= ' ' . $name . '="' . str_replace(['"', '{', '}'], '', (string) $value) . '"';
}

$html = HTMLHelper::_('content.prepare', $shortcode . '}', '', 'mod_aaj_products.content');

if (trim($html) === '') {
    return;
}

require ModuleHelper::getLayoutPath('mod_aaj_products', $params->get('layout', 'default'));
