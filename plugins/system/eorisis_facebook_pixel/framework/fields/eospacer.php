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

class JFormFieldEospacer extends EorisisFormField
{
	protected $type = 'eospacer';
	protected $form;

	// --------------------------------------------------

	protected function getTitle()
	{
		return $this->getLabel();
	}

	// --------------------------------------------------

	protected function getLabel()
	{
		$params = eorisis::model('params');
		$class = !empty($this->class) ? ' class="'.$this->class.'"' : '';

		$html  = '<span class="spacer no-animation">';
		$html .=	'<span class="before"></span>';
		$html .=	'<span'.$class.'>';

		if ($params->field_value('hr', $this->element) == 'true')
		{
			$html .= '<hr'.$class.'>';
		}
		else
		{
			$text = $params->field_value('label', $this->element);

			if (!$text)
			{
				$text = $params->field_value('name', $this->element);
			}

			if ($this->translateLabel)
			{
				$text = eorisis::cms('text')->get($text);
			}

			if (!empty($this->description) and version_compare(JVERSION, '4.0', '<'))
			{
				$class = 'hasPopover';
			}
			else
			{
				$class = '';
			}

			$required = $this->required == true ? ' required' : '';

			$html .= '<label ';
			$html .=	'id="'.$this->id.'-lbl" ';
			$html .=	'class="'.$class.$required.'"';

			if (!empty($this->description))
			{
				// If a description is specified, use it to build a tooltip

				if ($this->translateDescription)
				{
					$description = eorisis::cms('text')->get($this->description);
				}
				else
				{
					$description = $this->description;
				}

				$convert = eorisis::tool('convert');
				$html .= ' title="'.$convert->htmlspecialchars(trim($text, ':')).'"';
				$html .= ' data-content="'.$convert->htmlspecialchars($description).'"';

				if (eorisis::cms('language')->is_rtl())
				{
					$html .= ' data-placement="left"';
				}
			}

			$html .=	'>';
			$html .=	$text;
			$html .= '</label>';
		}

		$html .=	'</span>';
		$html .=	'<span class="after"></span>';
		$html .= '</span>';

		return $html;
	}

	// --------------------------------------------------

	protected function getInput()
	{
		return '';
	}

	// --------------------------------------------------

	public function renderField($options = [])
	{
		if (empty($options['class']))
		{
			$options['class'] = 'field-spacer';
		}
		else
		{
			$options['class'] = $options['class'].' field-spacer';
		}

		return parent::renderField($options);
	}
}
