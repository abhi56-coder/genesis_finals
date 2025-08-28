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

use class_exists;
use DateTime, DateTimeZone, IntlDateFormatter;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class time
{
	public function __construct() {}

	// --------------------------------------------------

	public function date($time, DateTimeZone $datetimezone)
	{
		// $time can be 'now', 'today', etc, or a date
		return new DateTime($time, $datetimezone);
	}

	// --------------------------------------------------

	public function date_by_timezone($time = 'now', string $timezone = '')
	{
		// $time can be 'now', 'today', etc, or a date
		// $timezone can be UTC or a timezone like Europe/Athens

		$datetimezone = eorisis::tool('timezone')->get($timezone);
		return $this->date($time, $datetimezone);
	}

	// --------------------------------------------------

	public function to_local_date(
		$time = 'now',
		string $local_format = 'd MMMM y',
		string $format = 'F j, Y',
		string $timezone = '') : string
	{
		// $time can be 'now' or a date

		// Some systems are not well prepared by the host
		if (class_exists('IntlDateFormatter', false))
		{
			$locale_code = eorisis::cms('language')->current_sef();
			if ($locale_code)
			{
				if ($locale_code != 'en')
				{
					$date = $this->date_by_timezone($time, $timezone);

					return $this->translate_date($date, $locale_code, $local_format);
				}
			}
		}

		return $this->date_by_timezone($time, $timezone)->format($format);
	}

	// --------------------------------------------------

	public function translate_date($date, string $locale_code, string $format = 'd MMMM y')
	{
		// $locale_code: Example: en,el
		return IntlDateFormatter::formatObject($date, $format, $locale_code);
	}
}
