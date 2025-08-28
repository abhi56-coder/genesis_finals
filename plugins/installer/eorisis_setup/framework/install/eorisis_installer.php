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

use eorisis_setup\framework\install\lib\core\model\setup;
use eorisis_setup\framework\install\lib\core\model\document as document_model;
use eorisis_setup\framework\install\lib\core\model\language as language_model;
use eorisis_setup\framework\install\lib\core\model\updates as updates_model;

if (!class_exists('EorisisFactory', false))
{
	if (version_compare(JVERSION, '3.8', '>='))
	{
		JLoader::registerAlias('EorisisFactory', '\\Joomla\\CMS\\Factory');
	}
	else
	{
		JLoader::registerAlias('EorisisFactory', 'JFactory');
	}
}

if (PHP_VERSION_ID >= 70000)
{
	// Register autoloader here otherwise php 5.6 will crash
	$current_path = str_replace('\\', '/', __DIR__); // required
	$namespace_path = $current_path.'/lib';
	require_once $namespace_path.'/eorisis.php';
	$eorisis = new \eorisis_setup\framework\install\lib\eorisis($namespace_path);
	$eorisis->register();

	setup::$extension = 'setup';
	setup::$current_path = $current_path;

	language_model::$path = $current_path;
	language_model::load('install');
}

class PlgInstallerEorisis_setupInstallerScript
{
	private static $min_php_version = '7.0.0';

	// --------------------------------------------------

	public function preflight($type, $parent) // void|bool
	{
		// Preflight is executed prior to any Joomla install,
		// update or discover_install actions (or uninstall for plugins)
		// --------------------------------------------------

		$type = strtolower($type);
		if ($type == 'uninstall')
		{
			// Do not continue in preflight
			return;
		}

		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}

		$setup_model = new setup;

		if ($setup_model->is_discover_install($type) or !$setup_model->checks($type, $parent))
		{
			return false;
		}
	}

	// --------------------------------------------------

	public function install($parent) // void|bool
	{
		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}

		document_model::display_message();

		if (!setup::$continue)
		{
			return false;
		}
	}

	// --------------------------------------------------

	public function update($parent) // void|bool
	{
		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}

		if (document_model::$html)
		{
			if (setup::$update_multi)
			{
				document_model::$html .= '<hr>';
			}

			document_model::display_message();
		}

		if (!setup::$continue)
		{
			return false;
		}
	}

	// --------------------------------------------------

//	public function uninstall($parent) // void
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
			// Do not continue in postflight
			return;
		}

		// Minimum PHP Version Check
		if (!$this->min_php_version())
		{
			return false;
		}

		if (!setup::$continue)
		{
			return false;
		}

		\eorisis_setup\framework\install\lib\core\cms\plugin::enable('eorisis_setup','installer');

		$updates = [
			'2.2.5',
			'3.0.4'
		];
		updates_model::process($updates);
		updates_model::remove_discontinued_sites(setup::$extension);
	}

	// --------------------------------------------------

	private function min_php_version() : bool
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
