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

  <?php /*  <?php if ($props['link']) : ?>
    <?= $link($props, $image($props)) ?>
    <?php elseif ($props['image_box_decoration']) : ?>
    <?= $decoration($props, $image($props)) ?>
    <?php else : ?>
    <?= $image($props) ?>
    <?php endif ?>

    <?php if ($props['link'] && $props['link_target'] === 'modal') : ?>
    <?php // uk-flex-top is needed to make vertical margin work for IE11 ?>
    <div id="<?= $connect_id ?>" class="uk-flex-top" uk-modal>
        <div class="uk-modal-dialog uk-width-auto uk-margin-auto-vertical">
            <button class="uk-modal-close-outside" type="button" uk-close></button>
            <?= $lightbox ?>
        </div>
    </div>
    <?php endif ?>*/?>
	<div class="feature-hero parbase"><div class="  <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-dark">
    
    <!-- component -->
    <!-- 20220425 BVGA 수정 -->
    <!-- div class="cp-feature-hero fontsize-sm" -->
    <div class="cp-feature-hero ">
        <div class="cp-feature-hero__inner">
            <div class="cp-feature-hero__bg">
                <!-- [D] 비디오 (mp4) 영역 -->
                
                <div class="cp-hero__bg-img">
                    <div class="cp-feature-hero__bg-img">
                        <div class="js-picture" data-load="true">
                            <div class="js-img-bg is-active" data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$props['image']; ?>">
                                <p class="ir"></p>
                            </div>
                            <div class="js-img-bg" data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$props['image']; ?>">
                                <p class="ir"></p>
                            </div>
                        </div>
                        <div class="el-dimmed"></div>
                    </div>
                </div>
            </div>
            <div class="cp-feature-hero__content">
                <div class="cp-feature-hero__content-inner">
                    <div class="cp-feature-hero__content-top">
                        <div class="cp-feature-hero__eyebrow js-animate">
                            <h1 class="el-eyebrow"><span class="display-pc"><?php echo $props['title'] ?></span><span class="display-mo"><?php echo $props['title'] ?></span></h1>
                        </div>
                        <div class="cp-feature-hero__title js-animate">
                            <h2 class="el-title"><span class="display-pc"><?php echo $props['meta_title'] ?></span><span class="display-mo"><?php echo $props['meta_title'] ?></span></h2>
                        </div>
                        <div class="cp-feature-hero__headcopy js-animate">
                            <p class="el-headcopy"><span class="display-pc"><?php echo $props['content'] ?></span><span class="display-mo"><?php echo $props['content'] ?></span></p>
                        </div>
                    </div>
                    <div class="cp-feature-hero__content-bottom">
                        <div class="cp-feature-hero__cta">
                            
                        </div>
                        <div class="cp-feature-hero__scroll-btn">
                            <button type="button" class="el-btn-arrow"><span class="blind">Scroll down</span></button>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- //component -->
    
</div></div>

</div>
