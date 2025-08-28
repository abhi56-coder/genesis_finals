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
<div class="horizontal-combi-v2 parbase">
   <div class="  type-space-mt1  type-<?php echo ($props['box_style'] ? $props['box_style'] : '') ?> ">
      <section class="cp-horizontal-combi-v2  <?php echo ($props['box_style'] ? $props['box_style']."-bg" : '') ?>  " data-page-navi-anchor-con="Safety" aria-labelledby="Safety" tabindex="0">
         <div class="cp-horizontal-combi-v2__inner ">
            <div class="cp-horizontal-combi-v2__box cp-horizontal-combi-v2__box--1">
               <div class="cp-horizontal-combi-v2__textarea cp-horizontal-combi-v2__textarea--spacing">
                  <div class="cp-horizontal-combi-v2__title">
                     <div class="cm-section-title">
                        <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                        <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                        <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                     </div>
                  </div>
                  <div class="cp-horizontal-combi-v2__desc">
                     <div class="cm-section-desc">
                        <p class="cm-section-desc__text"><?php echo $props['content'] ?></p>
                     </div>
                  </div>
               </div>
            </div>
            <div class="cp-horizontal-combi-v2__box cp-horizontal-combi-v2__box--2 is-mo">
                <?php if ($props['video']) : ?>
                  <div class="cp-horizontal-combi-v2__vid-wrap cp-horizontal-combi-v2__vid-wrap--full-bg">
                     <div class="cp-horizontal-combi-v2__vid play">
                        <video class="cp-horizontal-combi-v2__video is-with-btn" muted loop autoplay playsinline preload="none" aria-label="">
                           <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                        </video>
                     </div>
                  </div>
               <?php endif ?> 
               <?php if ($props['image']) : ?>  
                  <div class="cp-horizontal-combi-v2__vid-wrap">
                     <div class="cp-horizontal-combi-v2__vid">
                           <div class="js-picture cp-horizontal-combi-v2__image">
                              <?php 
                                 $imageSmall = str_replace('-large.', '-small.', $props['image']); 
                              ?>
                           <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt="<?php echo $props['image_alt'] ?>"/>
                           </div>
                     </div>
                  </div>
               <?php endif ?>   
            </div>
            
         </div>
         <div class="cp-horizontal-combi-v2__box cp-horizontal-combi-v2__box--2 is-pc">
            <div class="cp-horizontal-combi-v2__vid-wrap">
               <?php if ($props['video']) : ?>
               <div class="cp-horizontal-combi-v2__vid play">
                  <video class="cp-horizontal-combi-v2__video is-with-btn" muted loop autoplay playsinline preload="none" aria-label="<?php echo $props['video_aria_label'] ?>">
                     <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                  </video>
               </div>
               <?php endif ?>
               <?php if ($props['image']) : ?>
               <div class="cp-horizontal-combi-v2__vid">
                  <div class="js-picture cp-horizontal-combi-v2__image">
                     <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image'] ?>"  alt="<?php echo $props['image_alt'] ?>" />
                  </div>
               </div>
               <?php endif ?>
            </div>
            </div>
         </div>
         
      </section>
   </div>
</div>

<?= $el->end() ?>
