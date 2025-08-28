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
<div class="expansion-panels parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-expansion-panels">
         <div class="cp-expansion-panels__inner">
            <div class="cp-expansion-panels__text">
               <div class="cp-expansion-panels_headline cm-section-title">
                  <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                  <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
               </div>
               <div class="cp-expansion-panels__desc cm-section-desc">
                  <p class="cm-section-desc__text"><?php echo $props['description'] ?></p>
               </div>
            </div>
            <div class="cp-expansion-panels__accordion ">

               <ul class="cp-expansion-panels__accordion-list">
                    <?php foreach ($children as $i => $child) : ?>   
                  <li class="cp-expansion-panels__accordion-item <?php echo $i==0 ? 'is-active' : '' ?>">
                     <button type="button" class="cp-expansion-panels__accordion-btn" aria-expanded="true" event-name="pip_content" data-model="GV60" data-link-text="Performance AWD" data-link-area="Driving" data-content-info="Power Electric System">
                     <span class="cp-expansion-panels__accordion-title is-pc"><?php echo $child->props['title']; ?></span>
                     <span class="cp-expansion-panels__accordion-title is-mo"><?php echo $child->props['title']; ?></span>
                     <span class="cp-expansion-panels__accordion-ico" data-model="<?php echo $child->props['title']; ?>" data-link-name=" icon"></span>
                     </button>
                     <div class="cp-expansion-panels__accordion-panel">
                        <?php echo $child->props['content']; ?>
                     </div>
                  </li>
                  <?php endforeach; ?>

               </ul>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
