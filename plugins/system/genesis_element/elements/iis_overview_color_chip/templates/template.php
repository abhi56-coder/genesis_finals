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
<div class="interior-overview-color-chip parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-interior-overview-color-chip" data-component-id="p217528392761404c5f28e3-5b17-4f52-8655-5161e87062b5-1">
         <div class="cp-interior-overview-color-chip__cover">
            <div class="cp-interior-overview-color-chip__inner scroll-none">
               <ul class="cp-interior-overview-color-chip__tab-list" role="tablist">
                <?php foreach ($children as $i => $child) : ?>  
                  <li id="interior-overview-color-chip-p217528392761404c5f28e3-5b17-4f52-8655-5161e87062b5-1-<?php echo  $i ?>" class="cp-interior-overview-color-chip__tab" role="tab" aria-controls="" aria-selected="true" data-color-chip="<?php echo $child->props['color'] ?><?php echo $child->props['color_secondary']? '|'.$child->props['color_secondary'] : '' ?>">
                  </li>
                 <?php endforeach; ?>
               </ul>
               <div class="cp-interior-overview-color-chip__panel-list">
                <?php foreach ($children as $i => $child) : ?>
                  <div id="" class="cp-interior-overview-color-chip__panel <?php echo $i === 0 ? 'active' : '' ?>" role="tabpanel" aria-labelledby="interior-overview-color-chip-p217528392761404c5f28e3-5b17-4f52-8655-5161e87062b5-1-<?php echo $i ?>">
                     <div class="cp-interior-overview-color-chip__panel-img js-picture">
                        <img data-media="(max-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt=""/>
                        <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt=""/>
                     </div>
                     <div class="cp-interior-overview-color-chip__panel-txt">
                        <div class="cp-interior-overview-color-chip__panel-txt-inner">
                           <div class="cp-interior-overview-color-chip__panel-eyebrow">
                              <span class="is-mo"><?php echo $child->props['meta'] ?></span>
                              <span class="is-pc"><?php echo $child->props['meta'] ?></span>
                           </div>
                           <div class="cp-interior-overview-color-chip__panel-title">
                              <span class="is-mo"><?php echo $child->props['title'] ?></span>
                              <span class="is-pc"><?php echo $child->props['title'] ?></span>
                           </div>
                           <div class="cp-interior-overview-color-chip__panel-desc">
                              <span class="is-mo"><?php echo $child->props['content'] ?></span>
                              <span class="is-pc"><?php echo $child->props['content'] ?></span>
                           </div>
                        </div>
                     </div>
                  </div>
               <?php endforeach; ?>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
