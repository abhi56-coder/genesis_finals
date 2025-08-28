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

use strpos, version_compare, array_replace, is_bool, ltrim;
use eorisis_facebook_pixel\framework\lib\eorisis;

class head
{
	public function __construct() {}

	// --------------------------------------------------

	public function add_switcher_media()
	{
		static $done = null;
		if ($done)
		{
			return;
		}

		$this->add_css_uri([
			'name' => 'switcher.min.css',
			'uri' => eorisis::cms('uri')->webroot_relative().'media/system/css/fields/switcher.min.css',
			'version' => true
		]);

		$done = true;
	}

	// --------------------------------------------------

	public function add_js_inline(string $content, array $args = [])
	{
		if (version_compare(JVERSION, '4.0', '>='))
		{
			eorisis::cms('asset')->set_inline('script', $content, $args);

			return;
		}

		eorisis::cms('doc')->get()->addScriptDeclaration($content);
	}

	// --------------------------------------------------

	public function add_css_inline(string $content, array $args = [])
	{
		if (version_compare(JVERSION, '4.0', '>='))
		{
			eorisis::cms('asset')->set_inline('style', $content, $args);

			return;
		}

		eorisis::cms('doc')->get()->addStyleDeclaration($content);
	}

	// --------------------------------------------------

	public function add_css_uri(array $args)
	{
		$args = array_replace([
			'name' => '',
			'uri' => '',
			'version' => '',
			'media' => 'all'
		], $args);

		if (version_compare(JVERSION, '4.0', '>='))
		{
			$options['type'] = 'style';
			$options['name'] = $args['name'];

			if (strpos((string)$args['uri'], '//') === 0)
			{
				$options['uri'] = $args['uri'];
			}
			else
			{
				$options['uri'] = ltrim($args['uri'], '/');
			}

			if ($args['version'])
			{
				$options['version'] = is_bool($args['version']) ? 'auto' : $args['version'];
			}

			if ($args['media'])
			{
				$options['attributes']['media'] = $args['media'];
			}

			eorisis::cms('asset')->add_uri($options);

			return;
		}

		if (version_compare(JVERSION, '3.7', '>='))
		{
			$options = [];

			if ($args['version'])
			{
				$options['version'] = is_bool($args['version']) ? 'auto' : $args['version'];
			}

			$attribs = $args['media'] ? ['media' => $args['media']] : [];
			eorisis::cms('doc')->get()->addStyleSheet($args['uri'], $options, $attribs);

			return;
		}

		$type = 'text/css';

		if ($args['version'] and version_compare(JVERSION, '3.2', '>='))
		{
			$version = is_bool($args['version']) ? eorisis::cms('doc')->media_version() : $args['version'];
			eorisis::cms('doc')->get()->addStyleSheetVersion($args['uri'], $version, $type, $args['media']);

			return;
		}

		eorisis::cms('doc')->get()->addStyleSheet($args['uri'], $type, $args['media']);
	}

	// --------------------------------------------------

	public function add_custom_element(string $data)
	{
		eorisis::cms('doc')->get()->addCustomTag($data);
	}
}
