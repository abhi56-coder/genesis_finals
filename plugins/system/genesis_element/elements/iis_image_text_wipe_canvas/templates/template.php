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

<div class="image-text-wipe-option parbase">
   <div>
      <section class="cp-image-text-wipe-option" tabindex="0" xmlns="http://www.w3.org/1999/html">
         <div class="cp-image-text-wipe-option__inner">
            <?php foreach ($children as $i => $child) :  
                $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
               ?>
            <div class="cp-image-text-wipe-option__box" tabindex="0">
               <div class="js-picture cp-image-text-wipe-option__img-box">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="The Obsidian Black Mono-tone GV80 Coupe interior."/>
                  <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt="The Obsidian Black Mono-tone GV80 Coupe interior."/>
               </div>
               <div class="cp-image-text-wipe-option__txt-wrap">
                  <div class="cp-image-text-wipe-option__txt-box">
                     <strong class="cp-image-text-wipe-option__tit"><?php echo $child->props['title'] ?></strong>
                     <p class="cp-image-text-wipe-option__desc">
                        * Images are for illustrative purposes only, and colors may appear differently due to the display and resolution.<sup>1</sup>
                     </p>
                  </div>
               </div>
            </div>
            <?php endforeach; ?>
       
                    <div class="cp-image-text-wipe-option__canvas-wrap cp-image-text-wipe-option__box" tabindex="0">
                       <div class="cp-image-text-wipe-option__request">
                          <div class="cp-image-text-wipe-option__frames js-picture">
                             <?php 
                                $images = glob(JPATH_ROOT.$props['360_images_path']."/*.{jpg,png,gif}", GLOB_BRACE); 
                                $rootPath = str_replace('\\', '/', JPATH_ROOT);
                             foreach($images as $image): 
                                      $relativePath = str_replace($rootPath, '', str_replace('\\', '/', $image)); 
                             ?>
                             <div class="cp-image-text-wipe-option__frames-img" data-media="(min-width: 1024px)" data-srcset="<?php echo $relativePath ?>" alt="The perspective moves back from the front seat to the trunk, showing the spacious storage space."></div>
                             <?php endforeach; ?>
                          </div>
                         <?php /* <div class="cp-image-text-wipe-option__frames js-picture">
                                <?php 
                                    // Reuse the same images for the mobile frames
                                    foreach($images as $image): 
                                        $relativePath = str_replace($rootPath, '', str_replace('\\', '/', $image));
                                ?>            
                             <div class="cp-image-text-wipe-option__frames-img-mo" data-media="(min-width: 1024px)" data-srcset="<?php echo $relativePath ?>" alt="The perspective moves back from the front seat to the trunk, showing the spacious storage space."></div>
                                <?php endforeach; ?>  
                          </div>*/?>
                          <canvas class="cp-image-text-wipe-option__canvas">
                             <div class="sr-only">The perspective moves back from the front seat to the trunk, showing the spacious storage space.</div>
                          </canvas>
                       </div>
                    </div>
                   
                    
         </div>
         <div class="cp-image-text-wipe-option__intro">
            <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
            <div class="cp-image-text-wipe-option__headline-wrap">
               <div class="cp-image-text-wipe-option__headline cm-section-title" tabindex="0">
                  <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                  <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
               </div>
               <div class="cp-image-text-wipe-option__desc" tabindex="0">
                  <div class="cm-section-desc">
                     <p class="cm-section-desc__text"><?php echo $props['description'] ?></p>
                  </div>
               </div>
            </div>
            <div class="cp-image-text-wipe-option__btn-wrap">
            </div>
            <!-- 협업 요청으로 인한 주석 처리
               -->
         </div>
      </section>
      <!-- 모달 -->
      <div class="cm-layer cm-layer-mix cm-layer-mix--default cp-modal-storage-gv70" id="modal-storage-image-text-tab-p217538641404273b79498e-66fc-462b-96bd-a93c40f6f331-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cp-modal-storage-gv70__wrap">
                     <div class="cp-modal-storage-gv70__box">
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
