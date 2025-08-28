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
<div class="bar-tab-image-and-popup parbase">
    <div class="type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark'); ?>">
        <section class="cp-bar-tab-image-popup"
                 data-component-id="p2175283927612929906621-bee5-42ea-a5ba-acb68c3a27f6-1"
                 tabindex="0">
            
            <div class="cm-gallery-tab">
                
                <!-- Image Section -->
                <div class="cm-gallery-tab__visual-wrap type-1">
                    <?php foreach ($children as $i => $child) : 
                        $imageSmall = str_replace('-large', '-small', $child->props['image']);
                    ?>  
                        <div class="cm-gallery-tab__visual" role="tabpanel" aria-hidden="true">
                            <div class="cm-gallery-tab__image js-picture">
                                <!-- Mobile Image -->
                                <img data-media="(max-width: 1023px)"
                                     data-srcset="<?php echo URI::root() . $imageSmall; ?>"
                                     src=""
                                     alt="<?php echo $child->props['image_alt']; ?>" />
                                
                                <!-- Desktop Image -->
                                <img data-media="(min-width: 1024px)"
                                     data-srcset="<?php echo URI::root() . $child->props['image']; ?>"
                                     src=""
                                     alt="<?php echo $child->props['image_alt']; ?>" />
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Content Section -->
                <div class="cp-bar-tab-image-popup__contents">
                    
                    <!-- Title -->
                    <div class="cp-bar-tab-image-popup__headline cm-section-title">
                        <h1 class="cm-section-title__title">
                            <div class="is-mo"><?php echo $props['title']; ?></div>
                            <div class="is-pc"><?php echo $props['title']; ?></div>
                        </h1>
                        <div class="cp-bar-tab-image-popup__cta"></div>
                    </div>
                    
                    <!-- Tabs -->
                    <div class="cm-gallery-tab__box-wrap">
                        <div class="cm-gallery-tab__box">
                            
                            <!-- Tab Buttons -->
                            <div class="cm-gallery-tab__list">
                                <div class="cm-gallery-tab__btn-wrap" role="tablist">
                                    <?php foreach ($children as $i => $child) : ?>  
                                        <button id="bar-tab-image-popup-tab-p2175283927612929906621-bee5-42ea-a5ba-acb68c3a27f6-1-<?php echo $i; ?>"
                                                aria-controls="bar-tab-image-popup-panel-p2175283927612929906621-bee5-42ea-a5ba-acb68c3a27f6-1-<?php echo $i; ?>"
                                                type="button"
                                                class="cm-gallery-tab__btn"
                                                role="tab"
                                                aria-selected="false">
                                            <span>
                                                <label class="is-mo"><?php echo $child->props['tab_title']; ?></label>
                                                <label class="is-pc"><?php echo $child->props['tab_title']; ?></label>
                                            </span>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- Tab Panels -->
                            <div class="cm-gallery-tab__panels">
                                <?php foreach ($children as $i => $child) : ?>
                                    <div id="bar-tab-image-popup-panel-p2175283927612929906621-bee5-42ea-a5ba-acb68c3a27f6-1-<?php echo $i; ?>"
                                         aria-labelledby="bar-tab-image-popup-tab-p2175283927612929906621-bee5-42ea-a5ba-acb68c3a27f6-1-<?php echo $i; ?>"
                                         class="cm-gallery-tab__panel"
                                         role="tabpanel"
                                         aria-hidden="true">
                                        
                                        <p class="cm-gallery-tab__panel-text is-mo">
                                            <?php echo $child->props['content']; ?>
                                        </p>
                                        <p class="cm-gallery-tab__panel-text is-pc">
                                            <?php echo $child->props['content']; ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                        </div>
                    </div>
                    
                </div>
                
            </div>
            
        </section>
    </div>
</div>

<?= $el->end() ?>
