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

if (!class_exists('eorisis_facebook_pixel\framework\lib\eorisis', false))
{
	$lib = strstr(str_replace('\\', '/', dirname(__FILE__)), 'fields', true).'lib/';
	require_once $lib.'eorisis.php';
	new eorisis_facebook_pixel\framework\lib\eorisis();
}

use eorisis_facebook_pixel\framework\lib\eorisis;
jimport('joomla.form.formfield');

if (!class_exists('EorisisFormField', false))
{
	if (version_compare(JVERSION, '3.8', '>='))
	{
		JLoader::registerAlias('EorisisFormField', '\\Joomla\\CMS\\Form\\FormField'); // JFormField
	}
	else
	{
		JLoader::registerAlias('EorisisFormField', 'JFormField');
	}
}

class JFormFieldNum extends EorisisFormField
{
	protected $type = 'num';
	protected $form;

	// --------------------------------------------------

	protected function getLabel()
	{
		if (!eorisis::model('params')->field_value('label', $this->element))
		{
			return '';
		}

		return parent::getLabel().eorisis::view('help')->icon($this->element);
	}

	// --------------------------------------------------

	protected function getInput()
	{
		eorisis::model('form')->set();
		$id = (string)$this->element['name'];
		$value = eorisis::app('user')->param($id);
		$number_type = eorisis::model('params')->field_value('number', $this->element);

		switch ($number_type)
		{
			case 'natural':
				$math = eorisis::tool('math');
				$default = $math->natural_number($this->default);
				$value = $math->natural_number($value, $default);
				break;

			case 'whole':
				$math = eorisis::tool('math');
				$default = $math->whole_number($this->default);
				$value = $math->whole_number($value, $default);
				break;

			default:
				$default = (int)$this->default;
				$value = (int)$value;
		}

		$args = [];
		$args = $this->limit('min', $number_type, $args);
		$args = $this->limit('max', $number_type, $args);

		if ($this->class)
		{
			$args['class'] = $this->class;
		}

		if ($this->readonly)
		{
			$args['readonly'] = true;
		}

		return eorisis::cms('form')->number($id, $value, $args);
	}

	// --------------------------------------------------

	private function limit(
			string $attr,
			$number_type,
			array $args)
	{
		$val = (int)eorisis::model('params')->field_value($attr, $this->element);

		if ($val)
		{
			switch ($number_type)
			{
				case 'natural':
					$args[$attr] = eorisis::tool('math')->natural_number($val);
					break;

				case 'whole':
					$args[$attr] = eorisis::tool('math')->whole_number($val);
					break;

				default:
					$args[$attr] = $val;
			}
		}
		else
		{
			if (in_array($number_type, ['natural','whole']) && $attr == 'min')
			{
				switch ($number_type)
				{
					case 'natural':
						$args[$attr] = 1;
						break;

					case 'whole':
						$args[$attr] = 0;
						break;
				}
			}
		}

		return $args;
	}
}
