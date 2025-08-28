<?php
use Joomla\CMS\Uri\Uri;
$props['image_hover_box_shadow'] = $props['link'] ? $props['image_hover_box_shadow'] : false;

$el = $this->el('div');

// Image
$image = $this->el('image', [

    'class' => [
        'el-image',
        'uk-border-{image_border}',
        'uk-box-shadow-{image_box_shadow}',
        'uk-box-shadow-hover-{image_hover_box_shadow}',
        'uk-text-{image_svg_color} {@image_svg_inline}' => $this->isImage($props['image']) == 'svg',
    ],

    'src' => $props['image'],
    'alt' => $props['image_alt'],
    'width' => $props['image_width'],
    'height' => $props['image_height'],
    'uk-svg' => $props['image_svg_inline'],
    'thumbnail' => true,
    'target' => $props['position'] === 'absolute' ? '!*' : '',
]);

// Box decoration
$decoration = $this->el('div', [

    'class' => [
        'uk-box-shadow-bottom {@image_box_decoration: shadow}',
        'tm-mask-default {@image_box_decoration: mask}',
        'tm-box-decoration-{image_box_decoration: default|primary|secondary}',
        'tm-box-decoration-inverse {@image_box_decoration_inverse} {@image_box_decoration: default|primary|secondary}',
        'uk-inline {@!image_box_decoration: |shadow}',
    ],

]);

// Link and Lightbox
$link = $this->el('a', [

    'class' => [
        'el-link',

        'uk-box-shadow-bottom {@image_box_decoration: shadow}',
        'tm-mask-default {@image_box_decoration: mask}',
        'tm-box-decoration-{image_box_decoration: default|primary|secondary}',
        'tm-box-decoration-inverse {@image_box_decoration_inverse} {@image_box_decoration: default|primary|secondary}',
        'uk-inline {@!image_box_decoration: |shadow}',
    ],

    'href' => ['{link}'],
    'target' => ['_blank {@link_target: blank}'],
    'uk-scroll' => str_starts_with((string) $props['link'], '#'),

    // Target Modal?
    'uk-toggle' => $props['link_target'] === 'modal',
]);

if ($props['link'] && $props['link_target'] === 'modal') {

    $target = $this->el('image', [
        'src' => $props['link'],
        'width' => $props['lightbox_width'],
        'height' => $props['lightbox_height'],
    ]);

    if ($this->isImage($props['link'])) {

        $lightbox = $target($props, [
            'thumbnail' => true,
        ]);

    } else {

        $video = $this->isVideo($props['link']);
        $iframe = $this->iframeVideo($props['link'], [], false);
        $lightbox = $video && !$iframe ? $target($props, [

            // Video
            'controls' => true,
            'uk-video' => true,

        ], '', 'video') : $target($props, [

            // Iframe
            'src' => $iframe ?: $props['link'],
            'frameborder' => 0,
            'uk-video' => $video || $iframe,
            'allowfullscreen' => true,
            'uk-responsive' => true,

        ], '', 'iframe');

    }

    $connect_id = "js-{$this->uid()}";
    $props['link'] = "#{$connect_id}";
}

?>

<?= $el($props, $attrs) ?>


<div class="cmp cmp-360view">
  <section data-component="three-sixty-view" class="three-sixty-view " data-scroll-component="" data-initialized="">
    <div class="content-wrapper">
      <div class="title-wrapper js-animation-item" style="">

        <!-- partial: component/element/heading/heading.hbs -->
        <h2 class="heading heading-4 main-title js-title">
           
        </h2>
        <!-- / component/element/heading/heading.hbs -->
      </div>

      <section class="visual-wrapper js-animation-item" style="">
        <div class="views-wrapper">
          <div class="loader js-loader" style="opacity: 0; visibility: hidden;">
            <div class="spinner-wrapper" style="opacity: 0; visibility: hidden; transform: matrix(1.5, 0, 0, 1.5, -25, -25);">
              <div class="spinner"></div>
            </div>
          </div>

          <div class="view-container js-view-container is-active">
            
            <div class="js-view canvas-wrapper" data-images="/content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-001.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-002.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-003.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-004.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-005.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-006.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-007.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-008.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-009.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-010.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-011.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-012.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-013.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-014.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-015.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-016.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-017.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-018.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-019.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-020.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-021.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-022.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-023.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-024.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-025.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-026.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-027.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-028.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-029.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-030.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-031.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-032.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-033.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-034.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-035.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-036.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-037.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-038.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-039.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-040.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-041.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-042.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-043.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-044.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-045.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-046.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-047.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-048.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-049.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-050.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-051.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-052.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-053.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-054.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-055.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-056.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-057.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-058.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-059.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-060.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-061.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-062.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-063.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-064.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-065.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-066.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-067.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-068.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-069.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-070.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-071.jpg#M, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-072.jpg#M" data-images-s="/content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-001.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-002.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-003.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-004.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-005.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-006.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-007.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-008.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-009.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-010.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-011.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-012.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-013.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-014.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-015.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-016.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-017.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-018.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-019.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-020.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-021.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-022.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-023.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-024.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-025.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-026.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-027.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-028.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-029.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-030.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-031.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-032.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-033.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-034.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-035.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-036.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-037.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-038.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-039.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-040.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-041.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-042.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-043.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-044.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-045.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-046.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-047.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-048.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-049.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-050.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-051.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-052.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-053.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-054.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-055.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-056.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-057.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-058.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-059.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-060.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-061.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-062.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-063.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-064.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-065.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-066.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-067.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-068.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-069.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-070.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-071.jpg#S, /content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-gallery/c17-360/2023-gv70e-adv-vik-black-black-360-landscape-futuristicbridge-072.jpg#S">>

              <div class="touch-overlay" style="visibility: hidden; opacity: 0;"></div>
              <div class="three-sixty-helper js-three-sixty-helper" style="pointer-events: none; opacity: 0;">
                <span class="three-sixty-helper-inner">360 <span class="small">o</span></span>

                <!-- partial: component/element/icon/icon.hbs -->
                <span data-component="icon" class="icon " data-icon="round-arrow"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path class="st0" d="M67.6,17.3c-5.2-2.8-11.1-4.4-17.4-4.4c-20.3,0-36.7,16.4-36.7,36.7c0,20.3,16.4,36.7,36.7,36.7 s36.7-16.4,36.7-36.7c0-7.1-2-13.7-5.5-19.4"></path><path class="st1" d="M79.1 35.4L81.2 30 86.7 32.1"></path></svg></span>
                <!-- / component/element/icon/icon.hbs -->
              </div>
            <canvas width="1583" height="500"></canvas></div>
          </div>
          
        </div>
      </section>
      
    </div>
  <div class="block-debug-label">three-sixty-view</div></section>


    
</div>

    <?php ?>

</div>
