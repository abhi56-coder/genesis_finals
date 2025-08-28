<?php

namespace YOOtheme;

return [
    'transforms' => [
        'render' => function ($node) {
                        /**
             * @var Metadata $metadata
             */
            $metadata = app(Metadata::class);

          $metadata->set('style:iis_expansion_panels', ['href' => Path::get('./css/clientlibs.css')]);
            $metadata->set('script:iis_expansion_panels', ['src' => Path::get('./js/clientlibs.js'), 'defer' => true]);
        },
    ],

    'updates' => [
        
    ],
];
