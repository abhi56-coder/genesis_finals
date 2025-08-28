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
  
$imageIntroSmall = str_replace('-large.', '-small.', $props['intro_image1']);
$imageIntro2Small = str_replace('-large.', '-small.', $props['intro_image2']);
?>

<?= $el($props, $attrs) ?>
<div class="engine-performance-with-list parbase">
   <div>
      <section class="cp-engine-performance-with-list">
         <div class="cp-engine-performance-with-list__inner">
            <div class="cp-engine-performance-with-list__typo" data-zoomin-pos="0.5015625,0.486111" data-zoomin-pos-mo="0.5,0.4" data-typo-url="<?php echo URI::root().$props['intro_image1'] ?>" data-typo-url-mo="<?php echo URI::root().$props['image'] ?>" style="">
               <img src="<?php echo URI::root().$imageIntroSmall ?>" alt=""/>
            </div>
            <div class="cp-engine-performance-with-list__image-wrap">
               <div class="js-picture">
                  <img class="cp-engine-performance-with-list__image cp-engine-performance-with-list__image--mo" tabindex="0" data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$props['intro_image2'] ?>" src="" alt=""/>
                  <img class="cp-engine-performance-with-list__image cp-engine-performance-with-list__image--pc" tabindex="0" data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$imageIntro2Small ?>" src="" alt=""/>
               </div>
            </div>
            <div class="cp-engine-performance-with-list__cover"></div>
            <div class="cp-engine-performance-with-list__dimmed"></div>
         </div>
         <div class="cp-engine-performance-with-list__desc">
            <p class="cp-engine-performance-with-list__info-wrap" tabindex="0"><?php echo $props['description'] ?></p>
            <div class="cp-engine-performance-with-list__text-wrap cp-engine-performance-with-list__tab" tabindex="0">
               <div class="cp-engine-performance-with-list__text-inr">
                  <div class="cm-gallery-tab">
                     <div class="cm-gallery-tab__box-wrap">
                        <div class="cm-gallery-tab__box">
                           <div class="cm-gallery-tab__list">
                              <div class="cm-gallery-tab__btn-wrap" role="tablist">
                                 <?php foreach ($children as $i => $child) : ?>
                                    <button type="button" id="engine-tab-<?php echo $i + 1 ?>" class="cm-gallery-tab__btn" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false' ?>" aria-controls="engine-panel-<?php echo $i + 1 ?>">
                                       <span><?php echo $child->props['tab_title'] ?></span>
                                    </button>
                                 <?php endforeach; ?>
                              </div>
                           </div>
                           <div class="cm-gallery-tab__panels">
                              <?php foreach ($children as $i => $child) : ?> 
                              <div id="engine-panel-<?php echo $i + 1 ?>" class="cm-gallery-tab__panel <?php echo $i === 0 ? 'active' : '' ?>" role="tabpanel" aria-labelledby="engine-tab-<?php echo $i + 1 ?>" aria-hidden="<?php echo $i === 0 ? 'false' : 'true' ?>">
                                 <p class="cm-gallery-tab__panel-text"><?php echo $child->props['content'] ?></p>
                                 <div class="cp-engine-performance-with-list__sub-wrap-group">
                                    <div class="cp-engine-performance-with-list__sub-wrap">
                                       <div class="cp-engine-performance-with-list__sub"><?php echo $child->props['spec_details_1_name'] ?></div>
                                       <div class="cp-engine-performance-with-list__text">
                                         <?php echo $child->props['spec_details_1_unit'] ?>
                                       </div>
                                       <div class="cp-engine-performance-with-list__sub sub-num"><?php echo $child->props['spec_details_1_value'] ?></div>
                                    </div>
                                    <div class="cp-engine-performance-with-list__sub-wrap">
                                       <div class="cp-engine-performance-with-list__sub"><?php echo $child->props['spec_details_2_name'] ?></div>
                                       <div class="cp-engine-performance-with-list__text">
                                          <?php echo $child->props['spec_details_2_unit'] ?>
                                       </div>
                                       <div class="cp-engine-performance-with-list__sub sub-num"><?php echo $child->props['spec_details_2_value'] ?></div>
                                    </div>
                                 </div>
                              </div>
                              <?php endforeach; ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
