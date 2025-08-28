<?php

/**
 * @package   CommerceLab 
 * @author    Cloud Chief - CommerceLab.solutions
 * @copyright Copyright (C) 2022 CommerceLab  - CommerceLab.solutions
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 */

namespace YpsApp\Source\Type;

// use CommerceLabShop\Currency\Currency;
// use CommerceLabShop\Currency\CurrencyFactory;
use CommerceLabShop\Product\ProductFactory;
use CommerceLabShop\Product\Product;

class YpsCheckout
{
    public static function config()
    {
        return [

            'fields' => [

                'checkout_products_list' => [

                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Products List',
                        'group' => 'Basic',
                    ],
                    'extensions' => [
                        'call' => [
                            'func' => __CLASS__ . '::cslResolver',
                            'args' => [
                                'property_name' => 'title',
                            ],
                        ],
                    ],
                ],


            ],

            'metadata' => [
                'type' => true,
                // 'label' => 'CommerceLab Shop Product'
            ],

        ];
    }
    
    public static function cslResolver($item, $args, $context, $info) {
        // $property_name = $args['property_name'];
        // return ProductFactory::get($item->id)->$property_name;
        // return ProductFactory::get($item->id)->$property_name ?? null;
    }

}