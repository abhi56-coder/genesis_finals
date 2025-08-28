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
<div class="image-carousel-banner-v2 parbase">
   <div id="Key Highlight" class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-image-carousel-banner-v2" data-component-id="p2175308439922173764b87-ca7e-4b99-82ca-81b680075aee-1" tabindex="0">
         <div class="cp-image-carousel-banner-v2__inner">
            <div class="cp-image-carousel-banner-v2__top">
               <div class="cp-image-carousel-banner-v2__top-title">
                  <span class="is-mo"><?php echo $props['title']; ?></span>
                  <span class="is-pc"><?php echo $props['title']; ?></span>
               </div>
            </div>
            <div class="cp-image-carousel-banner-v2__banner">
               <ul class="cp-image-carousel-banner-v2__banner-list">
                 <?php foreach ($children as $i => $child) : ?>   
                  <li data-link-name="<?php echo $props['link_name']; ?>" data-link-text="<?php echo $child->props['content']; ?>" data-link-area="<?php echo $child->props['section_link'] ?>" event-name="electrified_gv70_cta">
                     <div class="cp-image-carousel-banner-v2__banner-img js-picture">
                        <img data-media="(max-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['small_image']; ?>" src="" alt="<?php echo $child->props['image_alt']; ?>"/>
                        <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image']; ?>" src="" alt="<?php echo $child->props['image_alt']; ?>"/>
                     </div>
                     <div class="cp-image-carousel-banner-v2__banner-txt">
                        <div class="cp-image-carousel-banner-v2__banner-title">
                           <span class="is-mo"><?php echo $child->props['meta']; ?></span>
                           <span class="is-pc"><?php echo $child->props['meta']; ?></span>
                        </div>
                        <div class="cp-image-carousel-banner-v2__banner-desc">
                           <span class="is-mo"><?php echo $child->props['title']; ?></span>
                           <span class="is-pc"><?php echo $child->props['title']; ?></span>
                        </div>
                     </div>
                     <div class="cp-image-carousel-banner-v2__banner-btn">
                        <button type="button" class="anchor-banner-btn" data-move-cp="<?php echo $child->props['section_id'] ?>">
                           <span class="blind">아래로 가기 버튼</span>
                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                              <path d="M8 18.5H18V8.5M6 6.5L17.5 18" stroke="white" stroke-width="2"/>
                           </svg>
                        </button>
                     </div>
                  </li>
                <?php endforeach; ?>
               </ul>
            </div>
         </div>
         <div class="cp-image-carousel-banner-v2__dimmed"></div>
      </section>
      <div id="modal-with-spec-p2175308439922173764b87-ca7e-4b99-82ca-81b680075aee-1-2" class="cp-modal-with-spec" tabindex="0">
         <input type="hidden" class="cp-modal-with-spec__param" name="mdelCd" value="JV4B"/>
         <input type="hidden" class="cp-modal-with-spec__param" name="modelName" value="GV70 EV"/>
         <input type="hidden" class="cp-modal-with-spec__param" name="langCd" value="en-KR"/>
         <div class="cp-modal-with-spec__dimmed"></div>
         <div class="cp-modal-with-spec__wrapper" role="dialog">
            <div class="cp-modal-with-spec__inner">
               <div class="cp-modal-with-spec__body">
                  <div class="cp-modal-with-spec__head">
                     <div class="cp-modal-with-spec__title">
                        Detailed Specs
                     </div>
                  </div>
                  <div class="cp-modal-with-spec__media">
                     <div class="cp-modal-with-spec__media-cover swiper-container">
                        <div class="cp-modal-with-spec__grid swiper-wrapper">
                           <div class="cp-modal-with-spec__item swiper-slide">
                              <div class="js-picture cp-modal-with-spec__item-cover">
                                 <img data-media="(max-width: 1023px)" data-srcset="" src="" alt="The front view of the Electrified GV70 is visible."/>
                                 <img data-media="(min-width: 1024px)" data-srcset="" src="" alt="The front view of the Electrified GV70 is visible."/>
                              </div>
                           </div>
                           <div class="cp-modal-with-spec__item swiper-slide">
                              <div class="js-picture cp-modal-with-spec__item-cover">
                                 <img data-media="(max-width: 1023px)" data-srcset="" src="" alt="The side view of the Electrified GV70 is shown."/>
                                 <img data-media="(min-width: 1024px)" data-srcset="" src="" alt="The side view of the Electrified GV70 is shown."/>
                              </div>
                           </div>
                           <div class="cp-modal-with-spec__item swiper-slide">
                              <div class="js-picture cp-modal-with-spec__item-cover">
                                 <img data-media="(max-width: 1023px)" data-srcset="" src="" alt="The rear of the Electrified GV70 is shown."/>
                                 <img data-media="(min-width: 1024px)" data-srcset="" src="" alt="The rear of the Electrified GV70 is shown."/>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="cp-modal-with-spec__media-guide">
                        unit : mm
                     </div>
                     <div class="cp-modal-with-spec__pagination"></div>
                  </div>
                  <div class="cp-modal-with-spec__contents">
                     <ul class="cp-modal-with-spec__tabs">
                     </ul>
                     <ul class="cp-modal-with-spec__accordian">
                     </ul>
                  </div>
               </div>
               <div class="cp-modal-with-spec__close-wrap">
                  <button type="button">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?= $el->end() ?>
