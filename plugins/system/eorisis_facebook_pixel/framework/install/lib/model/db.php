<?php
namespace eorisis_facebook_pixel\framework\install\lib\model;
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

use PDOException, Throwable;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class db
{
	public function __construct() {}

	// --------------------------------------------------

	public function get_first_result($dbo) // Do not restrict object for php < 7.2
	{
		$result['record'] = [];
		$result['error'] = '';

		try
		{
			$result['record'] = $dbo->loadResult();
		}
		catch(PDOException $exception)
		{
			eorisis::model('exceptions')->log_exception($exception);
			$result['error'] = $exception->getMessage();
		}
		catch(Throwable $exception)
		{
			eorisis::model('exceptions')->log_exception($exception);
			$result['error'] = $exception->getMessage();
		}

		return $result;
	}
}
