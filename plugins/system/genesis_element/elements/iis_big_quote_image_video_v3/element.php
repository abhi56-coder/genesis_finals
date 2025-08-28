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

          $metadata->set('style:iis_big_quote_image_video_v3', ['href' => Path::get('./css/clientlibs.min.css')]);
            $metadata->set('script:iis_big_quote_image_video_v3', ['src' => Path::get('./js/clientlibs.min.js'), 'defer' => true]);
        },
    ],

    'updates' => [
        '1.20.0-beta.1.1' => function ($node) {
            if (isset($node->props['overview_type'])) {
                $node->props['overview_type'] = $node->props['overview_type'];
                unset($node->props['overview_type']);
            }
        },

        '1.18.10.1' => function ($node) {
            if (isset($node->props['image_inline_svg'])) {
                $node->props['image_svg_inline'] = $node->props['image_inline_svg'];
                unset($node->props['image_inline_svg']);
            }

            if (isset($node->props['image_animate_svg'])) {
                $node->props['image_svg_animate'] = $node->props['image_animate_svg'];
                unset($node->props['image_animate_svg']);
            }
        },

        '1.18.0' => function ($node) {
            if (Arr::get($node->props, 'link_target') === true) {
                $node->props['link_target'] = 'blank';
            }

            if (
                !isset($node->props['image_box_decoration']) &&
                Arr::get($node->props, 'image_box_shadow_bottom') === true
            ) {
                $node->props['image_box_decoration'] = 'shadow';
            }
        },
    ],
];
