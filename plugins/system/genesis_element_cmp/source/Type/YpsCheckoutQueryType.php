<?php

namespace YpsApp\Source\Type;

class YpsCheckoutQueryType
{
    public static function config()
    {
        return [

            'fields' => [

                'clabshop_checkout' => [
                    'type' => 'YpsCheckout',
                    'metadata' => [
                        'label' => 'CommerceLab Checkout',
                        'view' => ['com_content.article.clabshopcheckout'],
                        'group' => 'Page',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolve',
                    ],
                ],
            ],

        ];
    }

    public static function resolve($root)
    {
        $item = $root['item'] ?? $root['article'] ?? null;

        if ($item) {
            return $item->id;
        }
    }
}