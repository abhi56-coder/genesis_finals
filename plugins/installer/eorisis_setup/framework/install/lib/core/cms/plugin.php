<?php
/*
 * Software Name: Eorisis Setup
 * Software URI: https://eorisis.com/shop/software/joomla/setup
 * Author: Eorisis
 * Author URI: https://eorisis.com
 * Copyright: Copyright (C) 2011-2025 EORISIS. All Rights Reserved.
 * License: GNU General Public License version 2; See https://eorisis.com/gpl
 * Terms of Service: https://eorisis.com/tos
 */
namespace eorisis_setup\framework\install\lib\core\cms;
\defined('_JEXEC') or die;

use eorisis_setup\framework\install\lib\core\cms\application;
use eorisis_setup\framework\install\lib\core\model\database;

class plugin
{
	public function __construct() {}

	// -----------------------------------------------------

	public static function enable(string $element, string $group) : bool
	{
		$dbo = application::dbo();
		$query = $dbo->getQuery(true);
		$query->update($dbo->quoteName('#__extensions'));
		$query->set($dbo->quoteName('enabled').'=1');
		$query->where([
			$dbo->quoteName('type').'='.$dbo->quote('plugin'),
			$dbo->quoteName('folder').'='.$dbo->quote($group),
			$dbo->quoteName('element').'='.$dbo->quote($element)
		]);
		$dbo->setQuery($query);
		$result = database::execute($dbo);
		return !$result['error'];
	}
}
