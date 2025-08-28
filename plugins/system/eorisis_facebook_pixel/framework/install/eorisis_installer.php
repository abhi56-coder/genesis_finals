<?php
defined('_JEXEC') or die;
// --------------------------------------------------------------------------
// Software: Eorisis Facebook Pixel
// Software URI: https://eorisis.com/applications/facebook-pixel
// Type: Joomla Extension
// Author: Eorisis
// Author URI: https://eorisis.com
// Copyright: Copyright (C) 2011-2024 EORISIS. All Rights Reserved.
// License: GNU General Public License version 2; See https://eorisis.com/gpl
// Terms of Service: https://eorisis.com/tos
// --------------------------------------------------------------------------

$current_path = str_replace('\\', '/', dirname(__FILE__));
require_once $current_path.'/lib/eorisis.php';
new eorisis_facebook_pixel\framework\install\lib\eorisis();
use eorisis_facebook_pixel\framework\install\lib\eorisis;

if (version_compare(JVERSION, '3.8', '>='))
{
	JLoader::registerAlias('EorisisFactory', '\\Joomla\\CMS\\Factory'); // JFactory
}
else
{
	JLoader::registerAlias('EorisisFactory', 'JFactory');
}

if (version_compare(PHP_VERSION, '7.0.0', '>='))
{
	$setup = eorisis::model('setup');
	$setup::$extension = 'facebook_pixel';
	$setup::$current_path = $current_path;

	$language = eorisis::model('language');
	$language::$path = $current_path;
	$language->load('install');
}

class PlgSystemEorisis_facebook_pixelInstallerScript
{
	private static $min_php_version = '7.0.0';

	// --------------------------------------------------

	public function preflight($type, $parent)
	{
		// Preflight is executed prior to any Joomla install,
		// update or discover_install actions (or uninstall for plugins)
		// --------------------------------------------------

		$type = strtolower($type);

		if ($type == 'uninstall')
		{
			// Just do not continue in preflight
			// Only return;
			return;
		}

		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}

		$setup = eorisis::model('setup');

		if ($setup->is_discover_install($type) or !$setup->checks($type, $parent))
		{
			return false;
		}
	}

	// --------------------------------------------------

	public function install($parent)
	{
		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}

		eorisis::view('doc')->display_message();

		if (!eorisis::model('setup')::$continue)
		{
			return false;
		}
	}

	// --------------------------------------------------

	public function update($parent)
	{
		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}

		$setup = eorisis::model('setup');

		if ($setup::$update_multi)
		{
			eorisis::view('doc')::$html .= '<hr>';
		}

		eorisis::view('doc')->display_message();

		if (!$setup::$continue)
		{
			return false;
		}
	}

	// --------------------------------------------------

	// Not used currently
//	public function uninstall($parent)
//	{
//		// Uninstall cannot cause an abort of the Joomla uninstall action
//		// returning false does nothing
//	}

	// --------------------------------------------------

	public function postflight($type, $parent)
	{
		// postflight() Executes after Install or Update (and uninstall in Joomla > 4)
		// --------------------------------------------------

		$type = strtolower($type);

		if ($type == 'uninstall')
		{
			// Just do not continue in postflight
			// Only return;
			return;
		}

		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}
		
		$setup = eorisis::model('setup');

		if (!$setup::$continue)
		{
			return false;
		}

		// Not used currently
//		$updates = [];
//		eorisis::model('updates')->process($updates);

		$setup->setup_plugin_custom_install();
		$setup->remove_extensions();
	}

	// --------------------------------------------------

	private function min_php_version()
	{
		if (version_compare(PHP_VERSION, self::$min_php_version, '>='))
		{
			return true;
		}

		$txt  = 'Your server is running PHP version '.PHP_VERSION.'. ';
		$txt .= 'The minimum PHP version required is '.self::$min_php_version.'.<br>';
		$txt .= 'Request from your server host to upgrade your PHP version.';
		EorisisFactory::getApplication()->enqueueMessage($txt, 'warning');

		return false;
	}
}
