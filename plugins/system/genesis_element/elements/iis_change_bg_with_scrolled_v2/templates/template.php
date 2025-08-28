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
$imageSmall1 = str_replace('large', 'small', $props['intro_image1']);
$imageSmall2 = str_replace('large', 'small', $props['intro_image2']);
?>

<?= $el($props, $attrs) ?>

<div class="change-bg-with-scrolled-v2 parbase">
   <div>
   
      <section class="cp-bg-change-with-scrolled-v2" data-page-navi-anchor-con="Performance" aria-labelledby="Performance" tabindex="0">
         <div class="cp-bg-change-with-scrolled-v2__inner">
            <div class="cp-bg-change-with-scrolled-v2__img-wrap">
               <div class="js-picture cp-bg-change-with-scrolled-v2__img cp-bg-change-with-scrolled-v2__img--bg">
                   <?php     ?>
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['intro_image1'] ?>"  alt="This is a view from the rear of the GV70 driving through a city illuminated by city lights at night."/> 
                  <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$imageSmall1 ?>" src="" alt="This is a view from the rear of the GV70 driving through a city illuminated by city lights at night."/>
               </div>
               <div class="js-picture cp-bg-change-with-scrolled-v2__img cp-bg-change-with-scrolled-v2__img--object">
                              <?php     ?>
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['intro_image2'] ?>" src="" alt="This is a view from the rear of the GV70 driving through a city illuminated by city lights at night."/> 
                  <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$imageSmall2 ?>" src="" alt="This is a view from the rear of the GV70 driving through a city illuminated by city lights at night."/>
               </div>
            </div>
         </div>
         <div class="cp-bg-change-with-scrolled-v2__text-wrap">
            <div class="cp-bg-change-with-scrolled-v2__headline cm-section-title cm-section-title--white" tabindex="0">
               <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
               <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
               <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
               <div class="cm-section-desc">
                  <p class="cm-section-desc__text"><?php echo $props['description'] ?></p>
               </div>
            </div>
         </div>
         <div class="cp-bg-change-with-scrolled-v2__dimmed"></div>
      </section>
   </div>
</div>
<?= $el->end() ?>
