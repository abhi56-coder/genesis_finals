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
foreach ($children as $item) {

   // Group by glossary if it exists
   if (!empty($item->props['tab_title'])) {
       $key = $item->props['tab_title'];
       
       $grouped[$key][] = $item->props;
   }

}



?>

<?= $el($props, $attrs) ?>
<div class="various-tabs-and-media-area parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-various-tabs-and-media-area" data-component-id="p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1" tabindex="0">
         <div class="cp-various-tabs-and-media-area__inner">
            <div class="cm-gallery-tab cp-various-tabs-and-media-area__tab">
               <div class="cm-gallery-tab__inner">
                                
                  <div class="cp-various-tabs-and-media-area__head">
                     <div class="cp-various-tabs-and-media-area__title">
                        <span class="is-mo"><?php echo $props['title'] ?></span>
                        <span class="is-pc"><?php echo $props['title'] ?></span>
                    </div>
                    <div class="cp-various-tabs-and-media-area__desc">
                        <span class="is-mo"><?php echo $props['description'] ?></span>
                        <span class="is-pc"><?php echo $props['description'] ?></span>
                    </div> 
                  </div>
                  <div class="cm-gallery-tab__box-wrap">
                     <div class="cm-gallery-tab__box">
                        <div class="cm-gallery-tab__list">
                           <div class="cm-gallery-tab__btn-wrap" role="tablist">
                               <?php 
                               $tabKey = 0;
                               foreach($grouped as $key=>$group){ ?>
                                  <button type="button" id="various-tab-btn-<?php echo $tabKey; ?>" class="cm-gallery-tab__btn" role="tab" aria-selected="<?php echo $tabKey==0 ? 'true' : 'false ' ?>" aria-controls="various-panel-tab-<?php echo $tabKey; ?>" event-name="pip_content" data-model="GV60" data-link-text="<?php echo $key ?>" data-link-area="Safety" data-content-info="Technology to Ensure Driver Safety">
                                      <span><label class="is-mo"><?php echo $key ?></label><label class="is-pc"><?php echo $key ?></label></span>
                                  </button>
                            <?php 
                                $tabKey++;
                                } 
                            ?>   
                          
                           </div>
                        </div>
                        <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--prev" aria-label="previous" tabindex="-1"><span class="blind">PREVIOUS</span></button>
                        <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--next" aria-label="next" tabindex="-1"><span class="blind">NEXT</span></button>
                     </div>
                  </div>
                  <div class="cm-gallery-tab__panels">
                    <?php 
                       $tabKey = 0;
                       foreach($grouped as $key=>$group){ 
                    ?>  
                     <div id="various-panel-tab-<?php echo $tabKey; ?>" class="cm-gallery-tab__panel <?php echo $tabKey==0 ? 'active' : '' ?>" role="tabpanel" aria-labelledby="various-tab-btn-<?php echo $tabKey; ?>" aria-hidden="false">
                        <div class="cp-various-tabs-and-media-area__container">
                           <div class="cp-various-tabs-and-media-area__navigation">
                              <button><i></i></button>
                              <button><i></i></button>
                           </div>
                           <div class="cp-various-tabs-and-media-area__body swiper-container">
                              <div class="cp-various-tabs-and-media-area__grid swiper-wrapper">
                            <?php foreach($group as $tabContent){ ?>      
                                 <div class="cp-various-tabs-and-media-area__item swiper-slide" tabindex="0">
                                    <?php if($tabContent['video']): ?> 
                                        <div class="cp-various-tabs-and-media-area__media cp-various-tabs-and-media-area__video">
                                           <div class="cp-various-tabs-and-media-area__video-box is-mo">
                                              <video muted playsinline loop preload="none" aria-label="" poster="">
                                                 <source src="<?php echo URI::root().$tabContent['video'] ?>" type="video/mp4"/>
                                              </video>
                                           </div>
                                           <div class="cp-various-tabs-and-media-area__video-box is-pc">
                                              <video muted playsinline loop preload="none" aria-label="" poster="">
                                                 <source src="<?php echo URI::root().$tabContent['video'] ?>" type="video/mp4"/>
                                              </video>
                                           </div>
                                           <div class="cp-various-tabs-and-media-area__controller">
                                              <button class="cm-replay-btn--toggle cp-various-tabs-and-media-area__toggle-btn">
                                                 <svg class="cp-circle-progressbar" viewBox="0 0 42 42" fill="none">
                                                    <circle class="cp-circle-progressbar__bg" cx="21" cy="21" r="19" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                                                    <circle class="cp-circle-progressbar__time" cx="21" cy="21" r="19" stroke-width="2" stroke="#fff"></circle>
                                                 </svg>
                                              </button>
                                           </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if($tabContent['image']): ?>
                                        <div class="cp-various-tabs-and-media-area__media js-picture">
                                               <?php $imageSmall = str_replace('-large.', '-small.', $tabContent['image']); ?>           
                                            <img class="cp-various-tabs-and-media-area__img-mo" data-media="(max-width: 1024px)" data-srcset="<?php echo URI::root().$imageSmall  ?>" src="" alt=""/>
                                            <img class="cp-various-tabs-and-media-area__img-pc" data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$tabContent['image'] ?>" src="" alt=""/>
                                        </div>
                                    <?php endif; ?>
                                    <div class="cp-various-tabs-and-media-area__desc-wrap">
                                       <div class="cp-various-tabs-and-media-area__desc-inr">
                                          <div class="cp-various-tabs-and-media-area__item-desc">
                                             <span class="is-mo">
                                                <?php echo $tabContent['content'] ?>
                                             </span>
                                             <span class="is-pc">
                                                <?php echo $tabContent['content'] ?>
                                             </span>
                                          </div>
                                          <div class="cp-various-tabs-and-media-area__item-disclaimer">
                                             <span class="is-mo">* Available only with the selection of the Driving Assistance Package II.</span>
                                             <span class="is-pc">* Available only with the selection of the Driving Assistance Package II.</span>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <?php } ?>
                              </div>
                           </div>
                           <div class="cp-various-tabs-and-media-area__pagination"></div>
                        </div>
                     </div>
                    <?php 
                        $tabKey++;
                        } 
                    ?> 
                  </div>
               </div>
            </div>
         </div>
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-0-0" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-0-1" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-0-2" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-0-3" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-1-0" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-1-1" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-1-2" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-1-3" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-2-0" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-2-1" class="cp-modal-carousel-contents-v2" tabindex="0">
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
         <div id="modal-p2175255658409695be90d3-f1da-4935-a348-7bea8d33c3f2-1-2-2" class="cp-modal-carousel-contents-v2" tabindex="0">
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
      </section>
   </div>
</div>


<?= $el->end() ?>
