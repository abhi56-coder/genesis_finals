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

<div class="full-layer-popup-img-v2 parbase">
   <div>
      <section class="cp-full-layer-popup-img-v2 " data-page-navi-anchor-con="Elevated" aria-labelledby="Elevated" tabindex="0">
         <div class="cp-full-layer-popup-img-v2__inner dark-bg">
            <div class="cp-full-layer-popup-img-v2__visual-wrap">
               <div class="cp-full-layer-popup-img-v2__visual-inner">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo $props['image'] ?>" src="" alt="The driver&#39;s seat and rear seat of the Ultramarine Blue Mono-tone interior of GV80 Coupe."/>
                  <img class="cp-full-layer-popup-img-v2__visual-img--mo" data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo $props['image'] ?>" src="" alt="The driver&#39;s seat and rear seat of the Ultramarine Blue Mono-tone interior of GV80 Coupe."/>
               </div>
            </div>
            <div class="cp-full-layer-popup-img-v2__cards dark-bg">
               <div class="cp-full-layer-popup-img-v2__headline-wrap">
                  <div class="cp-full-layer-popup-img-v2__headline-inner">
                     <div class="cp-full-layer-popup-img-v2__headline" tabindex="0">
                        <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                        <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                        <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                        <div class="cm-section-desc">
                           <p class="cm-section-desc__text">
                              <?php echo $props['description'] ?>
                           </p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="cp-full-layer-popup-img-v2__cards-inner">
                  <div class="cp-full-layer-popup-img-v2__cards-wrap">
                     <div class="cp-full-layer-popup-img-v2__cards-container">
                        <div class="cp-full-layer-popup-img-v2__cards-item">
                           <button type="button" class="js-layer-opener cm-section-btn" aria-haspopup="dialog" data-layer-target="#modal-front-seats-p21753878914724f0f71b80-3f92-497f-8174-1bdda0a642a2-1" aria-label="First Row">
                              <span class="cm-section-btn-text is-mo">First Row</span>
                              <span class="cm-section-btn-text is-pc">First Row</span>
                              <span class="cm-section-btn-icon">
                                 <svg width="32" height="33" viewBox="0 0 32 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="15.3047" y="0.5" width="2.02105" height="32" fill="white"/>
                                    <rect y="17.1992" width="2.02105" height="32" transform="rotate(-90 0 17.1992)" fill="white"/>
                                 </svg>
                              </span>
                           </button>
                           <div class="cp-full-layer-popup-img-v2__cards-image">
                              <img data-media="(min-width: 1024px)" data-lazy-srcset="/images/GV80_COUPE/Elevated/genesis-ww-gv80-coupe-full-layer-popup-card-front-seats.jpg" src="" alt="The passenger seat seen from outside the vehicle."/>
                              <img data-media="(max-width: 1023px)" data-lazy-srcset="/images/GV80_COUPE/Elevated/genesis-ww-gv80-coupe-full-layer-popup-card-front-seats.jpg" src="" alt="The passenger seat seen from outside the vehicle."/>
                           </div>
                        </div>
                        <div class="cp-full-layer-popup-img-v2__cards-item">
                           <button type="button" class="js-layer-opener cm-section-btn" aria-haspopup="dialog" data-layer-target="#modal-back-seats-p21753878914724f0f71b80-3f92-497f-8174-1bdda0a642a2-1" aria-label="Second Row">
                              <span class="cm-section-btn-text is-mo">Second Row</span>
                              <span class="cm-section-btn-text is-pc">Second Row</span>
                              <span class="cm-section-btn-icon">
                                 <svg width="32" height="33" viewBox="0 0 32 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="15.3047" y="0.5" width="2.02105" height="32" fill="white"/>
                                    <rect y="17.1992" width="2.02105" height="32" transform="rotate(-90 0 17.1992)" fill="white"/>
                                 </svg>
                              </span>
                           </button>
                           <div class="cp-full-layer-popup-img-v2__cards-image">
                              <img data-media="(min-width: 1024px)" data-lazy-srcset="/images/GV80_COUPE/Elevated/genesis-ww-gv80-coupe-full-layer-popup-card-back-seats.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The 14-inch displays seen installed into the back of the driver and passenger seats."/>
                              <img data-media="(max-width: 1023px)" data-lazy-srcset="/images/GV80_COUPE/Elevated/genesis-ww-gv80-coupe-full-layer-popup-card-back-seats.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The 14-inch displays seen installed into the back of the driver and passenger seats."/>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="cm-layer cm-layer-mix-rev cp-modal-carousel-center" id="modal-front-seats-p21753878914724f0f71b80-3f92-497f-8174-1bdda0a642a2-1" tabindex="0">
            <span class="cm-layer__dimmed"></span>
            <div class="cm-layer__body">
               <div class="cm-layer__wrapper" role="dialog">
                  <div class="cm-layer__content cp-modal-carousel-center__container">
                     <div class="cm-layer-mix-rev__wrap">
                        <div class="cm-layer-mix-rev__visual">
                           <div class="cm-layer-mix-rev__visual-img cp-modal-carousel-center__visual">
                              <img src="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-first-row-small.jpg" alt=""/>
                           </div>
                           <div class="cm-layer-mix-rev__visual-text">
                              <span class="cm-layer-mix-rev__visual-text-eyebrow">Elevated</span>
                              <div class="cm-layer-mix-rev__visual-text-title">First Row</div>
                           </div>
                        </div>
                        <div class="cm-layer-mix-rev__box cp-modal-carousel-center__content">
                           <div class="cm-layer-mix-rev__item" tabindex="0">
                              <div class="cm-layer-mix-rev__item-inr">
                                 <div class="js-picture cm-layer-mix-rev__item-img-box">
                                    <img data-media="(min-width: 1024px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-heat-armrest-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The front seat armrest."/>
                                    <img data-media="(min-width: 0px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-heat-armrest-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The front seat armrest."/>
                                 </div>
                                 <div class="cm-layer-mix-rev__item-txt-box">
                                    <span class="cm-layer-mix-rev__item-tit">Heated &amp; Sanitizing Front Console Armrest</span>
                                    <span class="cm-layer-mix-rev__item-desc">is connected to the seat warmer, making it easy to turn on warmth and comfort on cold days. Inside the front console armrest, built-in UV-C LED lamps sterilize items while driving.</span>
                                 </div>
                              </div>
                           </div>
                           <div class="cm-layer-mix-rev__item" tabindex="0">
                              <div class="cm-layer-mix-rev__item-inr">
                                 <div class="js-picture cm-layer-mix-rev__item-img-box">
                                    <img data-media="(min-width: 1024px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-ergo-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="Parts of the driver and passenger seats are visible."/>
                                    <img data-media="(min-width: 0px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-ergo-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="Parts of the driver and passenger seats are visible."/>
                                 </div>
                                 <div class="cm-layer-mix-rev__item-txt-box">
                                    <span class="cm-layer-mix-rev__item-tit">Front Ergo Motion Seat (AGR)</span>
                                    <span class="cm-layer-mix-rev__item-desc">is recognized by Germany’s Aktion Gesunder Rucken e.V. for its ergonomic design. It helps with comfort and posture to reduce driving fatigue, and enhanced side support is provided to match driving mode or speed.
                                    </span>
                                 </div>
                              </div>
                           </div>
                           <div class="cm-layer-mix-rev__item" tabindex="0">
                              <div class="cm-layer-mix-rev__item-inr">
                                 <div class="js-picture cm-layer-mix-rev__item-img-box">
                                    <img data-media="(min-width: 1024px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-mood-curtor-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The display with Mood Curator running."/>
                                    <img data-media="(min-width: 0px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-mood-curtor-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The display with Mood Curator running."/>
                                 </div>
                                 <div class="cm-layer-mix-rev__item-txt-box">
                                    <span class="cm-layer-mix-rev__item-tit">Mood Curator</span>
                                    <span class="cm-layer-mix-rev__item-desc">has 4 modes — Vitality, Delight, Care, and Comfort — so passengers can customize their ride with the scent they'd like to enjoy.</span>
                                    <div class="cm-layer-mix-rev__item-disc">* The image shown is for reference only.</div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="swiper-button-prev cm-layer-mix-rev__arrow cm-layer-mix-rev__arrow--prev"></div>
                        <div class="swiper-button-next cm-layer-mix-rev__arrow cm-layer-mix-rev__arrow--next"></div>
                     </div>
                  </div>
                  <div class="cm-layer-mix-rev__close-wrap">
                     <button type="button" class="js-layer-closer">
                     <span class="blind">Close popup</span>
                     </button>
                  </div>
               </div>
            </div>
         </div>
         <!-- 팝업앞부분 -->
         <!-- 팝업뒤에부분 -->
         <div class="cm-layer cm-layer-mix-rev cp-modal-carousel-center" id="modal-back-seats-p21753878914724f0f71b80-3f92-497f-8174-1bdda0a642a2-1" tabindex="0">
            <span class="cm-layer__dimmed"></span>
            <div class="cm-layer__body">
               <div class="cm-layer__wrapper" role="dialog">
                  <div class="cm-layer__content cp-modal-carousel-center__container">
                     <div class="cm-layer-mix-rev__wrap">
                        <div class="cm-layer-mix-rev__visual">
                           <div class="cm-layer-mix-rev__visual-img cp-modal-carousel-center__visual">
                              <img src="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-electronic-small.jpg" alt=""/>
                           </div>
                           <div class="cm-layer-mix-rev__visual-text">
                              <span class="cm-layer-mix-rev__visual-text-eyebrow">Elevated</span>
                              <div class="cm-layer-mix-rev__visual-text-title">Second Row</div>
                           </div>
                        </div>
                        <div class="cm-layer-mix-rev__box cp-modal-carousel-center__content">
                           <div class="cm-layer-mix-rev__item" tabindex="0">
                              <div class="cm-layer-mix-rev__item-inr">
                                 <div class="js-picture cm-layer-mix-rev__item-img-box">
                                    <img data-media="(min-width: 1024px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-electronic-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The second row of seats is visible from the side."/>
                                    <img data-media="(min-width: 0px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-electronic-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The second row of seats is visible from the side."/>
                                 </div>
                                 <div class="cm-layer-mix-rev__item-txt-box">
                                    <span class="cm-layer-mix-rev__item-tit">2nd Row Electronic And Ventilation Seat</span>
                                    <span class="cm-layer-mix-rev__item-desc">can recline, slide, and tilt for custom comfort. Ventilation can also be controlled for the ideal temperature during the trip. The second row can also be conveniently controlled by the driver through the infotainment system.</span>
                                    <div class="cm-layer-mix-rev__item-disc"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="cm-layer-mix-rev__item" tabindex="0">
                              <div class="cm-layer-mix-rev__item-inr">
                                 <div class="js-picture cm-layer-mix-rev__item-img-box">
                                    <img data-media="(min-width: 1024px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-second-row-system-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The 14.6-inch display in the back seat."/>
                                    <img data-media="(min-width: 0px)" data-srcset="/images/GV80_COUPE/Elevated/genesis-ww-coupe-modal-carousel-second-row-system-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The 14.6-inch display in the back seat."/>
                                 </div>
                                 <div class="cm-layer-mix-rev__item-txt-box">
                                    <span class="cm-layer-mix-rev__item-tit">2nd Row Smart Entertainment System </span>
                                    <span class="cm-layer-mix-rev__item-desc">features separate monitors to help keep the second-row passengers engaged on their journey. Each 14.6” display can access streaming platforms and supports Bluetooth to easily connect to headphones.</span>
                                    <div class="cm-layer-mix-rev__item-disc">* The 2nd Row Smart Entertainment System is a selectable option.<br /> * Availability of streaming services may vary from illustrated.<br /> * To access streaming services, a separate paid subscription is required within the account of each content platform.</div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="swiper-button-prev cm-layer-mix-rev__arrow cm-layer-mix-rev__arrow--prev"></div>
                        <div class="swiper-button-next cm-layer-mix-rev__arrow cm-layer-mix-rev__arrow--next"></div>
                     </div>
                  </div>
                  <div class="cm-layer-mix-rev__close-wrap">
                     <button type="button" class="js-layer-closer">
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
