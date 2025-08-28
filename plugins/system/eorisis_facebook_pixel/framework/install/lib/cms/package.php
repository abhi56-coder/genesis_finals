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
use EorisisInstaller, EorisisInstallerHelper, JLoader;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class package
{
	public function __construct()
	{
		if (version_compare(JVERSION, '3.8', '>='))
		{
			JLoader::registerAlias('EorisisInstaller', '\\Joomla\\CMS\\Installer\\Installer'); // JInstaller
			JLoader::registerAlias('EorisisInstallerHelper', '\\Joomla\\CMS\\Installer\\InstallerHelper'); // JInstallerHelper
		}
		else
		{
			JLoader::registerAlias('EorisisInstaller', 'JInstaller');
			JLoader::registerAlias('EorisisInstallerHelper', 'JInstallerHelper');
		}
	}

	// --------------------------------------------------

	public function install($path_to_dir)
	{
		return (bool)$this->installer()->install($path_to_dir);
	}

	// --------------------------------------------------

	public function unpack(string $path_to_package_file, bool $always_return_array = false)
	{
		if (version_compare(JVERSION, '3.8', '>='))
		{
			if (!class_exists('Joomla\CMS\Installer\InstallerHelper', false))
			{
				$this->register_installer_helper('InstallerHelper');
			}

			return EorisisInstallerHelper::unpack($path_to_package_file, $always_return_array);
		}

		if (!class_exists('JInstallerHelper', false))
		{
			$this->register_installer_helper('JInstallerHelper');
		}

		return EorisisInstallerHelper::unpack($path_to_package_file, $always_return_array);
	}

	// --------------------------------------------------

	private function installer()
	{
		return new EorisisInstaller;
	}

	// --------------------------------------------------

	private function register_installer_helper(string $class_name)
	{
		$path = JPATH_ADMINISTRATOR.'/components/com_installer/helpers/installer.php';
		eorisis::cms('core')->register_class($class_name, $path);
	}
}
