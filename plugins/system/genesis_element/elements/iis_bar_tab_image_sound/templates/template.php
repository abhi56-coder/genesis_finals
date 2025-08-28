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
<div class="bar-tab-image-and-sound parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-bar-tab-image-sound" data-component-id="p21752839276123c5d05353-b9b1-4c67-beb3-564a00ed426d-1">
         <div class="cm-gallery-tab">
            <div class="cm-gallery-tab__visual-wrap type-3">
               <?php foreach ($children as $i => $child) : 
                     $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                  ?>  
               <div class="cm-gallery-tab__visual" role="tabpanel" aria-hidden="true">
                  <div class="cm-gallery-tab__image js-picture">
                    
                     <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                     <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                  </div>
               </div>
               <?php endforeach; ?>
            </div>
            <div class="cp-bar-tab-image-sound__tab-gradient"></div>
            <div class="cp-bar-tab-image-sound__contents">
               <div class="cp-bar-tab-image-sound__headline cm-section-title">
                  <h1 class="cm-section-title__title">
                     <div class="is-mo"><?php echo $props['title'] ?></div>
                     <div class="is-pc"><?php echo $props['title'] ?></div>
                  </h1>
               </div>
               <div class="cm-gallery-tab__box-wrap">
                  <div class="cm-gallery-tab__box">
                     <div class="cm-gallery-tab__list">
                        <div class="cm-gallery-tab__btn-wrap" role="tablist">
                            <?php foreach ($children as $i => $child) : ?>      
                            <button id="bar-tab-image-sound-tab-p21752839276123c5d05353-b9b1-4c67-beb3-564a00ed426d-1-<?php echo $i ?>" aria-controls="bar-tab-image-sound-panel-p21752839276123c5d05353-b9b1-4c67-beb3-564a00ed426d-1-<?php echo $i ?>" type="button" class="cm-gallery-tab__btn" role="tab" aria-selected="false" data-gradient-type="B" data-gradient-color="#8D444D">
                                    <span>
                                        <label class="is-mo"><?php echo $child->props['tab_title'] ?></label>
                                        <label class="is-pc"><?php echo $child->props['tab_title'] ?></label>
                                    </span>
                            </button>
                            <?php endforeach; ?>   
                        </div>
                     </div>
                     <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--prev" aria-label="previous" tabindex="-1"><span class="blind">PREVIOUS</span></button>
                     <button type="button" class="cm-gallery-tab__arrow cm-gallery-tab__arrow--next" aria-label="next" tabindex="-1"><span class="blind">NEXT</span></button>
                     <div class="cm-gallery-tab__panels">
                       <?php foreach ($children as $i => $child) : ?>       
                        <div id="bar-tab-image-sound-panel-p21752839276123c5d05353-b9b1-4c67-beb3-564a00ed426d-1-<?php echo $i ?>" aria-labelledby="bar-tab-image-sound-tab-p21752839276123c5d05353-b9b1-4c67-beb3-564a00ed426d-1-<?php echo $i ?>" class="cm-gallery-tab__panel" role="tabpanel" aria-hidden="true">
                           <div class="cp-bar-tab-image-sound__text">
                              <p class="cm-gallery-tab__panel-text is-mo">
                                 <?php echo $child->props['content'] ?>
                              </p>
                              <p class="cm-gallery-tab__panel-text is-pc">
                                 <?php echo $child->props['content'] ?>
                              </p>
                           </div>
                           <audio preload="none" class="cp-bar-tab-image-sound__audio-source">
                              <source src="<?php echo $child->props['audio_source'] ?>" type="audio/ogg"/>
                           </audio>
                           <div class="cp-bar-tab-image-sound__audio-disclaimer">
                              <div class="is-mo"><?php echo $child->props['disclaimer'] ?></div>
                              <div class="is-pc"><?php echo $child->props['disclaimer'] ?></div>
                           </div>
                        </div>
                    <?php endforeach; ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="cp-bar-tab-image-sound__hidden">
            <button type="button" class="cp-bar-tab-image-sound__audio-btn">
               <svg class="cp-bar-tab-image-sound__audio-btn--default" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                  <path d="M4 11.2727V10C4 6.68629 6.68629 4 10 4C13.3137 4 16 6.68629 16 10V11.2727M4 11.2727V16H6.90909V11.2727H4ZM16 11.2727V16H13.0909V11.2727H16Z" stroke="white" stroke-width="1.2" stroke-linecap="square" stroke-linejoin="round"/>
               </svg>
               <svg class="cp-bar-tab-image-sound__audio-btn--icon0" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                  <path d="M6.90909 4V16M4 8.36364V11.6364M10 6.90909V13.0909M13.0909 5.45455V14.5455M16 8.36364V11.6364" stroke="white" stroke-linecap="square"/>
               </svg>
               <svg class="cp-bar-tab-image-sound__audio-btn--icon1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                  <path d="M6.90909 7V10V13M4 5.45455V14.5455M10 3V17M13.0909 7V13M16 5.45455V14.5455" stroke="white" stroke-linecap="square"/>
               </svg>
            </button>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
