<?php
/**
 * @package   genesis_element 
 * @author   genesis_element
 * @copyright Copyright (C) 2022 genesis_element
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 */

// no direct access
defined('_JEXEC') or die('Restricted access');


use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Version;
use Joomla\CMS\HTML\HTMLHelper;

use YOOtheme\Application;
use YOOtheme\Path;
$autoload = __DIR__ . '/vendor/autoload.php';



if (file_exists($autoload)) {
    require_once $autoload;
}
use MatthiasMullie\Minify;


class plgSystemgenesis_element extends CMSPlugin
{

	public function onAfterInitialise()
	{

		

		//import VUE on the frontend
		$app = Factory::getApplication();
		$doc = Factory::getDocument();
		 // Check if YOOtheme Pro is loaded
        if (!class_exists(Application::class, false)) {
            return;
        }
		if ($app->isClient('site'))
		{
		       $minifier = new MatthiasMullie\Minify\CSS(JPATH_ROOT.'/plugins/system/genesis_element/css/basepage.css');
            $minifier->minify(JPATH_ROOT.'/plugins/system/genesis_element/css/basepage.min.css'); 
			$doc->addStyleSheet(Uri::root().'plugins/system/genesis_element/css/basepage.css');
			
		

		}
		

		
		

		  
		
        // Load a single module from the same directory
        $app = Application::getInstance();
        $app->load(__DIR__ . '/bootstrap.php');
	}
	public function onAfterRoute(){
    	    $app = Factory::getApplication();
    		$doc = Factory::getDocument();
	    	$articleIds = [151,152,153,154,155,156,157];
            $articleId = (int) $app->input->get('id');
            
            
          
            $option = $app->input->get('option');
            
			if ($option === 'com_content' && in_array($articleId, $articleIds))
		    {
		       
			    $doc->addStyleSheet(Uri::root().'plugins/system/genesis_element/css/clientlib-basepage.css');
		    }
	}
	public function onAfterRender()
  {
      $app = JFactory::getApplication();

      // only insert the script in the frontend
      if ($app->isClient('site')) {

          // retrieve all the response as an html string
          $html = $app->getBody();

          // replace the closing body tag with your scripts appending to the closing body tag
             $minifierJs = new Minify\JS(JPATH_ROOT.'/plugins/system/genesis_element/js/clientlib-basepage.js');
            $minifierJs->minify(JPATH_ROOT.'/plugins/system/genesis_element/js/clientlib-basepage.min.js');
            $tags = '<script src="'.Uri::root().'plugins/system/genesis_element/js/basepage.js"></script>';
            $tags .= '<script src="'.Uri::root().'plugins/system/genesis_element/js/clientlib-basepage.min.js"></script>';
      

           $html = preg_replace('/<body[^>]+>\K/i', $tags, $html);

        // Use the replaced HTML body.
        $app->setBody($html);
        }
    }
	
}
