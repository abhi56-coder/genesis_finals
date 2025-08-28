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

	
    	 <div class="cmp cmp-dataset">
        <section cvxcvcxvcxv class="data-module is-<?php echo (!empty($props['box_style']) ? $props['box_style'] : 'light') ?>" data-component="data-module" data-scroll-component data-initialized>
            <section class="data-container">
                <div class="data-row">
                    
        <ul class="data-set js-data-set" data-component="data-set">
            
            
            <li class="data-type js-data-type starting-price" data-data-type="starting-price">
                <div class="data-type-content">
                    <div class="label-wrapper">
                        <span class="label js-label">LEASE STARTING AT</span>
                    </div>
                    <div class="data-wrapper">
                        <div class="costs">
                            <span class="currency-symbol js-currency"></span>
                            <span class="number js-number"><?php echo $props['starting_price'];?></span>
                        </div>
                    </div>
                </div>
            </li>
            
        
            
            
            <li class="data-type js-data-type starting-price" data-data-type="starting-price">
                <div class="data-type-content">
                    <div class="label-wrapper">
                        <span class="label js-label">MOS.</span>
                    </div>
                    <div class="data-wrapper">
                        <div class="costs">
                            <span class="currency-symbol js-currency"></span>
                            <span class="number js-number"><?php echo $props['mos'];?></span>
                        </div>
                    </div>
                </div>
            </li>
            
        
            
            
            <li class="data-type js-data-type starting-price" data-data-type="starting-price">
                <div class="data-type-content">
                    <div class="label-wrapper">
                        <span class="label js-label">DUE AT LEASE SIGNING</span>
                    </div>
                    <div class="data-wrapper">
                        <div class="costs">
                            <span class="currency-symbol js-currency"></span>
                            <span class="number js-number"><?php echo $props['signing'];?></span>
                        </div>
                    </div>
                </div>
            </li>
            
            
            <li class="data-type js-data-type starting-price" data-data-type="starting-price">
                <div class="data-type-content">
                    <div class="label-wrapper">
                        <span class="label js-label">INCLUDES EV LEASE BONUS</span>
                    </div>
                    <div class="data-wrapper">
                        <div class="costs">
                            <span class="currency-symbol js-currency"></span>
                            <span class="number js-number"><?php echo $props['bonus'];?></span>
                        </div>
                    </div>
                </div>
            </li>
            
        </ul>
    
                <div class="cta-wrapper">
                    <a href="http://www.genesis.com/us/en/shopping-tools/request-quote.html?modelname=gv70ev&modelyear=2023" class="cta-button " data-component="cta-button">
                       <span class="cta-copy">GET YOUR PRICE</span>
                    </a>
                    <a href="http://www.genesis.com/us/en/promotions.html" class="cta-button " data-component="cta-button">
                       <span class="cta-copy">OFFER DETAILS</span>
                    </a>
                </div>
                </div>
                <p class="disclaimer">Offer ends <?php echo $props['date'];?>. <span data-popup-copy="<?php echo $props['content'];?>">View full offer details</span>.*</p>
            </section>
        </section>
    
    
        
    </div>



</div>
