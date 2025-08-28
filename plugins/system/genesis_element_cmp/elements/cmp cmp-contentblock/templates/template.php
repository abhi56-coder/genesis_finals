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


<div class="cmp cmp-contentblock">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <section data-component="content-blocks" class="content-blocks content-blocks-section is-light" data-scroll-component="" data-initialized="">
        <div class="wrapper" data-slidestoshow="3" data-slidestoscroll="">
			<h2 class="heading heading-4 header">
  			 <?php echo $props['title']?>	
			</h2>
				<div class="js-slider slick-initialized slick-slider">
			
			
                <div class="slick-list draggable">
                    <div class="slick-track" style="opacity: 1; width: 1383px; transform: translate3d(0px, 0px, 0px);">
                    <?php foreach($children as $child) :?>
                    <div class="slick-slide slick-current slick-active" data-slick-index="0" aria-hidden="false" style="width: 461px;">
                     <div>
                        <div class="slider-wrapper" style="width: 100%; display: inline-block;">
                        
			    <div class="experience-icon">
			      <img src="<?php echo Uri::root().$child->props['image'] ?>">
			     </div>
			    
        		 <p class="lorem-ipsum-dolor-si-2" style="min-height: 48px;">
          		<?php echo $child->props['title']?><span data-popup-copy="<?php echo $child->props['show_content']?>"><?php echo $child->props['meta']?> </span>
        		 </p> 
        	
		 	    </div>
		 	    
            </div>
        </div>
 <?php endforeach ?>
      
   </div>
  </div>
 </div>
    </div>
    <div class="block-debug-label">content-blocks </div>

</section>
 
</div>
