<?php
/**
 * @version      1.0
 * @package 	JP Menu for Yootheme
 * @author 		JoomlaPro.com / Claes Norin
 * @copyright   Copyright (C) 2020. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 

** <author>Claes Norin</author>
** <email>support@joomlapro.com</email>
** <date>2021</date>
*/


defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.filesystem.folder' );
class pkg_jpmenu_packageInstallerScript
{

	function install($parent) 
	{
		$db = JFactory::getDBO();
	  	$query = 'UPDATE #__extensions SET enabled = 1, ordering = 0 WHERE element="jp_mega_menu"';
	  	$db->setQuery($query);
	  	$db->execute();
		
		$db = JFactory::getDBO();
	  	$query = 'UPDATE #__extensions SET ordering = 1 WHERE element="yootheme"';
	  	$db->setQuery($query);
	  	$db->execute();
	}
}


?>