<?php
/**
 * @version      1.0
 * @package     JP Menu for Yootheme
 * @author      JoomlaPro.com / Claes Norin
 * @copyright   Copyright (C) 2020. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die('Restricted access');

jimport('joomla.form.formfield');

class JFormFieldHeadtext extends JFormField {

    protected $type = 'Headtext';
	
	   public function getLabel() {
	    return "";
	   }
    
    public function getInput() 
	{
	    $plugin = JPluginHelper::getPlugin('system','jp_mega_menu');
		$params=new JRegistry($plugin->params);
		$download_id = $params->get("download_key", "");
		if($download_id != "")
		{
			$db = JFactory::getDbo();
			$query = $db->getQuery(true)
			->select(array('e.extension_id', 'e.type', 'e.name', 'e.manifest_cache', 'us.update_site_id', 'us.enabled', 'us.extra_query'))
			->from($db->quoteName('#__extensions', 'e'))
			->join('LEFT OUTER', $db->quoteName('#__update_sites_extensions', 'use') . ' ON (' . $db->quoteName('e.extension_id') . ' = ' .
				$db->quoteName('use.extension_id') . ')')
			->join('LEFT OUTER', $db->quoteName('#__update_sites', 'us') . ' ON (' . $db->quoteName('us.update_site_id') . ' = ' .
				$db->quoteName('use.update_site_id') . ')')
			->where($db->quoteName('element') . ' = ' . $db->quote('pkg_jpmenu_package'));
			
			

			$db->setQuery($query);
			$component = $db->LoadObject();

			$extension                 = new stdClass;
			$extension->update_site_id = $component->update_site_id;
			$extension->name           = $component->name;
			$extension->type           = 'extension';

			// Link to the PRO version updater XML:
			$extension->location = 'https://extensions.joomlapro.com/index.php?option=com_ochsubscriptions&view=updater&format=xml&element=megamenu_package';
			$extension->enabled              = 1;
			$extension->last_check_timestamp = 0;
			$extension->extra_query          = 'key=' . $download_id;
			if ($component->update_site_id)
			{
				JFactory::getDbo()->updateObject('#__update_sites', $extension, 'update_site_id');
			}
	   }
	   
	   
	   $html[] = '';
	  return implode("\n", $html);
        
    }
}
?>