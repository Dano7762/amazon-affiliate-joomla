<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Database\DatabaseInterface;

class AajViewKeywords
{
    public array $keywords = [];

    public function __construct(array $config = [], array $paths = []) {}

    public function display($tpl = null): void
    {
        ToolbarHelper::title('AAJ - Keyword Auto Linker', 'link');
        ToolbarHelper::custom('keywords.toggle', 'publish', '', 'Enable / Disable', true);
        ToolbarHelper::deleteList('', 'keywords.delete');

        try {
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $db->setQuery($db->getQuery(true)->select('*')->from('#__aaj_keywords')->order('keyword ASC'));
            $this->keywords = $db->loadAssocList() ?: [];
        } catch (\Exception $e) {}

        include __DIR__ . '/tmpl/default.php';
    }
}
