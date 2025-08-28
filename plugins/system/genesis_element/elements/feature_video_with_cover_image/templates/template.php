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
preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $props['video'], $match);
$videoId = $match[1];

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

<div class="standard-video parbase"><div class=" <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-dark">
    
    <?php if(!empty($videoId)){ ?> 
    
	<div class="cp-standard-video js-video-player" data-video-opts='{
	         "type" : "youtube", 
	         "videoId" : "<?php echo $videoId; ?>"
	     }'>
	     
	<?php }else{ ?>
	    <div class="cp-standard-video js-video-player">
	<?php }?>
	
	    <div class="cp-standard-video__inner">
	        <div class="cp-video__area">
	            <div class="cp-video__poster">
	                <div class="js-picture">
		                <div class="js-img-bg" data-media="(min-width: 768px)" data-srcset="<?php echo Uri::root().$props['image'] ?>">
		                    <p class="ir"></p><!-- ir -->
		                </div>
	                    <div class="js-img-bg" data-media="(min-width: 0px)" data-srcset="<?php echo Uri::root().$props['image'] ?>">
	                        <p class="ir"></p><!-- ir -->
	                    </div>
                    </div>
                            
	                <button type="button" class="cm-btn-play" onclick="vs1aVideo('play', '<?php echo $videoId; ?>', '', 'youtube');">
	                    <span class="icon-play"></span>
	                    <span class="blind">Play video</span>
	                </button>
	                
	                
	                
	            </div>
	            <div class="cp-video__frame">
	                <?php if(empty($videoId)){ ?>
	                      <video muted playsinline loop preload="none" width="1" height="1">
                                <source src="<?php echo URI::root().$props['video']; ?>" type="video/mp4"/>
                            </video>
	                <?php } ?>
	            </div>
	             <?php /*<div class="cm-layer__close-wrap">
                    <button type="button" class="js-layer-closer"><span class="js-svg-icon" data-icon="svg-cross"></span><span class="blind">Close popup</span></button>
                </div>*/?>
	        </div>
	        
	    </div>
	    
	</div>
	
	
	<!-- //component -->
	
    


</div></div>

</div>
