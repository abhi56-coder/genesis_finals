<?php

namespace YOOtheme;

return [
    'transforms' => [
        'render' => function ($node) {
            // Don't render element if content fields are empty
                     /**
             * @var Metadata $metadata
             */
            $metadata = app(Metadata::class);

          $metadata->set('style:feature_general_cta_text', ['href' => Path::get('./css/clientlibs.css')]);
            return (bool) strlen($node->props['content']);
        },
    ],

    'updates' => [
        '1.20.0-beta.4' => function ($node) {
            if (isset($node->props['maxwidth_align'])) {
                $node->props['block_align'] = $node->props['maxwidth_align'];
                unset($node->props['maxwidth_align']);
            }
        },
    ],
];
