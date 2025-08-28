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
namespace eorisis_setup\framework\install\lib\core\update;
\defined('_JEXEC') or die;

class v3_0_4
{
	public function __construct() {}

	// --------------------------------------------------

	public function execute(string $version)
	{
		// Delete unused language files.
		foreach (['en-GB','el-GR'] as $lang)
		{
			$path = JPATH_ADMINISTRATOR.'/language/'.$lang.'/'.$lang.'.plg_installer_eorisis_setup_messages.ini';
			\eorisis_setup\framework\install\lib\core\model\filesystem::delete_file($path);
		}
	}
}
