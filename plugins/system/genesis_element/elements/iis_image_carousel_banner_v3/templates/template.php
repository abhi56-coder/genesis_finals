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

<div class="image-carousel-banner-v3 parbase">

   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">

      <section class="cp-image-carousel-banner-v3" data-component-id="p21753084487321b49acd22-7afe-4a44-b41a-bca39de7c8fa-1">

         <div class="cp-image-carousel-banner-v3__inner">

            <div class="cp-image-carousel-banner-v3__top">

               <h2 class="cm-section-title__title">

                  <span class="is-mo"><?php echo $props['title']; ?></span>

                  <span class="is-pc"><?php echo $props['title']; ?></span>

               </h2>

            </div>

            <div class="cp-image-carousel-banner-v3__swiper-wrap">

               <div class="cp-image-carousel-banner-v3__swiper-box">

                  <div class="cp-image-carousel-banner-v3__swiper ">

                     <ul class="cp-image-carousel-banner-v3__swiper-list swiper-wrapper">

                       <?php foreach ($children as $i => $child) :
                          $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                        ?>  

                        <li class="swiper-slide" tabindex="0">

                           <div class="cp-image-carousel-banner-v3__swiper-img js-picture">

                              <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall; ?>" src="" alt="<?php echo $child->props['image_alt']; ?>"/>

                              <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image']; ?>" src="" alt="<?php echo $child->props['image_alt']; ?>"/>

                           </div>

                           <div class="cp-image-carousel-banner-v3__swiper-txt">

                              <div class="cp-image-carousel-banner-v3__swiper-eyebrow">

                                 <span class="is-mo"><?php echo $child->props['meta']; ?></span>

                                 <span class="is-pc"><?php echo $child->props['meta']; ?></span>

                              </div>

                              <h3 class="cp-image-carousel-banner-v3__swiper-title">

                                 <span class="is-mo"><?php echo $child->props['title']; ?></span>

                                 <span class="is-pc"><?php echo $child->props['title']; ?></span>

                              </h3>

                           </div>

                           <div class="cp-image-carousel-banner-v3__swiper-btn">

                              <button type="button" class="anchor-swiper-btn" aria-label="아래로 가기" data-move-cp="<?php echo $child->props['section_id'] ?>" event-name="pip_content" data-model="GV60" data-link-text="<?php echo $child->props['content']; ?>" data-link-area="<?php echo $child->props['section_link'] ?>" data-content-info="<?php echo $props['title']; ?>">

                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">

                                    <path d="M14.8335 2.34749L14.8335 15.2672L2.68505 15.2673M1.16651 0.732496L14.3996 14.8058" stroke="white" stroke-width="2"/>

                                 </svg>

                              </button>

                           </div>

                        </li>

                      <?php endforeach; ?>

                     </ul>

                  </div>

               </div>

               <div class="cp-image-carousel-banner-v3__swiper-navigation">

                  <div class="cp-image-carousel-banner-v3__swiper-navigation-prev">

                     <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">

                        <path d="M48 24L32 40L48 56" stroke="white" stroke-width="2"/>

                     </svg>

                  </div>

                  <div class="cp-image-carousel-banner-v3__swiper-navigation-next">

                     <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">

                        <path d="M32 24L48 40L32 56" stroke="white" stroke-width="2"/>

                     </svg>

                  </div>

               </div>

               <div class="cp-image-carousel-banner-v3__swiper-pagination"></div>

            </div>

         </div>

      </section>

   </div>

</div>

<?= $el->end() ?>

