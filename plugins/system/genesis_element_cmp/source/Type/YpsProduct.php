<?php

/**
 * @package   CommerceLab 
 * @author    Cloud Chief - CommerceLab.solutions
 * @copyright Copyright (C) 2022 CommerceLab  - CommerceLab.solutions
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 */

namespace YpsApp\Source\Type;

use function YOOtheme\trans;

// use CommerceLabShop\Currency\Currency;
// use CommerceLabShop\Currency\CurrencyFactory;
use CommerceLabShop\Product\ProductFactory;
use CommerceLabShop\Product\Product;

class YpsProduct
{
    public static function config()
    {
        $fieldsParams = [
            'stock' => [
                'type' => 'String',
                'label' => 'Stock',
                'group' => 'Basic',
                'property_name' => 'stock',
            ],
            'sku' => [
                'type' => 'String',
                'label' => 'Sku',
                'group' => 'Basic',
                'property_name' => 'sku'
            ],
            'item_link' => [
                'type' => 'String',
                'label' => 'Link',
                'group' => 'Basic',
                'property_name' => 'link'
            ],
            'title' => [
                'type' => 'String',
                'label' => 'Title',
                'group' => 'Basic',
                'property_name' => 'title'
            ],

            // Price
            'final_price_formatted' => [
                'type' => 'String',
                'label' => 'Final Price',
                'group' => 'Price',
                'property_name' => 'final_price_formatted',
            ],
            'price_after_discount_withtax' => [
                'type' => 'String',
                'label' => 'Price After Discount with Tax',
                'group' => 'Price',
                'property_name' => 'priceAfterDiscountWithTax_formatted',
            ],
            'price_after_discount' => [
                'type' => 'String',
                'label' => 'Price After Discount',
                'group' => 'Price',
                'property_name' => 'priceAfterDiscount_formatted',
            ],
            'discount_formatted' => [
                'type' => 'String',
                'label' => 'Discount',
                'group' => 'Price',
                'property_name' => 'discount_formatted',
            ],
            'baseprice_withtax' => [
                'type' => 'String',
                'label' => 'Price after Tax',
                'group' => 'Price',
                'property_name' => 'base_priceWithTax_formatted',
            ],
            'base_price' => [
                'type' => 'String',
                'label' => 'Base Price',
                'group' => 'Price',
                'property_name' => 'base_price_formatted'
            ],

            // Raw Price
            'raw_final_price' => [
                'type' => 'String',
                'label' => 'Final Price',
                'group' => 'Price Without Currency',
                'property_name' => 'final_price',
            ],
            'raw_price_after_discount_withtax' => [
                'type' => 'String',
                'label' => 'Price After Discount with Tax',
                'group' => 'Price Without Currency',
                'property_name' => 'priceAfterDiscountWithTaxFloat',
            ],
            'raw_price_after_discount' => [
                'type' => 'String',
                'label' => 'Price After Discount',
                'group' => 'Price Without Currency',
                'property_name' => 'priceAfterDiscountFloat',
            ],
            'raw_discount' => [
                'type' => 'String',
                'label' => 'Discount',
                'group' => 'Price Without Currency',
                'property_name' => 'discountFloat',
            ],
            'raw_baseprice_withtax' => [
                'type' => 'String',
                'label' => 'Price after Tax',
                'group' => 'Price Without Currency',
                'property_name' => 'base_priceWithTaxFloat',
            ],
            'raw_base_price' => [
                'type' => 'String',
                'label' => 'Base Price',
                'group' => 'Price Without Currency',
                'property_name' => 'basepriceFloat'
            ],

            // Category
            'category_link' => [
                'type' => 'String',
                'label' => 'Link',
                'group' => 'Category',
                'property_name' => 'category_link'
            ],
            'category_name' => [
                'type' => 'String',
                'label' => 'Name',
                'group' => 'Category',
                'property_name' => 'categoryName'
            ],

            // Content
            'image_fulltext' => [
                'type' => 'String',
                'label' => 'Full Image',
                'group' => 'Media',
                'property_name' => 'fullImagePath',
            ],
            'image_intro' => [
                'type' => 'String',
                'label' => 'Intro Image',
                'group' => 'Media',
                'property_name' => 'teaserImagePath',
            ],
            'long_desc' => [
                'type' => 'String',
                'label' => 'Long Description',
                'group' => 'Content',
                'property_name' => 'long_desc'
            ],
            'short_desc' => [
                'type' => 'String',
                'label' => 'Short Description',
                'group' => 'Content',
                'property_name' => 'short_desc'
            ],

            // Author
            'author' => [
                'type' => 'String',
                'label' => 'Alias',
                'group' => 'Author',
                'property_name' => 'created_by_alias'
            ],
            // 'author' => [
            //     'type' => 'String',
            //     'label' => 'Username',
            //     'group' => 'Author',
            //     'property_name' => 'created_by_username'
            // ],
            // 'author_email' => [
            //     'type' => 'String',
            //     'label' => 'Name',
            //     'group' => 'Author',
            //     'property_name' => 'created_by_email'
            // ],

            // System
            'author_id' => [
                'type' => 'String',
                'label' => 'Author Id',
                'group' => 'System',
                'property_name' => 'created_by'
            ],
            'category_id' => [
                'type' => 'String',
                'label' => 'Category Id',
                'group' => 'System',
                'property_name' => 'catid'
            ],
            'item_id' => [
                'type' => 'String',
                'label' => 'Product Id',
                'group' => 'System',
                'property_name' => 'id'
            ],
            'modified' => [
                'type' => 'String',
                'label' => 'Modified Date',
                'group' => 'System',
                'property_name' => 'modified'
            ],
            'created' => [
                'type' => 'String',
                'label' => 'Created Date',
                'group' => 'System',
                'property_name' => 'created'
            ],

        ];
        $fieldsArray = [];
        foreach ($fieldsParams as $field => $param) {
            $fieldsArray[$field] = [
                'type' => $param['type'],
                'metadata' => [
                    'label' => trans($param['label']),
                    'group' => $param['group'],
                ],
                'extensions' => [
                    'call' => [
                        'func' => __CLASS__ . '::cslResolver',
                        'args' => [
                            'property_name' => $param['property_name'],
                        ],
                    ],
                ],
            ];
        }
        return [
            'fields' => array_reverse($fieldsArray),
            'metadata' => [
                'type' => true,
                'label' => trans('CLS Content')
            ],

        ];
    }
    
    public static function cslResolver($item, $args, $context, $info) {
        $property_name = $args['property_name'];

        $product = ProductFactory::get($item->id);
        if ($product) {
            return $product->$property_name;
        }
    }

}