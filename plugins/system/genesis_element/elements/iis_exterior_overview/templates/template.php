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
<div class="exterior-overview parbase">
   <div>
      <section class="cp-exterior-overview" data-page-navi-anchor-con="Exterior" aria-labelledby="Exterior">
         <div class="cp-exterior-overview__inner">
            <div class="cp-exterior-overview__headline-wrap">
                <div class="cp-exterior-overview__headline cm-section-title cm-section-title--white" tabindex="0">
                  <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                  <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                  <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
               </div>
            </div>
            <div class="cp-exterior-overview__intro">
            <?php foreach($children as $key=>$child): 
                 
                 $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
            ?>    
               <div class="cp-exterior-overview__item">
                  <div class="cp-exterior-overview__item-wrap">
                     <div class="js-picture cp-exterior-overview__intro-img" <?php if($key!==0){ ?>data-transform-origin="left center" <?php } ?>>
                        <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="The side of Mauna Red GV80 Coupe."/>
                        <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt="The side of Mauna Red GV80 Coupe."/>
                     </div>
                     <div class="cp-exterior-overview__text-wrap">
                        <div class="cp-exterior-overview__text-inner cp-exterior-overview__text-left">
                            <?php for($i=1;$i<=4;$i++){ ?>
                           <div class="cp-exterior-overview__text <?php if($key==0){ ?> cp-exterior-overview__text--left  <?php } ?>" tabindex="0">
                              <span class="cp-exterior-overview__title">
                              <span class="is-mo"><?php echo $child->props['overview_' . $i . '_title'] ?></span>
                              <span class="is-pc"><?php echo $child->props['overview_' . $i . '_title'] ?></span>
                              </span>
                              <span class="cp-exterior-overview__desc"><?php echo $child->props['overview_' . $i . '_description'] ?></span>
                           </div>
                          <?php } ?>
                        </div>
                     </div>
                  </div>
                  <div class="cp-exterior-overview__item--dim" aria-hidden="true"></div>
               </div>
              <?php endforeach; ?>
              
            </div>
         </div>
      </section>
   </div>
</div>

<?= $el->end() ?>
