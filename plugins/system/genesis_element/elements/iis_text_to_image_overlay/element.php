<?php

namespace YOOtheme;
use MatthiasMullie\Minify;
return [
    'transforms' => [
        'render' => function ($node) {
                        /**
             * @var Metadata $metadata
             */
            $metadata = app(Metadata::class);
            
            $minifier = new Minify\CSS(Path::get('./css/clientlibs.css'));
            $minifier->minify(Path::get('./css/clientlibs.min.css'));

            $minifierJs = new Minify\JS(Path::get('./js/clientlibs.js'));
            $minifierJs->minify(Path::get('./js/clientlibs.min.js'));

            $metadata->set('style:iis_text_to_image_overlay', ['href' => Path::get('./css/clientlibs.min.css')]);
            $metadata->set('script:iis_text_to_image_overlay', ['src' => Path::get('./js/clientlibs.min.js'), 'defer' => true]);
        },
    ],

    'updates' => [
        
    ],
];
