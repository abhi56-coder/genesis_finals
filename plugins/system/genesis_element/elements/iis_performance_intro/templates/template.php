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
<div class="performance-intro parbase">
   <div class="    type-light">
      <section class="cp-performance-intro" data-page-navi-anchor-con="Storage" aria-labelledby="Storage" tabindex="0">
         <div class="cp-performance-intro__inner">
            <div class="cp-performance-intro__text">
               <div class="cp-performance-intro__headline cm-section-title">
                  <span class="cm-section-title__subtitle">Storage</span>
                  <h2 class="cm-section-title__title is-mo">INFINITE DYNAMISM, ENDLESS POSSIBILITIES.</h2>
                  <h2 class="cm-section-title__title is-pc">INFINITE DYNAMISM, ENDLESS <br />POSSIBILITIES.</h2>
               </div>
               <div class="cp-performance-intro__desc cm-section-desc is-pc">
                  <p class="cm-section-desc__text">GV70 delivers ample storage without sacrificing sleekness. The rear trunk holds up to 542L of gear — enough room to fit four golf caddie bags and 2 pieces of weekend luggage. Fold down the back row to triple the trunk size to a massive 1,678L.</p>
               </div>
            </div>
            <div class="js-picture cp-performance-intro__img-wrap cp-performance-intro__video-wrap">
               <video class="cp-performance-intro__video is-pc" muted playsinline>
                  <source src="/images/GV70/storage/genesis-kr-gv70-facelift-storage-overview-trunk-large.mp4" type="video/mp4" aria-label="우유니 화이트 색상의 GV70 차량의 후면부가 보이고, 트렁크가 열리고 있습니다. "/>
               </video>
               <video class="cp-performance-intro__video is-mo" muted playsinline>
                  <source src="/images/GV70/storage/genesis-kr-gv70-facelift-storage-overview-trunk-small.mp4" type="video/mp4" aria-label="우유니 화이트 색상의 GV70 차량의 후면부가 보이고, 트렁크가 열리고 있습니다. "/>
               </video>
               <div class="cp-performance-intro__replay">
                  <button class="cm-replay-btn cm-replay-btn--white">Replay</button>
               </div>
            </div>
            <div class="cp-performance-intro__desc-wrap">
               <div class="cp-performance-intro__desc cm-section-desc is-mo">
                  <p class="cm-section-desc__text">GV70 delivers ample storage without sacrificing sleekness. The rear trunk holds up to 542L of gear — enough room to fit four golf caddie bags and 2 pieces of weekend luggage. Fold down the back row to triple the trunk size to a massive 1,678L.</p>
               </div>
            </div>
            <!--타입 2번째 버튼-->
            <div class="cp-performance-intro__btn-wrap">
               <button type="button" class="js-layer-opener cp-performance-intro__btn type-white" aria-haspopup="dialog" data-layer-target="#secondpop-p217531740584408bad6aa1-b022-4055-88f1-06cefe6dc9ee-1">
               <span class="cp-performance-intro__btn-inner is-mo">
               <span class="cp-performance-intro__btn-name">See Dimensions</span>
               <span class="cp-performance-intro__btn-name" aria-hidden="true">See Dimensions</span>
               </span>
               <span class="cp-performance-intro__btn-inner is-pc">
               <span class="cp-performance-intro__btn-name">See Dimensions</span>
               <span class="cp-performance-intro__btn-name" aria-hidden="true">See Dimensions</span>
               </span>
               </button>
            </div>
         </div>
      </section>
      <!-- 모달 2-->
      <div class="cm-layer cm-layer-mix cm-layer-mix--default cp-modal-storage-gv70" id="secondpop-p217531740584408bad6aa1-b022-4055-88f1-06cefe6dc9ee-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cp-modal-storage-gv70__wrap">
                     <div class="cp-modal-storage-gv70__box">
                        <div class="cp-modal-storage-gv70__item">
                           <div class="cp-modal-storage-gv70__info-box">
                              <div class="cp-modal-storage-gv70__info-inr">
                                 <div class="cp-modal-storage-gv70__info-num"><span>1</span></div>
                                 <strong class="cp-modal-storage-gv70__info-tit">Length</strong>
                                 <span class="cp-modal-storage-gv70__info-txt">920<span>mm</span></span>
                              </div>
                              <div class="cp-modal-storage-gv70__info-inr">
                                 <div class="cp-modal-storage-gv70__info-num"><span>2</span></div>
                                 <strong class="cp-modal-storage-gv70__info-tit">Width</strong>
                                 <span class="cp-modal-storage-gv70__info-txt">1,330<span>mm</span></span>
                              </div>
                              <div class="cp-modal-storage-gv70__info-inr">
                                 <div class="cp-modal-storage-gv70__info-num"><span>3</span></div>
                                 <strong class="cp-modal-storage-gv70__info-tit">Full flat length </strong>
                                 <span class="cp-modal-storage-gv70__info-txt">1,570<span>mm</span></span>
                              </div>
                              <div class="cp-modal-storage-gv70__info-inr">
                                 <div class="cp-modal-storage-gv70__info-num"><span>4</span></div>
                                 <strong class="cp-modal-storage-gv70__info-tit">Interior width </strong>
                                 <span class="cp-modal-storage-gv70__info-txt">1,010<span>mm</span></span>
                              </div>
                           </div>
                           <div class="js-picture cp-modal-storage-gv70__img-box">
                              <img data-media="(min-width: 1024px)" data-srcset="/images/GV70/storage/genesis-ww-gv70-facelift-storage-trunk-size-1-large.png" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="This is a top-down view of the GV70 body without the lid."/>
                              <img data-media="(min-width: 0px)" data-srcset="/images/GV70/storage/genesis-ww-gv70-facelift-storage-trunk-size-1-small.png" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="This is a top-down view of the GV70 body without the lid."/>
                           </div>
                        </div>
                        <div class="cp-modal-storage-gv70__item">
                           <div class="cp-modal-storage-gv70__info-box">
                              <div class="cp-modal-storage-gv70__info-inr">
                                 <div class="cp-modal-storage-gv70__info-num"><span>5</span></div>
                                 <strong class="cp-modal-storage-gv70__info-tit">Height</strong>
                                 <span class="cp-modal-storage-gv70__info-txt">580<span>mm</span></span>
                              </div>
                              <div class="cp-modal-storage-gv70__info-inr">
                                 <div class="cp-modal-storage-gv70__info-num"><span>6</span></div>
                                 <strong class="cp-modal-storage-gv70__info-tit">Load capcacity</strong>
                                 <span class="cp-modal-storage-gv70__info-txt">542<span>L</span></span>
                              </div>
                           </div>
                           <div class="js-picture cp-modal-storage-gv70__img-box">
                              <img data-media="(min-width: 1024px)" data-srcset="/images/GV70/storage/genesis-ww-gv70-facelift-storage-trunk-size-2-large.png" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="You can see the GV70 with the trunk door open."/>
                              <img data-media="(min-width: 0px)" data-srcset="/images/GV70/storage/genesis-ww-gv70-facelift-storage-trunk-size-2-small.png" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="You can see the GV70 with the trunk door open."/>
                           </div>
                        </div>
                     </div>
                     <div class="cp-modal-storage-gv70__desc-box">
                        <p class="cp-modal-storage-gv70__desc">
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
      <!-- // 모달 -->
   </div>
</div>
<?= $el->end() ?>
