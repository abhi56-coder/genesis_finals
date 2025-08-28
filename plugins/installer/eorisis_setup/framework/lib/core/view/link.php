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
namespace eorisis_setup\framework\lib\core\view;
\defined('_JEXEC') or die;

class link
{
	public function __construct() {}

	// --------------------------------------------------

	public static function a(string $uri, array $args = []) : string
	{
		$args = \array_replace([
			'title' => '',
			'content' => '',
			'target' => '',
			'class' => ''
		], $args);

		$html  = '<a href="'.$uri.'"';
		$html .=	$args['title'] ? ' title="'.$args['title'].'"' : '';
		$html .=	$args['target'] ? ' target="'.$args['target'].'"' : '';
		$html .=	$args['class'] ? ' class="'.$args['class'].'"' : '';
		$html .=	'>';
		$html .=	$args['content'] ? $args['content'] : $uri;
		$html .= '</a>';
		return $html;
	}

	// --------------------------------------------------

	public static function img(string $uri, array $args = []) : string
	{
		$args = \array_replace([
			'alt' => 'image',
			'width' => '',
			'height' => '',
			'title' => '',
			'class' => '',
			'style' => '',
			'version' => false
		], $args);

		if ($args['version'])
		{
			$uri .= '?'.\eorisis_setup\framework\lib\core\cms\document::media_version();
		}

		$arr = array_filter([
			$args['width'] ? 'width="'.$args['width'].'"' : '',
			$args['height'] ? 'height="'.$args['height'].'"' : '',
			$args['title'] ? 'title="'.$args['title'].'"' : '',
			$args['class'] ? 'class="'.$args['class'].'"' : '',
			$args['style'] ? 'style="'.$args['style'].'"' : ''
		]);
		return '<img src="'.$uri.'" alt="'.$args['alt'].'" '.implode(' ', $arr).'>';
	}
}
