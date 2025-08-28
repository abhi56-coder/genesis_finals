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
namespace eorisis_setup\framework\lib\core\model;
\defined('_JEXEC') or die;

use PDOException, Throwable;
use eorisis_setup\framework\lib\core\model\exceptions;

class database
{
	public function __construct() {}

	// --------------------------------------------------

	public static function get_first_result($dbo) : array // Do not restrict object for php < 7.2
	{
		$result['record'] = [];
		$result['error'] = '';

		try
		{
			$result['record'] = $dbo->loadResult();
		}
		catch(PDOException $exception)
		{
			exceptions::log_exception($exception);
			$result['error'] = (string)$exception->getMessage();
		}
		catch(Throwable $exception)
		{
			exceptions::log_exception($exception);
			$result['error'] = (string)$exception->getMessage();
		}

		return $result;
	}

	// --------------------------------------------------

	public static function get_array($dbo) : array // Do not restrict object for php < 7.2
	{
		$result['record'] = [];
		$result['error'] = '';

		try
		{
			$result['record'] = $dbo->loadAssoc();
		}
		catch(PDOException $exception)
		{
			exceptions::log_exception($exception);
			$result['error'] = (string)$exception->getMessage();
		}
		catch(Throwable $exception)
		{
			exceptions::log_exception($exception);
			$result['error'] = (string)$exception->getMessage();
		}

		return $result;
	}

	// --------------------------------------------------

	public static function get_array_list($dbo) : array // Do not restrict object for php < 7.2
	{
		$result['records'] = [];
		$result['error'] = '';

		try
		{
			$result['records'] = $dbo->loadAssocList();
		}
		catch(PDOException $exception)
		{
			exceptions::log_exception($exception);
			$result['error'] = $exception->getMessage();
		}
		catch(Throwable $exception)
		{
			exceptions::log_exception($exception);
			$result['error'] = $exception->getMessage();
		}

		return $result;
	}
}
