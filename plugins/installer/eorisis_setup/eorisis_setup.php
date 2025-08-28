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
defined('_JEXEC') or die;

// Autoloader
$namespace_path = JPATH_PLUGINS.'/installer/eorisis_setup/framework/lib';
require_once $namespace_path.'/eorisis.php';
$eorisis = new \eorisis_setup\framework\lib\eorisis($namespace_path);
$is_autoloader = method_exists('eorisis_setup\framework\lib\eorisis', 'register');
if ($is_autoloader)
{
	$eorisis->register();
}

defined('EORISIS_SETUP_AUTOLOADER') or define('EORISIS_SETUP_AUTOLOADER', $is_autoloader);

if (!class_exists('EorisisPlugin', false))
{
	if (version_compare(JVERSION, '3.8', '>='))
	{
		JLoader::registerAlias('EorisisPlugin', '\\Joomla\\CMS\\Plugin\\CMSPlugin');
	}
	else
	{
		JLoader::registerAlias('EorisisPlugin', 'JPlugin');
	}
}

class PlgInstallerEorisis_setup extends EorisisPlugin
{
	public function __construct(& $subject, $config)
	{
		parent::__construct($subject, $config);

		if (EORISIS_SETUP_AUTOLOADER and $this->params->get('notices', 1))
		{
			\eorisis_setup\framework\lib\core\model\notices::detect_legacy();
		}
	}

	// --------------------------------------------------

	public function onInstallerBeforePackageDownload(&$uri, &$headers)
	{
		if (!EORISIS_SETUP_AUTOLOADER)
		{
			return;
		}

		// Joomla >= 2.5.19
		$extension = \eorisis_setup\framework\lib\core\model\extension::get_info($uri);
		if ($extension)
		{
			defined('EORISIS_IS_SETUP_INSTALLER') or define('EORISIS_IS_SETUP_INSTALLER', 1);
			$headers = \eorisis_setup\framework\lib\core\model\headers::get($extension, (array)$headers);
		}
	}
}
