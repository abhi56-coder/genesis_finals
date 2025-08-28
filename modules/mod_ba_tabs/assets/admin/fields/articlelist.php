<?php
/**
* @Copyright   Copyright (C) 2010 BestAddon . All rights reserved.
* @license     GNU General Public License version 2 or later
* @link        http://www.bestaddon.com
**/
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

use \Joomla\CMS\Form\Field\ListField;

jimport('joomla.html.html');
jimport('joomla.form.formfield');

class JFormFieldArticlelist extends ListField
{
    public $type = 'Articlelist';
    
    protected $layout = 'joomla.form.field.list-fancy-select';
    
    public function getInput()
    {
            $data = $this->getLayoutData();
            
            
    		if (!\is_array($this->value) && !empty($this->value))
    		{
    			if (\is_object($this->value))
    			{
    				$this->value = get_object_vars($this->value);
    			}
    
    			// String in format 2,5,4
    			if (\is_string($this->value))
    			{
    				$this->value = explode(',', $this->value);
    			}
    
    			// Integer is given
    			if (\is_int($this->value))
    			{
    				$this->value = array($this->value);
    			}
    
    			$data['value'] = $this->value;
    		}
    
    		$data['options']       = $this->getOptions();
    
    		return $this->getRenderer($this->layout)->render($data);
           
    }
    
    public function getOptions()
	{
		$options = array();
	
	    $app        = JFactory::getApplication();
             if ((int)JVERSION >= 4) {
                $articles = $app->bootComponent('com_content')->getMVCFactory()->createModel('Articles', 'Administrator', ['ignore_request' => true]);
            } else {
                JLoader::register('ContentHelperRoute', JPATH_SITE . '/components/com_content/helpers/route.php');
                JModelLegacy::addIncludePath(JPATH_ROOT.'/components/com_content/models', 'ContentModel');
                $articles = JModelLegacy::getInstance('Articles', 'ContentModel', ['ignore_request' => true]);
            }
                  $articles->setState('filter.published', 1);
              $results = $articles->getItems() ?: [];
		// Build the field options.
		if (!empty($results))
		{
			foreach ($results as $item)
			{
				$options[] = (object) [
									"value"     => $item->id,
									"text"      => $item->title
									];
			}
		}

		// Merge any additional options in the XML definition.
		$options = array_merge(parent::getOptions(), $options);

		return $options;
	}
    
}