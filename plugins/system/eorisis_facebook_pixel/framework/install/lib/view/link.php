<?php
namespace eorisis_facebook_pixel\framework\install\lib\view;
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

use array_replace;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class link
{
	public function __construct() {}

	// --------------------------------------------------

	public function a(string $uri, array $args = []) : string
	{
		$args = array_replace([
			'title' => '',
			'content' => '',
			'target' => '',
			'class' => ''
		], $args);

		$html  = '<a ';
		$html .=	'href="'.$uri.'"';
		$html .=	$args['title'] ? ' title="'.$args['title'].'"' : '';
		$html .=	$args['target'] ? ' target="'.$args['target'].'"' : '';
		$html .=	$args['class'] ? ' class="'.$args['class'].'"' : '';
		$html .=	'>';
		$html .=	$args['content'] ? $args['content'] : $uri;
		$html .= '</a>';

		return $html;
	}

	// --------------------------------------------------

	public function external(string $uri, string $content = '') : string
	{
		if (!$content)
		{
			$content = $uri;
		}

		$arguments = [
			'title' => eorisis::model('text')->get('JBROWSERTARGET_NEW'),
			'content' => $content,
			'target' => '_blank'
		];

		return $this->a($uri, $arguments);
	}

	// --------------------------------------------------

	public function support() : string
	{
		return $this->mailto('support@eorisis.com');
	}

	// --------------------------------------------------

	private function mailto(string $email) : string
	{
		return '<a href="mailto:'.$email.'" target="_top">'.$email.'</a>';
	}

	// --------------------------------------------------

	public function img(string $uri, array $args = []) : string
	{
		$args = array_replace([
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
			$uri .= '?'.eorisis::cms('doc')->media_version();
		}

		$arr = [
			'src="'.$uri.'"',
			'alt="'.$args['alt'].'"',
			$args['width'] ? 'width="'.$args['width'].'"' : '',
			$args['height'] ? 'height="'.$args['height'].'"' : '',
			$args['title'] ? 'title="'.$args['title'].'"' : '',
			$args['class'] ? 'class="'.$args['class'].'"' : '',
			$args['style'] ? 'style="'.$args['style'].'"' : ''
		];
		$arr = array_filter($arr);
		return '<img '.implode(' ', $arr).'>';
	}
}
