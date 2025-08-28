<?php

/**
 * @package   CommerceLab 
 * @author    Cloud Chief - CommerceLab.solutions
 * @copyright Copyright (C) 2022 CommerceLab  - CommerceLab.solutions
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 */

namespace YpsApp\Source;

// use Joomla\CMS\Factory;
use Joomla\CMS\Document\Document;

// use YOOtheme\Config;
use function YOOtheme\trans;
// use Joomla\CMS\HTML\HTMLHelper;
use YOOtheme\Config;
use CommerceLabShop\Product\ProductFactory;

class SourceListener
{
    public static function initSource($source)
    {

        // types
        $source->objectType('YpsProduct', Type\YpsProduct::config());

        // query types
        $source->queryType(Type\YpsProductQueryType::config());
        $source->queryType(Type\YpsProductsQueryType::config());
        $source->queryType(Type\YpsProductsQueryType::config());
        $source->queryType(Type\YpsCustomProductQueryType::config());
        $source->queryType(Type\YpsCustomProductsQueryType::config());

    }
	
    public static function matchTemplate(Document $document, $view, $tpl)
    {


        $layout  = $view->getLayout();
        $context = $view->get('context');
	

        if (($context === 'com_content.category' || $context === 'com_content.featured') && $layout === 'blog') {
            $category = $view->get('category');
            $pagination = $view->get('pagination');
			
            return [
                'type' => $context,
                'query' => [
                    'catid' => $category->id,
                    'tag' => array_column($category->tags->itemTags, 'id'),
                    'pages' => $pagination->pagesCurrent === 1 ? 'first' : 'except_first',
                    'lang' => $document->language,
                ],
                'params' => [
                    'category' => $category,
                    'items' => array_merge($view->get('lead_items'), $view->get('intro_items')),
                    'pagination' => $pagination,
                ],
            ];

        }

        if ($context === 'com_content.article' && $layout === 'default' && !$tpl) {

            // get current item from view, like an Article object
            $item = $view->get('item');

            return [
                'type' => $context,
                'query' => ['cslProduct' => $item],
                'params' => ['item' => $item],
            ];
        }

        if ($context === 'com_content.article.clabshopcheckout' && $layout === 'default' && !$tpl) {

            // get current item from view, like an Article object
            $item = $view->get('item');

            // return type, query and parameters of the matching view
            $checkout = (ConfigFactory::getSystemRedirectUrls()->checkout->id == $item);
            return [
                'type' => $context,
                'params' => ['item' => $checkout],
            ];
        }
    }
}
