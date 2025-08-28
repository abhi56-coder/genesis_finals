<?php
namespace eorisis_facebook_pixel\framework\lib\cms;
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

use version_compare, array_replace, array_key_exists, ksort;
use eorisis_facebook_pixel\framework\lib\eorisis;

class form
{
	public function __construct()
	{
		if (version_compare(JVERSION, '4.0', '>='))
		{
			eorisis::model('form')->set_backend_cols();
		}
	}

	// --------------------------------------------------

	public function text(string $id, $value, array $args = [])
	{
		$args = array_replace([
			'field_name' => 'params',
			'title' => '',
			'class' => 'eocol-medium',
			'placeholder' => '',
			'disabled' => false
		], $args);

		if (version_compare(JVERSION, '4.0', '>='))
		{
			$args['class'] .= ' form-control';
		}
		else
		{
			$args['class'] .= ' no-animation';
		}

		$name = 'jform['.$args['field_name'].']['.$id.']';
		$arguments = [
			'id' => 'jform_'.$args['field_name'].'_'.$id,
			'value' => $value,
			'title' => $args['title'],
			'class' => $args['class'],
			'placeholder' => $args['placeholder'],
			'disabled' => $args['disabled']
		];

		return eorisis::view('form')->text($name, $arguments);
	}

	// --------------------------------------------------

	public function number(string $id, $value, array $args = [])
	{
		$args = array_replace([
			'field_name' => 'params',
			'min' => '',
			'max' => '',
			'class' => 'eocol-tiny',
			'step' => 1,
			'title' => '',
			'readonly' => false,
			'disabled' => false
		], $args);

		if (version_compare(JVERSION, '4.0', '>='))
		{
			$args['class'] .= ' form-control';
		}
		else
		{
			$args['class'] .= ' no-animation';
		}

		$name = 'jform['.$args['field_name'].']['.$id.']';
		$arguments = [
			'id' => 'jform_'.$args['field_name'].'_'.$id,
			'min' => $args['min'],
			'max' => $args['max'],
			'step' => $args['step'],
			'title' => $args['title'],
			'class' => $args['class'],
			'readonly' => $args['readonly'],
			'disabled' => $args['disabled']
		];

		return eorisis::view('form')->number($name, $value, $arguments);
	}

	// --------------------------------------------------

	public function switcher(string $id, array $options, $default, array $args = [])
	{
		$args = array_replace([
			'field_name' => 'params',
			'txt_constant' => true,
			'disabled' => false,
			'title' => '',
			'is_binary' => false
		], $args);

		$selected = eorisis::model('form')->param($id, $default);

		if ($args['is_binary'])
		{
			$selected = (int)$selected;
			$default = (int)$default;
		}

		$selected = array_key_exists($selected, $options) ? $selected : $default;

		$text = eorisis::cms('text');
		$form = eorisis::view('form');
		$count = 0;

		if (version_compare(JVERSION, '4.0', '>='))
		{
			eorisis::cms('head')->add_switcher_media();

			// J4 bug needs the ON value to be last
			if (isset($options[0]) and
				isset($options[1]))
			{
				// ksort — Sort an array by key
				// from MIN value to MAX value
				ksort($options);
			}

			$html  = '<fieldset>';
			$html .=	'<div class="switcher">';

			foreach ($options as $value => $language_key)
			{
				$checked = $selected === $value;
				$name = 'jform['.$args['field_name'].']['.$id.']';
				$arguments = [
					'id' => 'jform_'.$args['field_name'].'_'.$id.$count,
					'value' => $value,
					'title' => $args['title'],
					'checked' => $checked,
					'class' => $checked ? 'active' : '',
					'disabled' => $args['disabled']
				];

				$html .= $form->radio($name, $arguments);
				$html .= '<label for="jform_'.$args['field_name'].'_'.$id.$count.'">';
				$html .=	$text->get($count ? 'JON' : 'JOFF');
				$html .= '</label>';

				$count++;
			}

			$html .=		'<span class="toggle-outside">';
			$html .=			'<span class="toggle-inside"></span>';
			$html .=		'</span>';
			$html .=	'</div>';
			$html .= '</fieldset>';
		}
		else
		{
			$jversion_3_8_or_older = version_compare(JVERSION, '3.8', '<');
			
			$html  = '<fieldset ';
			$html .=	'id="jform_'.$args['field_name'].'_'.$id.'" ';
			$html .=	'class="btn-group'.$form->btn_size_class().' no-animation radio">';

			foreach ($options as $value => $language_key)
			{
				$name = 'jform['.$args['field_name'].']['.$id.']';
				$arguments = [
					'id' => 'jform_'.$args['field_name'].'_'.$id.$count,
					'value' => $value,
					'checked' => $selected === $value,
					'disabled' => $args['disabled']
				];

				$html .= $form->radio($name, $arguments);
				$html .= '<label ';
				$html .=	'for="jform_'.$args['field_name'].'_'.$id.$count.'" ';
				$html .=	$args['title'] ? ' title="'.$args['title'].'"' : '';
				if ($jversion_3_8_or_older and $arguments['checked'])
				{
					$html .= ' class="btn active btn-'.($value ? 'success' : 'danger').'"';
				}
				$html .=	$args['disabled'] ? ' disabled' : '';
				$html .=	'>';
				$html .=	$args['txt_constant'] ? $text->get($language_key) : $language_key;
				$html .= '</label>';

				$count++;
			}

			$html .= '</fieldset>';
		}

		return $html;
	}
}
