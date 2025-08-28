<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_jpmenu
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */



defined('_JEXEC') or die;

// Include the menu functions only once
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\Module\Menu\Site\Helper\MenuHelper;


jimport('joomla.version');


$j3file = JPATH_BASE.DIRECTORY_SEPARATOR."modules".DIRECTORY_SEPARATOR."mod_menu".DIRECTORY_SEPARATOR."helper.php";
if(file_exists($j3file))
{
	JLoader::register('ModMenuHelper',JPATH_SITE."/modules/mod_menu/" . '/helper.php');
	$list       = ModMenuHelper::getList($params);
	$base       = ModMenuHelper::getBase($params);
	$active     = ModMenuHelper::getActive($params);
	$default    = ModMenuHelper::getDefault();

}
else
{
	//JLoader::register('MenuHelper', JPATH_SITE."/modules/mod_menu/src/Helper/MenuHelper.php", true);
	//include_once(JPATH_SITE."/modules/mod_menu/src/Helper/MenuHelper.php");

	$list       = MenuHelper::getList($params);
	
	$base       = MenuHelper::getBase($params);
	$active     = MenuHelper::getActive($params);
	$default    = MenuHelper::getDefault();
}

$active_id  = $active->id;
$default_id = $default->id;
$path       = $base->tree;
$showAll    = $params->get('showAllChildren', 1);
$class_sfx  = htmlspecialchars($params->get('class_sfx'), ENT_COMPAT, 'UTF-8');

if (count($list))
{
	if(file_exists($j3file))
	{
		require JModuleHelper::getLayoutPath('mod_jpmenu', $params->get('layout', 'default'));
	}
	else
	{
		require ModuleHelper::getLayoutPath('mod_jpmenu', $params->get('layout', 'default'));
	}
}
