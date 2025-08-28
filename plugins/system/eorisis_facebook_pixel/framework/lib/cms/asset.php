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

use array_replace;
use eorisis_facebook_pixel\framework\lib\eorisis;

class asset
{
	public function __construct() {}

	// --------------------------------------------------

	public function manager()
	{
		return eorisis::cms('doc')->get()->getWebAssetManager();
	}

	// --------------------------------------------------

	public function add_uri(array $args)
	{
		$this->set_uri($args);
		$this->use($args['type'], $args['name']);
	}

	// --------------------------------------------------

	public function set_uri(array $args)
	{
		$args = array_replace([
			'type' => '',
			'name' => '',
			'uri' => '',
			'version' => '',
			'attributes' => [],
			'dependencies' => []
		], $args);

		$options = [
			'type' => $args['type'],
			'version' => $args['version'],
		];

		return $this->manager()->registerAsset(
								$args['type'],
								$args['name'],
								$args['uri'],
								$options,
								$args['attributes'],
								$args['dependencies']);
	}

	// --------------------------------------------------

	public function set_inline(string $type, string $content, array $args = [])
	{
		$args = array_replace([
			'version' => '',
			'attributes' => [],
			'dependencies' => []
		], $args);

		$options = [
			'type' => $type,
			'version' => $args['version']
		];

		return $this->manager()->addInline($type, $content, $options, $args['attributes'], $args['dependencies']);
	}

	// --------------------------------------------------

	public function use(string $type, string $name)
	{
		return $this->manager()->useAsset($type, $name);
	}

	// --------------------------------------------------

	public function disable(string $type, string $name)
	{
		return $this->manager()->disableAsset($type, $name);
	}
}
