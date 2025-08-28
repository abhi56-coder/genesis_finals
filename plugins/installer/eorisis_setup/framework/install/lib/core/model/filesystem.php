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
namespace eorisis_setup\framework\install\lib\core\model;
\defined('_JEXEC') or die;

use Throwable, RecursiveDirectoryIterator, RecursiveIteratorIterator;
use eorisis_setup\framework\install\lib\core\model\exceptions;

class filesystem
{
	public function __construct() {}

	// --------------------------------------------------

	public static function delete_file(string $path)
	{
		if (!\is_file($path))
		{
			return true;
		}

		return \unlink($path);
	}

	// --------------------------------------------------

	public static function delete_dir(string $path)
	{
		// Deletes a directory and all of its contents

		if (!$path or !\is_dir($path))
		{
			return true;
		}

		$result = self::delete_dir_contents($path, [], []);
		if (!$result)
		{
			return false;
		}

		return self::remove_dir($path);
	}

	// --------------------------------------------------

	public static function delete_dir_contents(string $path, array $excluded = [], array $excluded_default = ['.htaccess','.htpasswd','.ftpquota']) : bool
	{
		if (!\is_dir($path))
		{
			return false;
		}

		foreach ($excluded_default as $item)
		{
			$excluded[] = $item;
		}

		$baselevel = self::baselevel_dir_contents($path);
		$contents_object = new RecursiveIteratorIterator($baselevel, RecursiveIteratorIterator::CHILD_FIRST);

		foreach ($contents_object as $item)
		{
			$realpath = (string)$item->getRealPath();

			if ($excluded)
			{
				if (\in_array($item->getFilename(), $excluded))
				{
					continue;
				}

				$root_path = \rtrim($path, '/').'/';
				$relative_path = \substr($realpath, \strlen((string)$root_path));

				foreach ($excluded as $string)
				{
					if (\strpos((string)$relative_path, $string) === 0)
					{
						continue 2;
					}
				}
			}

			// Using is_file()
			// $item->isFile() may fail in some cases
			if (\is_file($realpath))
			{
				\unlink($realpath);
				continue;
			}

			if (!\iterator_count($contents_object->getChildren()))
			{
				self::remove_dir($realpath);
			}
		}

		return true;
	}

	// --------------------------------------------------

	public static function remove_dir(string $path) : bool
	{
		exceptions::set_handler();
		$result = false;

		try
		{
			$result = \rmdir($path);
		}
		catch(Throwable $exception)
		{
			exceptions::log_exception($exception);
		}

		\restore_error_handler();

		return $result;
	}

	// --------------------------------------------------

	public static function baselevel_dir_contents(string $path)
	{
		return new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS);
	}

	// --------------------------------------------------

	public static function ini_to_array(string $path) : array
	{
		if (!\is_file($path))
		{
			return [];
		}

		return (array)\parse_ini_file($path);
	}
}
