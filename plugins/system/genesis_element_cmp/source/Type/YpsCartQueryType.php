<?php

/**
 * @package   CommerceLab 
 * @author    Cloud Chief - CommerceLab.solutions
 * @copyright Copyright (C) 2022 CommerceLab  - CommerceLab.solutions
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 */

namespace YpsApp\Source\Type;

use CommerceLabShop\Cart\Cart;
use CommerceLabShop\Cart\CartFactory;

class YpsCartQueryType
{
    public static function config()
    {
        return [

            'fields' => [

                'clsProductsCart' => [
                    'type' => [
                        'listOf' => 'YpsProduct',
                    ],
                    'args' => [

                    ],
                    'metadata' => [
                        'label' => 'CLS Cart',
                        'group' => 'CommerceLab Shop',
                        'view' => ['com_cls.checkout'],

                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolve',
                    ],
                ],
            ],

        ];
    }

    public static function resolve($root, array $args)
    {

        $cart = CartFactory::get();
        $cartItems = $cart->cartItems;

        return $cartItems;

    }
}
