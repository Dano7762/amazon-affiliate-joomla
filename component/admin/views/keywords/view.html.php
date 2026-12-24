<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Database\DatabaseInterface;

class AajViewKeywords
{
    public array $keywords = [];

    public function __construct(array $config = [], array $paths = []) {}

    public function display($tpl = null): void
    {
        ToolbarHelper::title(Text::_('COM_AAJ_TITLE_KEYWORDS'), 'link');
        ToolbarHelper::custom('keywords.toggle', 'publish', '', 'COM_AAJ_TOGGLE', true);
        ToolbarHelper::deleteList('', 'keywords.delete');

        try {
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $db->setQuery($db->getQuery(true)->select('*')->from('#__aaj_keywords')->order('keyword ASC'));
            $this->keywords = $db->loadAssocList() ?: [];
        } catch (\Exception $e) {}

        include __DIR__ . '/tmpl/default.php';
    }
}
