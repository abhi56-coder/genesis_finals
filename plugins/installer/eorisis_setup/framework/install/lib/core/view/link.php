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
namespace eorisis_setup\framework\install\lib\core\view;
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

	public static function external(string $uri, string $content = '') : string
	{
		if (!$content)
		{
			$content = $uri;
		}

		return self::a($uri, [
			'title' => \eorisis_setup\framework\install\lib\core\model\language::text('JBROWSERTARGET_NEW'),
			'content' => $content,
			'target' => '_blank'
		]);
	}

	// --------------------------------------------------

	public static function support() : string
	{
		return self::mailto('support@eorisis.com');
	}

	// --------------------------------------------------

	private static function mailto(string $email) : string
	{
		return '<a href="mailto:'.$email.'" target="_top">'.$email.'</a>';
	}
}
