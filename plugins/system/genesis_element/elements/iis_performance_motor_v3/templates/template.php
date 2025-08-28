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
<div class="performance-motor-v3 parbase">
   <div>
      <section class="cp-performance-motor-v3">
         <div class="cp-performance-motor-v3__inner">
            <div class="cm-gallery-tab">
               <div class="cp-performance-motor-v3__img-wrap">
                  <div class="js-picture">
                     <?php $imageSmall = str_replace('-large.', '-small.', $props['image']); ?>
                     <img class="cp-performance-motor-v3__img cp-performance-motor-v3__img--0 cp-performance-motor-v3__tab--mo" tabindex="0" data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$props['mobile_image'] ?>"  alt="<?php echo $props['image_alt'] ?>"/>
                     <img class="cp-performance-motor-v3__img cp-performance-motor-v3__img--0 cp-performance-motor-v3__tab--pc" tabindex="0" data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image'] ?>"  alt="<?php echo $props['image_alt'] ?>"/>
                  </div>
                  <div class="cm-gallery-tab__visual-wrap">
                     <div class="cm-gallery-tab__visual-area">
                        <?php foreach ($children as $i => $child) :
                              $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                           ?>
                        <div class="cm-gallery-tab__visual <?php echo $i === 0 ? 'active' : ''; ?>" role="tabpanel" aria-label="" aria-hidden="false">
                           <div class="js-picture">
                              <img class="cp-performance-motor-v3__img--1 cp-performance-motor-v3__tab--mo" tabindex="0" data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$child->props['mobile_image'] ?>"  alt="<?php echo $child->props['image_alt'] ?>"/>
                              <div class="cp-performance-motor-v3__img--1 cp-performance-motor-v3__tab--pc" tabindex="0">
                                 <img class="cp-performance-motor-v3__img-img" data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>" alt="<?php echo $child->props['image_alt'] ?>"/>
                              </div>
                           </div>
                        </div>
                        <?php endforeach; ?>
                     </div>
                  </div>
               </div>
               <div class="cp-performance-motor-v3__text-wrap cp-performance-motor-v3__tab" tabindex="0">
                  <div class="cp-performance-motor-v3__text-inr">
                     <div class="">
                        <div class="cm-gallery-tab__box-wrap">
                           <div class="cm-gallery-tab__box">
                              <div class="cm-gallery-tab__list">
                                 <div class="cm-gallery-tab__btn-wrap" role="tablist">
                                    <?php foreach ($children as $i => $child) : ?>
                                        <button type="button" id="moto-tab-<?php echo $i + 1; ?>" class="cm-gallery-tab__btn" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="moto-panel-<?php echo $i + 1; ?>">
                                            <span><?php echo $child->props['tab_title']; ?></span>
                                        </button>
                                    <?php endforeach; ?>
                                      
                                 </div>
                              </div>
                              <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--prev" aria-label="previous" tabindex="-1">
                              <span class="blind">PREVIOUS</span>
                              </button>
                              <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--next" aria-label="next" tabindex="-1">
                              <span class="blind">NEXT</span>
                              </button>
                              <div class="cm-gallery-tab__panels">
                                <?php foreach ($children as $i => $child) : ?>
                                 <div id="moto-panel-<?php echo $i + 1; ?>" class="cm-gallery-tab__panel <?php echo $i === 0 ? 'active' : ''; ?>" role="tabpanel" aria-labelledby="moto-tab-<?php echo $i + 1; ?>" aria-hidden="<?php echo $i === 0 ? 'false' : 'true'; ?>">
                                    <p class="cm-gallery-tab__panel-text"><?php echo $child->props['content']; ?></p>
                                    <?php echo $child->props['sub_content']; ?>
                                 </div>
                                <?php endforeach; ?> 
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>

<?= $el->end() ?>
