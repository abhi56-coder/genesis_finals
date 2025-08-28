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
<div class="storage parbase">
   <div id="Storage" class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>",type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>"">
      <section class="cp-storage" data-page-navi-anchor-con="Storage" aria-labelledby="Storage" tabindex="0">
         <div class="cp-storage__cover">
            <div class="cp-storage__inner">
               <div class="cp-storage__tab-wrap">
                  <div class="cm-gallery-tab cp-storage__tab">
                     <div class="cm-gallery-tab__inner cp-storage__tab-inner">
                        <div class="cm-gallery-tab__visual-wrap cp-storage__tab-visual-wrap">
                          <?php foreach ($children as $i => $child) : ?>   
                           <div id="storage-panel-<?php echo $i+1 ?>" class="cm-gallery-tab__visual cp-storage__tab-visual <?php echo $i==0 ?'active' : '' ?>" role="tabpanel" aria-labelledby="storage-tab-1" aria-hidden="false">
                            
                              <div class="js-picture cp-storage__tab-visual-image">
                                 <!-- mobile ver. -->
                                 <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                                 <!-- PC ver. -->
                                 <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                              </div>
                           </div>
                        <?php endforeach; ?>
                        </div>
                        <button class="cm-replay-btn">Replay</button>
                     </div>
                     <div class="cp-storage__box">
                        <div class="cp-storage__title-wrap">
                           <div class="cm-section-title cp-storage__title">
                              <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                              <div class="cm-section-title__title is-mo"><?php echo $props['title'] ?></div>
                              <div class="cm-section-title__title is-pc"><?php echo $props['title'] ?></div>
                           </div>
                        </div>
                        <div class="cm-gallery-tab__box-wrap cp-storage__tab-box-wrap">
                           <div class="cm-gallery-tab__box cp-storage__tab-box">
                              <div class="cm-gallery-tab__list">
                                 <div class="cm-gallery-tab__btn-wrap" role="tablist">
                                 <?php foreach ($children as $i => $child) : ?>   
                                    <button type="button" id="storage-tab-<?php echo $i+1 ?>" class="cm-gallery-tab__btn" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false' ?>" aria-controls="storage-panel-<?php echo $i+1 ?>"><span><?php echo $child->props['tab_title'] ?></span></button>
                                   <?php endforeach; ?>
                                 </div>
                              </div>
                              <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--prev" aria-label="previous" tabindex="-1"><span class="blind">PREVIOUS</span></button>
                              <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--next" aria-label="next" tabindex="-1"><span class="blind">NEXT</span></button>
                           </div>
                        </div>
                        <div class="cp-storage__desc-wrap">
                           <div class="cm-section-desc cp-storage__desc">
                              <p class="cm-section-desc__text"><?php echo $props['description'] ?></p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="cp-storage__btn-wrap">
            </div>
         </div>
      </section>
      <div class="cm-layer cm-layer-mix cm-layer-mix--default cp-modal-storage" id="modal-p21752839276163fa3410e6-cc75-48f5-b109-05e4e1c871a3-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cp-modal-storage__wrap">
                     <div class="cp-modal-storage__box">
                     </div>
                     <div class="cp-modal-storage__desc-box">
                        <p class="cp-modal-storage__desc">
                        </p>
                     </div>
                  </div>
               </div>
               <div class="cm-layer-mix__close-wrap">
                  <button type="button" class="js-layer-closer">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?= $el->end() ?>
