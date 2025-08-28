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

<div class="cmp cmp-powerlines"><link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">



    <section data-component="hero-powerlines" class="hero-powerlines is-started is-playing" data-overlap="" data-scroll-component="" data-initialized="">
        
        <div class="js-slider-wrapper slider-wrapper" data-slide-duration="5" data-fade-slide="false" data-arrow-mobile="false" data-arrow-desktop="true" data-autoplay="false" data-autoplay-speed="5" data-fade-speed="300">
    		<div class="js-slider slider">
    			<div class="js-slide slide">
          
			            <section class="video-wrapper js-visual-wrapper hero-powerlines-image hero-powerlines-gradient" data-image-mobile="<?php echo $props['video']?>" data-image-tablet="/content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-overview/cc02-hero/cc02-hero-my23-gv70ev-u01-tablet-1023x1364.jpg" data-image-default="/content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-overview/cc02-hero/cc02-hero-my23-gv70ev-u01-desktop-2560x1920.jpg" style="background-image: url(&quot;/content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-overview/cc02-hero/cc02-hero-my23-gv70ev-u01-desktop-2560x1920.jpg&quot;);">
			                
			                <video playsinline="" muted="" autoplay="" loop="" data-video-default="<?php echo $props['video']?>" data-video-tablet="<?php echo $props['video']?>" class="hero-powerlines-video js-html-cinemagraph-player" style="visibility: inherit; opacity: 1; width: 1600px; height: 1200px;" src="<?php echo $props['video']?>"></video>
			                
			                
			                <div class="controls">
				                <div class="desktop">
				                	<button class="play_pause_button">
	              					  <span data-component="icon" class="icon fa-play" data-icon="large-play-button-default" style="display: none;"><svg xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><circle stroke="#FFFFFF" stroke-width="2" cx="25" cy="25" r="24"></circle><path fill="#FFFFFF" fill-rule="nonzero" transform="rotate(90 27.639 24.504)" d="M27.6388889 16.6666667L38.6111111 32.3412698 16.6666667 32.3412698z"></path></g></svg></span>
	              					  <span data-component="icon" class="icon fa-pause" data-icon="large-pause-button-default"><svg xmlns="http://www.w3.org/2000/svg"><g stroke="#FFFFFF" fill="none" fill-rule="evenodd"><circle stroke-width="2" cx="25" cy="25" r="24"></circle><g stroke-linecap="square" stroke-width="3"><path d="M1.042 0.694L1.042 15.972" transform="translate(19.444 16.667)"></path><path d="M10.069 0.694L10.069 15.972" transform="translate(19.444 16.667)"></path></g></g></svg></span>
	              					</button>
				                </div>
			                	<div class="tablet">
			                		<button class="play_pause_button">
	              					  <span data-component="icon" class="icon fa-play" data-icon="small-play-button-default" style="display: none;"><svg xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><circle stroke="#FFFFFF" stroke-width="1.52" cx="19" cy="19" r="18.24"></circle><path fill="#FFFFFF" fill-rule="nonzero" transform="rotate(90 21.006 18.623)" d="M21.0055556 12.6666667L29.3444444 24.5793651 12.6666667 24.5793651z"></path></g></svg></span>
	              					  <span data-component="icon" class="icon fa-pause" data-icon="small-pause-button-default"><svg xmlns="http://www.w3.org/2000/svg"><g stroke="#FFFFFF" fill="none" fill-rule="evenodd"><path stroke-width="2.28" stroke-linecap="square" d="M15.569 13.194L15.569 24.806"></path><path stroke-width="2.28" stroke-linecap="square" d="M22.431 13.194L22.431 24.806"></path><circle stroke-width="1.52" cx="19" cy="19" r="18.24"></circle></g></svg></span>
	              					</button>
			                	</div>
              			    </div>
			            </section>
		            
            <div class="container">
                <div class="copy-wrapper js-copy-wrapper">
                	<div class="eyebrow-text-wrapper">
		              
		            </div>
                    <div class="title-wrapper">
                        <h1 class="heading heading-2 main-title js-animation-title mobiletitle">
                            <?php echo $props['title']?>
                        </h1>
                    </div>
                    
                    <h2 class="heading subtitle sec-sub js-animation-subtitle text-white">
                    	<?php echo $props['content']?>
                  	</h2>
                  	
                  	  <p class="body-copy-text"></p>
                  	
                  	
                  	
                  	
                    <div class="cta-wrapper js-animation-ctas">
<?php if( $props['link']){ ?>
                        <a href="http://www.genesis.com/us/en/genesis-configurator.html/ZE1NZXM100#powertrain" class="cta-button" data-component="cta-button" data-initialized="">
                            <span class="cta-copy">
                               <?php echo $props['link']?> 
                            </span> <?php } ?>
                        <div class="block-debug-label">cta-button</div></a>
<?php if( $props['link1']){ ?>
                        <a href="http://www.genesis.com/us/en/keep-beginning.html" class="cta-button " data-component="cta-button" data-initialized="">
                            <span class="cta-copy">
                                <?php echo $props['link1']?>  
                            </span> <?php } ?>
                        <div class="block-debug-label">cta-button</div></a>

                    </div>
                    
                </div>
                
               
               
            </div>
            
            </div>
            <div class="powerlines"></div>
           </div>
          
          </div> 
          
    <div class="block-debug-label">hero-powerlines</div></section>

</div>
    <?php ?>

</div>
