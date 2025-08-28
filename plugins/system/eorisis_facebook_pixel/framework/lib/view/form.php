<?php
namespace eorisis_facebook_pixel\framework\lib\view;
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

use version_compare, array_replace, array_filter, array_merge, implode, is_int;
use eorisis_facebook_pixel\framework\lib\eorisis;

class form
{
	public function __construct() {}

	// --------------------------------------------------

	public function text(string $name, array $args = []) : string
	{
		$args = array_replace([
			'id' => '',
			'value' => '',
			'title' => '',
			'class' => '',
			'placeholder' => '',
			'size' => '',
			'maxlength' => 260,
			'data' => [],
			'autocomplete' => 'off',
			'autocorrect' => 'off',
			'autocapitalize' => 'off',
			'autofocus' => false,
			'required' => false,
			'readonly' => false,
			'disabled' => false
		], $args);

		$arr = [
			'name="'.$name.'"',
			$args['id'] ? 'id="'.$args['id'].'"' : '',
			$args['value'] ? 'value="'.$args['value'].'"' : 'value',
			$args['title'] ? 'title="'.$args['title'].'"' : '',
			'class="'.$args['class'].'"',
			$args['placeholder'] ? 'placeholder="'.$args['placeholder'].'"' : '',
			$args['size'] ? 'size="'.$args['size'].'"' : '',
			'maxlength="'.$args['maxlength'].'"',
			'autocomplete="'.$args['autocomplete'].'"',
			'autocorrect="'.$args['autocorrect'].'"',
			'autocapitalize="'.$args['autocapitalize'].'"',
			'type="text"',
			$args['autofocus'] ? 'autofocus' : '',
			$args['required'] ? 'required' : '',
			$args['readonly'] ? 'readonly' : '',
			$args['disabled'] ? 'disabled' : ''
		];

		if ($args['data'])
		{
			$arr = array_merge($arr, $args['data']);
		}

		$arr = array_filter($arr);

		return '<input '.implode(' ', $arr).'>';
	}

	// --------------------------------------------------

	public function radio(string $name, array $args = []) : string
	{
		$args = array_replace([
			'id' => '',
			'value' => '',
			'title' => '',
			'class' => '',
			'autocomplete' => 'off',
			'checked' => false
		], $args);

		$arr = [
			'name="'.$name.'"',
			'id="'.$args['id'].'"',
			'value="'.$args['value'].'"',
			$args['title'] ? 'title="'.$args['title'].'"' : '',
			'class="'.$args['class'].'"',
			'type="radio"',
			$args['checked'] ? 'checked' : '',
			'autocomplete="'.$args['autocomplete'].'"'
		];
		$arr = array_filter($arr);

		return '<input '.implode(' ', $arr).'>';
	}

	// --------------------------------------------------

	public function number(string $name, $value = null, array $args = []) : string
	{
		$args = array_replace([
			'id' => '',
			'min' => 1,
			'max' => 65536,
			'step' => 1,
			'title' => '',
			'class' => 'number',
			'placeholder' => '',
			'maxlength' => 0,
			'autocomplete' => 'off',
			'autofocus' => false,
			'required' => false,
			'readonly' => false,
			'disabled' => false
		], $args);

		$arr = [
			'name="'.$name.'"',
			$args['id'] ? 'id="'.$args['id'].'"' : '',
			$value !== null ? 'value="'.$value.'"' : 'value',
			is_int($args['min']) ? 'min="'.$args['min'].'"' : '',
			is_int($args['max']) ? 'max="'.$args['max'].'"' : '',
			'step="'.$args['step'].'"',
			$args['title'] ? 'title="'.$args['title'].'"' : '',
			'class="'.$args['class'].'"',
			$args['placeholder'] ? 'placeholder="'.$args['placeholder'].'"' : '',
			$args['maxlength'] ? $this->number_maxlength($args['maxlength']) : '',
			'autocomplete="'.$args['autocomplete'].'"',
			'type="number"',
			$args['autofocus'] ? 'autofocus' : '',
			$args['required'] ? 'required' : '',
			$args['readonly'] ? 'readonly' : '',
			$args['disabled'] ? 'disabled' : ''
		];
		$arr = array_filter($arr);

		return '<input '.implode(' ', $arr).'>';
	}

	// --------------------------------------------------

	public function hidden(string $name, array $args = []) : string
	{
		$args = array_replace([
			'id' => '',
			'value' => ''
		], $args);

		$arr = [
			'name="'.$name.'"',
			$args['id'] ? 'id="'.$args['id'].'"' : '',
			$args['value'] ? 'value="'.$args['value'].'"' : '',
			'type="hidden"'
		];
		$arr = array_filter($arr);

		return '<input '.implode(' ', $arr).'>';
	}

	// --------------------------------------------------

	public function number_maxlength(int $value) : string
	{
		return 'maxlength="'.$value.'" oninput="this.value=this.value.slice(0,this.maxLength)"';
	}

	// --------------------------------------------------

	public function btn_size_class() : string
	{
		static $val = null;
		if ($val !== null)
		{
			return $val;
		}

		$val = '';

		if (version_compare(JVERSION, '4.0', '<'))
		{
			if (eorisis::app('user')->param('ui_btns_size', 'medium') == 'small')
			{
				$val = ' btn-group-yesno';
			}
		}

		return $val;
	}
}
