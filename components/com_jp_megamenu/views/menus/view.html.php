<?php

/**
 * @version    CVS: 1.0.0
 * @package    Com_Jp_megamenu
 * @author     Claes Norin <info@joomlapro.com>
 * @copyright  2021 JoomlaPro
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.view');

use \Joomla\CMS\Factory;
use \Joomla\CMS\Language\Text;

/**
 * View class for a list of Jp_megamenu.
 *
 * @since  1.6
 */
class Jp_megamenuViewMenus extends \Joomla\CMS\MVC\View\HtmlView
{
	
	public function display($tpl = null)
	{
		
		parent::display($tpl);
	}
}
