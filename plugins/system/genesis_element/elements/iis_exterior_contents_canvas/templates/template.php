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
<div class="exterior-contents-canvas parbase">
   <div>
      <section class="cp-exterior-contents-canvas">
         <div class="cp-exterior-contents-canvas__anchor" data-page-navi-anchor-con="Exterior" aria-labelledby="Exterior" tabindex="0"></div>
         <div class="cp-exterior-contents-canvas__inner">
            <div class="cp-exterior-contents-canvas__intro">
               <div class="cp-exterior-contents-canvas__headline cm-section-title" tabindex="0">
                  <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                  <h2 class="cm-section-title__title is-mo">
                    <?php echo $props['title'] ?>
                  </h2>
                  <h2 class="cm-section-title__title is-pc">
                     <?php echo $props['title'] ?>
                  </h2>
               </div>
            </div>
            <div class="cp-exterior-contents-canvas__canvas-wrap">
               <div class="cp-exterior-contents-canvas__request">
                  <div class="cp-exterior-contents-canvas__frames js-picture">
                     <?php 
                        $images = glob(JPATH_ROOT.$props['360_images_path']."/*.{jpg,png,gif}", GLOB_BRACE); 
                        $rootPath = str_replace('\\', '/', JPATH_ROOT);
                     foreach($images as $image): 
                              $relativePath = str_replace($rootPath, '', str_replace('\\', '/', $image)); 
                     ?>
                     <div class="cp-exterior-contents-canvas__frames-img" data-media="(min-width: 1024px)" data-srcset="<?php echo $relativePath ?>" alt="Storr Green GV80 rotates 360 degrees counterclockwise."></div>
                     <?php endforeach; ?>
                  </div>
                  <div class="cp-exterior-contents-canvas__frames js-picture">
                     <?php 
                        $images = glob(JPATH_ROOT.$props['360_images_path']."/*.{jpg,png,gif}", GLOB_BRACE); 
                        $rootPath = str_replace('\\', '/', JPATH_ROOT);
                     foreach($images as $image): 
                              $relativePath = str_replace($rootPath, '', str_replace('\\', '/', $image)); 
                     ?>
                     <div class="cp-exterior-contents-canvas__frames-img-mo" data-media="(min-width: 1024px)" data-srcset="<?php echo $relativePath ?>" alt="Storr Green GV80 rotates 360 degrees counterclockwise."></div>
                     <?php endforeach; ?>
                  </div>
                  <canvas class="cp-exterior-contents-canvas__canvas">
                     Storr Green GV80 rotates 360 degrees counterclockwise.
                  </canvas>
               </div>
            </div>
            <div class="cp-exterior-contents-canvas__dim" aria-hidden="true"></div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
