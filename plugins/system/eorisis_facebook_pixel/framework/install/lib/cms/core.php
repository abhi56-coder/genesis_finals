<?php
namespace eorisis_facebook_pixel\framework\install\lib\cms;
use defined;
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

use version_compare, class_exists;
use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use EorisisFactory, JLoader;

class core
{
	public function __construct()
	{
		if (!class_exists('EorisisFactory', false))
		{
			if (version_compare(JVERSION, '3.8', '>='))
			{
				JLoader::registerAlias('EorisisFactory', '\\Joomla\\CMS\\Factory'); // JFactory
			}
			else
			{
				JLoader::registerAlias('EorisisFactory', 'JFactory');
			}
		}
	}

	// --------------------------------------------------

	public function app()
	{
		return EorisisFactory::getApplication();
	}

	// --------------------------------------------------

	public function cache(string $group = '', string $handler = 'callback', $storage = null)
	{
		// @param   string  $group    The cache group name
		// @param   string  $handler  The handler to use
		// @param   string  $storage  The storage method

		if (version_compare(JVERSION, '4.3', '>='))
		{
			$options = ['defaultgroup' => $group];

			if ($storage)
			{
				$options['storage'] = $storage;
			}

			$class = CacheControllerFactoryInterface::class;
			return EorisisFactory::getContainer()->get($class)->createCacheController($handler, $options);
		}

		return EorisisFactory::getCache($group, $handler, $storage);
	}

	// --------------------------------------------------

	public function register_class(string $class, string $path, bool $force = true)
	{
		JLoader::register($class, $path, $force);
	}
}
