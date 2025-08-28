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
<div class="media-carousel-popup parbase">
   <div id="Accessories" class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-media-carousel-popup" data-component-id="<?php echo $connect_id; ?>" data-page-navi-anchor-con="Accessories" aria-labelledby="Accessories">
         <div class="cp-media-carousel-popup__inner">
            <div class="cp-media-carousel-popup__head">
               <div class="cp-media-carousel-popup__eyebrow">
                  <div class="is-mo">
                  <?php echo $props['sub_title'] ?>
                  </div>
                  <div class="is-pc">
                  <?php echo $props['sub_title'] ?>
                  </div>
               </div>
               <div class="cp-media-carousel-popup__title">
                  <div class="is-mo"><?php echo $props['title'] ?></div>
                  <div class="is-pc"><?php echo $props['title'] ?></div>
               </div>
               <div class="cp-media-carousel-popup__desc">
                    <div class="is-mo">
                       <?php echo  $props['description'] ?>
                    </div>
                    <div class="is-pc">
                         <?php echo  $props['description'] ?>
                    </div>
                </div>
            </div>
            <div class="cp-media-carousel-popup__container">
               <div class="cp-media-carousel-popup__controller">
                  <button><i></i></button>
                  <button><i></i></button>
               </div>
               
                <div class="cp-media-carousel-popup__body swiper-container type-align-left">
                    <div class="cp-media-carousel-popup__grid swiper-wrapper">
                    <?php foreach ($children as $i => $child) :
                       $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                     ?>
                        <div class="cp-media-carousel-popup__item swiper-slide " tabindex="0">
                            <div class="js-picture cp-media-carousel-popup__media">
                            <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall  ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                            <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                            </div>
                            <div class="cp-media-carousel-popup__desc-wrap">
                            <div class="cp-media-carousel-popup__desc-inr">
                                <div class="cp-media-carousel-popup__item-title">
                                    <div class="is-mo">
                                        <?php echo $child->props['title'] ?>
                                    </div>
                                    <div class="is-pc">
                                            <?php echo $child->props['title'] ?>
                                    </div>
                                </div>
                                <div class="cp-media-carousel-popup__item-desc">
                                    <div class="is-mo">
                                        <?php echo $child->props['content'] ?>
                                    </div>
                                    <div class="is-pc">
                                        <?php echo $child->props['content'] ?>
                                    </div>
                                </div>
                                <div class="cp-media-carousel-popup__item-disclaimer">
                                    <div class="is-mo">
                                   
                                    </div>
                                    <div class="is-pc">
                                        
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <?php endforeach ?>
                    </div>
               </div>
             
               <div class="cp-media-carousel-popup__pagination"></div>
            </div>
            <div id="modal-carousel-contents-v2-p2175153539087565a06233-2f12-4632-978f-108b14f958e7-1-0" class="cp-modal-carousel-contents-v2" tabindex="0">
               <div class="cp-modal-carousel-contents-v2__dimmed"></div>
               <div class="cp-modal-carousel-contents-v2__wrapper" role="dialog">
                  <div class="cp-modal-carousel-contents-v2__inner">
                     <div class="cp-modal-carousel-contents-v2__controller">
                        <div class="cp-modal-carousel-contents-v2__controller-left"></div>
                        <div class="cp-modal-carousel-contents-v2__controller-right"></div>
                     </div>
                     <div class="cp-modal-carousel-contents-v2__body swiper-container">
                     </div>
                     <div class="cp-modal-carousel-contents-v2__pagination"></div>
                     <div class="cp-modal-carousel-contents-v2__close-wrap">
                        <button type="button">
                        <span class="blind">Close popup</span>
                        </button>
                     </div>
                  </div>
               </div>
            </div>
            <div id="modal-carousel-contents-v2-p2175153539087565a06233-2f12-4632-978f-108b14f958e7-1-1" class="cp-modal-carousel-contents-v2" tabindex="0">
               <div class="cp-modal-carousel-contents-v2__dimmed"></div>
               <div class="cp-modal-carousel-contents-v2__wrapper" role="dialog">
                  <div class="cp-modal-carousel-contents-v2__inner">
                     <div class="cp-modal-carousel-contents-v2__controller">
                        <div class="cp-modal-carousel-contents-v2__controller-left"></div>
                        <div class="cp-modal-carousel-contents-v2__controller-right"></div>
                     </div>
                     <div class="cp-modal-carousel-contents-v2__body swiper-container">
                     </div>
                     <div class="cp-modal-carousel-contents-v2__pagination"></div>
                     <div class="cp-modal-carousel-contents-v2__close-wrap">
                        <button type="button">
                        <span class="blind">Close popup</span>
                        </button>
                     </div>
                  </div>
               </div>
            </div>
            <div id="modal-carousel-contents-v2-p2175153539087565a06233-2f12-4632-978f-108b14f958e7-1-2" class="cp-modal-carousel-contents-v2" tabindex="0">
               <div class="cp-modal-carousel-contents-v2__dimmed"></div>
               <div class="cp-modal-carousel-contents-v2__wrapper" role="dialog">
                  <div class="cp-modal-carousel-contents-v2__inner">
                     <div class="cp-modal-carousel-contents-v2__controller">
                        <div class="cp-modal-carousel-contents-v2__controller-left"></div>
                        <div class="cp-modal-carousel-contents-v2__controller-right"></div>
                     </div>
                     <div class="cp-modal-carousel-contents-v2__body swiper-container">
                     </div>
                     <div class="cp-modal-carousel-contents-v2__pagination"></div>
                     <div class="cp-modal-carousel-contents-v2__close-wrap">
                        <button type="button">
                        <span class="blind">Close popup</span>
                        </button>
                     </div>
                  </div>
               </div>
            </div>
            <div id="modal-carousel-contents-v2-p2175153539087565a06233-2f12-4632-978f-108b14f958e7-1-3" class="cp-modal-carousel-contents-v2" tabindex="0">
               <div class="cp-modal-carousel-contents-v2__dimmed"></div>
               <div class="cp-modal-carousel-contents-v2__wrapper" role="dialog">
                  <div class="cp-modal-carousel-contents-v2__inner">
                     <div class="cp-modal-carousel-contents-v2__controller">
                        <div class="cp-modal-carousel-contents-v2__controller-left"></div>
                        <div class="cp-modal-carousel-contents-v2__controller-right"></div>
                     </div>
                     <div class="cp-modal-carousel-contents-v2__body swiper-container">
                     </div>
                     <div class="cp-modal-carousel-contents-v2__pagination"></div>
                     <div class="cp-modal-carousel-contents-v2__close-wrap">
                        <button type="button">
                        <span class="blind">Close popup</span>
                        </button>
                     </div>
                  </div>
               </div>
            </div>
            <div id="modal-carousel-contents-v2-p2175153539087565a06233-2f12-4632-978f-108b14f958e7-1-4" class="cp-modal-carousel-contents-v2" tabindex="0">
               <div class="cp-modal-carousel-contents-v2__dimmed"></div>
               <div class="cp-modal-carousel-contents-v2__wrapper" role="dialog">
                  <div class="cp-modal-carousel-contents-v2__inner">
                     <div class="cp-modal-carousel-contents-v2__controller">
                        <div class="cp-modal-carousel-contents-v2__controller-left"></div>
                        <div class="cp-modal-carousel-contents-v2__controller-right"></div>
                     </div>
                     <div class="cp-modal-carousel-contents-v2__body swiper-container">
                     </div>
                     <div class="cp-modal-carousel-contents-v2__pagination"></div>
                     <div class="cp-modal-carousel-contents-v2__close-wrap">
                        <button type="button">
                        <span class="blind">Close popup</span>
                        </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>


<?= $el->end() ?>
