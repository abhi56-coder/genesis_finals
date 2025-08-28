<?php
/**
 * @package         Articles Field
 * @version         4.5.0
 * 
 * @author          Peter van Westen <info@regularlabs.com>
 * @link            https://regularlabs.com
 * @copyright       Copyright © 2025 Regular Labs All Rights Reserved
 * @license         GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use RegularLabs\Plugin\Fields\Articles\Helper;

/*
 * @var array  $displayData
 * @var object $layout
 * @var object $field
 * @var string $layout_type
 */
extract($displayData);

$ids = (array) $field->value;

echo Helper::renderLayout($ids, $layout, $field, $layout_type);
