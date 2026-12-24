<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\Database\DatabaseInterface;

class AajControllerKeywords extends BaseController
{
    public function save(): void
    {
        $this->checkToken();
        $app  = Factory::getApplication();
        $in   = $app->input;
        $kw   = trim($in->getString('keyword', ''));
        $type = $in->getCmd('target_type', 'asin') === 'search' ? 'search' : 'asin';
        $val  = trim($in->getString('target_value', ''));
        $max  = max(0, $in->getInt('max_replacements', 0));

        if ($type === 'asin') {
            $val = strtoupper($val);
        }
        if ($kw === '' || $val === '' || ($type === 'asin' && !preg_match('/^[A-Z0-9]{10}$/', $val))) {
            $app->enqueueMessage(Text::_('COM_AAJ_ERR_KEYWORD'), 'error');
            $this->setRedirect(Route::_('index.php?option=com_aaj&view=keywords', false));
            return;
        }

        $db  = Factory::getContainer()->get(DatabaseInterface::class);
        $now = Factory::getDate()->toSql();
        try {
            $db->setQuery($db->getQuery(true)->insert('#__aaj_keywords')
                ->columns($db->quoteName(['keyword', 'target_type', 'target_value', 'max_replacements', 'status', 'date_created', 'date_updated']))
                ->values(implode(',', [$db->quote($kw), $db->quote($type), $db->quote($val), $max, 1, $db->quote($now), $db->quote($now)])))
                ->execute();
            $app->enqueueMessage(Text::_('COM_AAJ_KEYWORD_ADDED'));
        } catch (\Exception $e) {
            // UNIQUE KEY on keyword
            $app->enqueueMessage(Text::_('COM_AAJ_ERR_KEYWORD_EXISTS'), 'error');
        }
        $this->setRedirect(Route::_('index.php?option=com_aaj&view=keywords', false));
    }

    public function toggle(): void
    {
        $this->checkToken();
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        foreach (array_map('intval', Factory::getApplication()->input->get('cid', [], 'array')) as $id) {
            $db->setQuery($db->getQuery(true)->update('#__aaj_keywords')
                ->set('status = 1 - status')->where('id = ' . $id))->execute();
        }
        $this->setRedirect(Route::_('index.php?option=com_aaj&view=keywords', false));
    }

    public function delete(): void
    {
        $this->checkToken();
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        foreach (array_map('intval', Factory::getApplication()->input->get('cid', [], 'array')) as $id) {
            $db->setQuery($db->getQuery(true)->delete('#__aaj_keywords')->where('id = ' . $id))->execute();
        }
        $this->setRedirect(Route::_('index.php?option=com_aaj&view=keywords', false));
    }

    public function display($cachable = false, $urlparams = []) { return $this; }
}
