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

<div class="cmp cmp-genesis-experience">
    <section data-component="experience-module" class="experience-module" data-scroll-component="" data-initialized="">

      <section class="content-wrapper">

        <section class="copy-wrapper">
          <div class="copy-container">

            <h2 class="heading heading-4 title">
              <?php echo $props['title'] ?>
            </h2>
            <p class="copy copy-1">
              <?php echo $props['title1'] ?>

            </p>
          </div>
        </section>

        <section class="service-wrapper">

          <section class="visual-wrapper js-visual-wrapper is-shared-visual" data-component="visual-wrapper">
            <span class="visual default" style="background-image: url(<?php //echo $props['image']?>); background-position: center center"></span>
          </section>

          <div class="services-overview">
            <section class="service-visual-wrapper ">
            <?php foreach($children as $child):?>
              <section class="visual-wrapper js-visual-wrapper service-visual" data-component="visual-wrapper">
                <span class="visual medium" style="background-image: url(<?php echo $child->props['image']?>); background-position: center center"></span>
                <span class="visual large" style="background-image: url(<?php echo$child->props['image']?>); background-position: center center"></span>
              </section>
              <?php endforeach?>
            </section>
            
            <section class="module-wrapper">
              
              <ul class="experience-icon-list">
              <?php foreach($children as $child):?>
                <li class="list-item js-experience-item">
                  <span class="timer-progress js-timer-progress" style="width: 100%; visibility: hidden; opacity: 0;"></span>
                  <div class="experience-icon">
                    
	                    <span data-component="icon" class="icon" data-icon="<?php echo $child->props['icon']?>"></span>
                    
                  </div>

                  <h4 class="heading experience-title text-white">
                  <?php echo $child->props['title']?>  
                  </h4>
                </li>
              <?php endforeach ?>
               
              </ul>

              <section class="experience-overlay js-experience-overlay">
                <div class="content-wrapper js-experience-content-wrapper">
                  <header class="overlay-header">
                    <button class="close-button js-close-overlay" aria-label="Close Modal">
                      
                      <span data-component="icon" class="icon " data-icon="cross"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path transform="rotate(-45 12 12)" d="M0.43 10.84H23.57V13.15H0.43z"></path><path transform="rotate(-45 12 12)" d="M10.84 0.43H13.15V23.57H10.84z"></path><g><path fill="none" d="M0 0H24V24H0z"></path></g></svg></span>
                    </button>
                  </header>
                  <section class="experience-wrapper js-experience-wrapper">
                    <ul class="experience-list js-experience-list" style="transform: matrix(1, 0, 0, 1, -2686, 0);">
                    <?php foreach($children as $child):?>
                      <li class="experience-item js-experience" style="width: 1343px; visibility: hidden; opacity: 0; transform: matrix(1, 0, 0, 1, 0, -10);">
                        <div class="icon-wrapper">
                          	
		                    
			                    <span data-component="icon" class="icon" data-icon="connected-services"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><path d="M11.25 27.65l-.25-.26a8.58 8.58 0 0 1-2.9-6.67V20l4.8 2.9a1.85 1.85 0 0 1 .85 1.38 1.82 1.82 0 0 1-.57 1.53zM9 21.49a7.63 7.63 0 0 0 2.26 5l1.39-1.32a1 1 0 0 0 .31-.85 1 1 0 0 0-.48-.74zM27.91 27.65l-2-1.86a1.83 1.83 0 0 1-.57-1.53 1.88 1.88 0 0 1 .85-1.39L31.05 20v.75a8.58 8.58 0 0 1-2.86 6.66zm2.27-6.16l-3.49 2.11a1 1 0 0 0-.48.74 1 1 0 0 0 .31.85l1.39 1.33a7.72 7.72 0 0 0 2.27-5.03zM19.66 31.53a10.58 10.58 0 0 1-6.26-2l-.53-.36 2.85-1.83a7.74 7.74 0 0 1 2.4-1 8.35 8.35 0 0 1 3.85.15 7.31 7.31 0 0 1 1.43.63l3 1.94-.51.36a10.17 10.17 0 0 1-6.23 2.11zm-5.25-2.37a9.59 9.59 0 0 0 5.25 1.52 9 9 0 0 0 5.2-1.59L23 27.85a5.75 5.75 0 0 0-1.22-.54 6.89 6.89 0 0 0-5.58.71zM30.89 17.3l-11.31-1.55-11 1.48.12-.63a11.47 11.47 0 0 1 11-8.1 11.61 11.61 0 0 1 11.05 8.19zm-11.31-2.4l10.08 1.39a10.76 10.76 0 0 0-10-7 10.62 10.62 0 0 0-10 6.87z"></path><path d="M19.58 4.7A15.3 15.3 0 1 1 4.28 20a15.3 15.3 0 0 1 15.3-15.3m0-.85A16.15 16.15 0 1 0 35.73 20 16.15 16.15 0 0 0 19.58 3.85z"></path></svg></span>
		                    
                        </div>

                        <h4 class="heading heading overlay-title">
                          <?php echo $child->props['meta_title']?>  
                        </h4>
                        <p class="copy copy-2">
                        <?php echo $child->props['content']?>   

                        </p>

                        <a data-component="cta-link" class="">
                            <span class="cta-link-copy"></span>
                            <span class="cta-link-line"></span>
                          </a>
                      </li>
                    <?php endforeach?>
                    </ul>
                  </section>
                  <nav class="bullets">
                    <a class="bullet js-bullet is-active">
                       <span class="bullet-icon"></span>
                    </a>
                  
                    <a class="bullet js-bullet">
                       <span class="bullet-icon"></span>
                    </a>
                  
                    <a class="bullet js-bullet">
                       <span class="bullet-icon"></span>
                    </a>
                  
                    <a class="bullet js-bullet">
                       <span class="bullet-icon"></span>
                    </a>
                  
                    <a class="bullet js-bullet">
                       <span class="bullet-icon"></span>
                    </a>
                  
                    <a class="bullet js-bullet">
                       <span class="bullet-icon"></span>
                    </a>
                  </nav>
                </div>
              </section>

            </section>
          </div>
        </section>
      </section>
    <div class="block-debug-label">experience-module</div></section>  


</div>

</div>
