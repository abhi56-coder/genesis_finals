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

$imageSmall = str_replace('-large.', '-small.', $props['image']);

?>

<?= $el($props, $attrs) ?>
<div class="horizontal-combi parbase">
   <div class="    <?php echo ($props['box_style'] ? $props['box_style'] : '') ?>">
      <div class="type-<?php echo ($props['box_style'] ? $props['box_style'] : '') ?>">
         <section class="cp-horizontal-combi " data-page-navi-anchor-con="Safety" aria-labelledby="Safety" tabindex="0">
            <div class="cp-horizontal-combi__inner">
               <div class="cp-horizontal-combi__box cp-horizontal-combi__box--1">
                  <div class="cp-horizontal-combi__textarea">
                     <div class="cp-horizontal-combi__title">
                        <div class="cm-section-title">
                           <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                           <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                           <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                        </div>
                     </div>
                     <div class="cp-horizontal-combi__desc">
                        <div class="cm-section-desc">
                           <p class="cm-section-desc__text"><?php echo $props['content'] ?></p>
                           <!--                             <p class="cm-section-desc__text">Designed to exceed safety standards with an advanced system focused on heightening your instincts. Advanced technology<sup><button type="button" class="cm-disclaimer-btn" data-disclaimer="disclaimer14" aria-label="disclaimer14">14</button>,<button type="button" class="cm-disclaimer-btn" data-disclaimer="disclaimer15" aria-label="disclaimer15">15</button></sup> continuously analyzes the driving environment and detects risks to prevent the risk of accidents before they have any chance of happening.<sup><button type="button" class="cm-disclaimer-btn" data-disclaimer="disclaimer16" aria-label="disclaimer16">16</button></sup></p> -->
                        </div>
                     </div>
                  </div>
               </div>
               <div class="cp-horizontal-combi__box cp-horizontal-combi__box--2">
                  <div class="js-picture cp-horizontal-combi__image">
                     <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['image'] ?>"  alt="<?php echo $props['image_alt'] ?>"/>
                     <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall ?>"  alt="<?php echo $props['image_alt'] ?>"/>
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>

<?= $el->end() ?>
