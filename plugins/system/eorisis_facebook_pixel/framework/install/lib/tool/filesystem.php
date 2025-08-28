<?php
namespace eorisis_facebook_pixel\framework\install\lib\tool;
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

use file_get_contents, parse_ini_file, in_array, iterator_count, rtrim, substr;
use is_dir, is_file, unlink, rmdir, restore_error_handler, strlen, strpos;
use Throwable, RecursiveDirectoryIterator, RecursiveIteratorIterator;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class filesystem
{
	public function __construct() {}

	// ----------------------------------------------------------

	public function read_file(string $path) : string
	{
		if (!is_file($path))
		{
			return '';
		}

		return (string)file_get_contents($path);
	}

	// --------------------------------------------------

	public function delete_file(string $path)
	{
		if (!is_file($path))
		{
			return true;
		}

		return unlink($path);
	}

	// --------------------------------------------------

	public function delete_dir(string $path)
	{
		// Deletes a directory and all of its contents

		if (!is_dir($path))
		{
			return true;
		}

		$result = $this->delete_dir_contents($path, [], []);
		if (!$result)
		{
			return false;
		}

		return $this->remove_dir($path);
	}

	// --------------------------------------------------

	public function delete_dir_contents(
		string $path,
		array $excluded = [],
		array $excluded_default = ['.htaccess','.htpasswd','.ftpquota'])
	{
		if (!is_dir($path))
		{
			return false;
		}

		foreach ($excluded_default as $item)
		{
			$excluded[] = $item;
		}

		$baselevel = $this->baselevel_dir_contents($path);
		$contents_object = new RecursiveIteratorIterator($baselevel, RecursiveIteratorIterator::CHILD_FIRST);

		foreach ($contents_object as $item)
		{
			if ($excluded)
			{
				if (in_array($item->getFilename(), $excluded))
				{
					continue;
				}

				$root_path = rtrim($path, '/').'/';
				$relative_path = substr((string)$item->getRealPath(), strlen((string)$root_path));

				foreach ($excluded as $string)
				{
					if (strpos((string)$relative_path, $string) === 0)
					{
						continue 2;
					}
				}
			}

			if ($item->isFile())
			{
				unlink($item->getRealPath());

				continue;
			}

			if (!iterator_count($contents_object->getChildren()))
			{
				$this->remove_dir($item->getRealPath());
			}
		}

		return true;
	}

	// --------------------------------------------------

	public function remove_dir(string $path)
	{
		eorisis::model('exceptions')->set_handler();
		$result = false;

		try
		{
			$result = rmdir($path);
		}
		catch(Throwable $exception)
		{
			eorisis::model('exceptions')->log_exception($exception);
		}

		restore_error_handler();

		return $result;
	}

	// --------------------------------------------------

	public function baselevel_dir_contents(string $path)
	{
		return new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS);
	}

	// --------------------------------------------------

	public function ini_to_array(string $path) : array
	{
		if (!is_file($path))
		{
			return [];
		}

		return (array)parse_ini_file($path);
	}
}
