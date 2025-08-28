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
<div class="interior-contents parbase">
   <div class="    <?php echo ($props['box_style'] ? $props['box_style'] : 'Dark') ?>">
      <div class="type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
         <section class="cp-interior-contents  " tabindex="0">
            <div class="cp-interior-contents__inner dimm">
               <div class="cp-interior-contents__intro">
                  <div class="cp-interior-contents__headline-wrap">
                     <div class="cp-interior-contents__headline-dim is-mo"></div>
                     <div class="cp-interior-contents__headline" data-headline-divide-pc="0" data-headline-divide-mo="0">
                        <div class="cp-interior-contents__headline-col--0"></div>
                        <div class="cm-section-title cm-section-title--white">
                           <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                           <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                           <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                        </div>
                        <div class="cp-interior-contents__headline-col--1"></div>
                        <div class="cp-interior-contents__headline-col--2"></div>
                        <div class="cp-interior-contents__headline-col--3"></div>
                     </div>
                  </div>
                  <?php foreach ($children as $i => $child) : 
                            $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                    ?>
                  <div class="js-picture cp-interior-contents__intro-img cp-interior-contents__intro-img--<?php echo $i+1 ?>">
                     <img class="cp-interior-contents__intro-img--pc" data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" alt="From the passenger seat, the interior design of the GV80 Coupe Black is visible."/>
                     <img class="cp-interior-contents__intro-img--mo" data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall ?>" alt="From the passenger seat, the interior design of the GV80 Coupe Black is visible."/>
                  </div>
                  <?php endforeach ?>  
                  <div class="cp-interior-contents__intro-dimm"></div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>
<?= $el->end() ?>
