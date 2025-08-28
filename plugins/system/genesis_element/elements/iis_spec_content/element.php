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
          $metadata->set('style:iis_spec_content', ['href' => Path::get('./css/clientlibs.min.css')]);
          $metadata->set('script:iis_spec_content', ['src' => Path::get('./js/clientlibs.min.js'), 'defer' => true]);
        },
    ],

    'updates' => [
        '2.1.0-beta.0.1' => function ($node) {
            if (Arr::get($node->props, 'image_grid_width') === 'xxlarge') {
                $node->props['image_grid_width'] = '2xlarge';
            }
        },

        '1.22.0-beta.0.1' => function ($node) {
            if (isset($node->props['image_gutter'])) {
                $node->props['image_grid_column_gap'] = $node->props['image_gutter'];
                $node->props['image_grid_row_gap'] = $node->props['image_gutter'];
                unset($node->props['image_gutter']);
            }

            if (isset($node->props['image_breakpoint'])) {
                $node->props['image_grid_breakpoint'] = $node->props['image_breakpoint'];
                unset($node->props['image_breakpoint']);
            }
        },

        '1.20.0-beta.1.1' => function ($node) {
            if (isset($node->props['maxwidth_align'])) {
                $node->props['block_align'] = $node->props['maxwidth_align'];
                unset($node->props['maxwidth_align']);
            }
        },

        '1.18.10.1' => function ($node) {
            if (isset($node->props['image_inline_svg'])) {
                $node->props['image_svg_inline'] = $node->props['image_inline_svg'];
                unset($node->props['image_inline_svg']);
            }
        },
    ],
];
