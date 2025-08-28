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
<div class="popup-spec parbase">
   <div id="<?php echo $props['section_id'] ?>">
      <section class="cp-popup-spec" data-page-navi-anchor-con="<?php echo $props['sub_title'] ?>" aria-labelledby="<?php echo $props['sub_title'] ?>" tabindex="0">
         <div class="cp-popup-spec__content">
            <div class="cp-popup-spec__content-visual">
               <div class="cp-popup-spec__title-wrap">
                  <div class="cp-popup-spec__title cm-section-title cm-section-title--white">
                     <div class="cm-section-title__subtitle">
                        <?php echo $props['sub_title'] ?>
                     </div>
                     <h2 class="cm-section-title__title is-mo">
                       <?php echo $props['title'] ?>
                     </h2>
                     <h2 class="cm-section-title__title is-pc">
                        <?php echo $props['title'] ?>
                     </h2>
                  </div>
               </div>
               <div class="cp-popup-spec__vid-wrap">
                  <div class="cp-popup-spec__vid">
                       <?php $imageSmall = str_replace('-large.', '-small.', $props['video_poster']); ?>
                     <video class="is-mo" muted playsinline preload poster="<?php  echo $imageSmall ?>">
                        <source type="video/mp4" src="<?php echo URI::root().$props['video'] ?>" />
                     </video>
                     <video class="is-pc" muted playsinline preload poster="<?php echo $props['video_poster'] ?>">
                        <source type="video/mp4" src="<?php echo URI::root().$props['video'] ?>"/>
                     </video>
                  </div>
               </div>
               <div class="cp-popup-spec__box">
                  <div class="cp-popup-spec__textarea">
                     <div class="cp-popup-spec__textarea-inner">
                        <div class="cp-popup-spec__desc cm-section-desc">
                           <p class="cm-section-desc__text">
                              <?php echo $props['description'] ?>
                           </p>
                           <button type="button" class="js-modal-carousel-opener cm-section-btn cm-section-btn--white" aria-haspopup="dialog" data-layer-target="#modal-carousel-contents-v2-p21752839276156ee5c9c59-c3f0-4b53-9e42-ecbb357de7d1-1" data-link-text="Learn more">
                           Discover More
                           </button>
                        </div>
                        <div class="cp-popup-spec__textarea-cover none-interaction">
                           
                           <ul class="cp-popup-spec__details">
                             <?php for($i=1; $i<=10; $i++): ?>
                              <li class="cp-popup-spec__details-item">
                                 <div class="cp-popup-spec__details-name">
                                    <?php echo $props['spec_details_' . $i . '_name'] ?>
                                 </div>
                                 <div class="cp-popup-spec__details-cover">
                                    <div class="cp-popup-spec__details-num" data-number="19">
                                       <div class="number-blind"><?php echo $props['spec_details_' . $i . '_value'] ?></div>
                                    </div>
                                    <div class="cp-popup-spec__details-unit"><?php echo $props['spec_details_' . $i . '_unit'] ?></div>
                                 </div>
                                 <div class="cp-popup-spec__details-text">
                                    <?php echo $props['spec_details_' . $i . '_description'] ?>
                                 </div>
                              </li>
                              <?php endfor; ?>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div id="modal-carousel-contents-v2-p21752839276156ee5c9c59-c3f0-4b53-9e42-ecbb357de7d1-1" class="cp-modal-carousel-contents-v2" tabindex="0">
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
                                    </div>
                                    <div class="cp-modal-carousel-contents-v2__desc flex-pc">
                                       <div class="normal">
                                          <?php echo $child->props['content'] ?>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="cp-modal-carousel-contents-v2__image js-picture">
                              <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall  ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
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
      </section>
   </div>
</div>
<?= $el->end() ?>
