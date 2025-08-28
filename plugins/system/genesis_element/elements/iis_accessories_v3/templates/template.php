<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.yootheme
 */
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
<div class="accessories-v3 parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-accessories-v3" data-page-navi-anchor-con="Accessories" aria-labelledby="Accessories" tabindex="0">
         <div class="cp-accessories-v3__cover">
            <div class="cp-accessories-v3__inner">
               <div class="cp-accessories-v3__title">
                  <div class="cm-section-title">
                     <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                     <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                     <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                  </div>
                  <button type="button" class="js-modal-carousel-opener cm-section-btn" aria-haspopup="dialog" data-layer-target="#modal-carousel-contents-v2-accessories_v3_copy_" event-name="pip_content" data-model="GV60" data-link-text="Discover More" data-link-area="Genesis Accessories" data-content-info="Personalized Accessories">
                     Discover More
                  </button>
               </div>
            </div>
         </div>
         <div class="cp-accessories-v3__image-wrap full-image">
            <div class="js-picture cp-accessories-v3__image">
               <?php  $imageSmall = str_replace('-large.', '-small.',$props['image']); ?>
               <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['image'] ?>" src="" alt=""/>
               <img data-media="(max-width: 1023px)" data-srcset="<?php echo  URI::root().$imageSmall ?>" src="" alt=""/>
            </div>
         </div>
         <div id="modal-carousel-contents-v2-accessories_v3_copy_" class="cp-modal-carousel-contents-v2" data-parent-cp tabindex="0">
            <div class="cp-modal-carousel-contents-v2__dimmed"></div>
            <div class="cp-modal-carousel-contents-v2__wrapper" role="dialog">
               <div class="cp-modal-carousel-contents-v2__inner">
                  <div class="cp-modal-carousel-contents-v2__controller">
                     <div class="cp-modal-carousel-contents-v2__controller-left"></div>
                     <div class="cp-modal-carousel-contents-v2__controller-right"></div>
                  </div>
                  <div class="cp-modal-carousel-contents-v2__body swiper-container">
                     <div class="cp-modal-carousel-contents-v2__grid swiper-wrapper">
                       <?php foreach ($children as $i => $child) :
                          $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                        ?>   
                        <div class="cp-modal-carousel-contents-v2__item swiper-slide">
                           <div class="cp-modal-carousel-contents-v2__contents">
                              <div class="cp-modal-carousel-contents-v2__contents-wrap">
                                 <div class="cp-modal-carousel-contents-v2__contents-cover">
                                    <div class="cp-modal-carousel-contents-v2__head">
                                       <div class="cp-modal-carousel-contents-v2__title">
                                          <div class="is-mo">
                                              <?php echo $child->props['title'] ?>
                                          </div>
                                          <div class="is-pc">
                                             <?php echo $child->props['title'] ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="cp-modal-carousel-contents-v2__desc flex-mo">
                                       <div class="normal">
                                          <?php echo $child->props['content'] ?>
                                       </div>
                                       <div class="discraimer">
                                          <?php echo $child->props['sub_content'] ?>
                                       </div>
                                    </div>
                                    <div class="cp-modal-carousel-contents-v2__desc flex-pc">
                                       <div class="normal">
                                          <?php echo $child->props['content'] ?>
                                       </div>
                                       <div class="discraimer">
                                          <?php echo $child->props['sub_content'] ?>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="cp-modal-carousel-contents-v2__image js-picture">
                              <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                              <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                           </div>
                        </div>
                         <?php endforeach; ?>
                     </div>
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
         <div id="modal-carousel-contents-v2-data-popup-accessories_v3_copy_" class="cp-youtube-frame__popup" aria-modal="true">
            <div class="cp-youtube-frame__popup__dimmed"></div>
            <div class="cp-youtube-frame__popup__wrapper" role="dialog">
               <div class="cp-youtube-frame__popup__inner">
                  <div class="cp-youtube-frame__popup__contents" tabindex="0">
                     <div class="cp-youtube-frame__popup__info">
                     </div>
                  </div>
                  <div class="cp-youtube-frame__popup__media">
                     <div id="player_modal-carousel-contents-v2-data-popup-accessories_v3_copy_" class="cp-youtube-frame__popup__video"></div>
                  </div>
               </div>
               <div class="cp-youtube-frame__popup__close-wrap">
                  <button type="button" class="cp-youtube-frame__popup__close-wrap-btn">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
