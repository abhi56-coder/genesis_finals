<?php
use Joomla\CMS\Uri\Uri;
// Resets
if ($props['overlay_link']) { $props['title_link'] = ''; }

// New logic shortcuts
$props['overlay_cover'] = $props['overlay_style'] && $props['overlay_mode'] == 'cover';

$el = $this->el('div', [

    'uk-filter' => $tags ? [
        'target: .js-filter;',
        'animation: {filter_animation};',
    ] : false,

]);

// Grid
$grid = $this->el('div', [

    'class' => [
        'js-filter' => $tags,
        'uk-child-width-[1-{@!grid_default: auto}]{grid_default}',
        'uk-child-width-[1-{@!grid_small: auto}]{grid_small}@s',
        'uk-child-width-[1-{@!grid_medium: auto}]{grid_medium}@m',
        'uk-child-width-[1-{@!grid_large: auto}]{grid_large}@l',
        'uk-child-width-[1-{@!grid_xlarge: auto}]{grid_xlarge}@xl',
        'uk-flex-center {@grid_column_align}',
        'uk-flex-middle {@grid_row_align}',
        $props['grid_column_gap'] == $props['grid_row_gap'] ? 'uk-grid-{grid_column_gap}' : '[uk-grid-column-{grid_column_gap}] [uk-grid-row-{grid_row_gap}]',
        'uk-grid-divider {@grid_divider} {@!grid_column_gap:collapse} {@!grid_row_gap:collapse}',
    ],

    'uk-grid' => $this->expr([
        'masonry: {grid_masonry};',
        'parallax: {grid_parallax};',
    ], $props) ?: true,

    'uk-lightbox' => [
        'toggle: a[data-type];' => $props['lightbox'],
    ],

]);

// Orientation
$cell = $this->el('div', [

    'class' => [
        'uk-flex uk-flex-center uk-flex-middle {@image_orientation}',
    ],

]);

// Filter
$filter_grid = $this->el('div', [

    'class' => [
        'uk-child-width-expand',
        $props['filter_grid_column_gap'] == $props['filter_grid_row_gap'] ? 'uk-grid-{filter_grid_column_gap}' : '[uk-grid-column-{filter_grid_column_gap}] [uk-grid-row-{filter_grid_row_gap}]',
    ],

    'uk-grid' => true,
]);

$filter_cell = $this->el('div', [

    'class' => [
        'uk-width-{filter_grid_width}@{filter_grid_breakpoint}',
        'uk-flex-last@{filter_grid_breakpoint} {@filter_position: right}',
    ],

]);

?>

<?php /*if ($tags) : ?>
<?= $el($props, $attrs) ?>

    <?php if ($filter_horizontal = in_array($props['filter_position'], ['left', 'right'])) : ?>
    <?= $filter_grid($props) ?>
        <?= $filter_cell($props) ?>
    <?php endif ?>

        <?= $this->render("{$__dir}/template-nav", compact('props')) ?>

    <?php if ($filter_horizontal) : ?>
        </div>
        <div>
    <?php endif ?>

        <?= $grid($props) ?>
        <?php foreach ($children as $child) : ?>
        <?= $cell($props, ['data-tag' => $child->tags], $builder->render($child, ['element' => $props])) ?>
        <?php endforeach ?>
        </div>

    <?php if ($filter_horizontal) : ?>
        </div>
    </div>
    <?php endif ?>

</div>
<?php else : ?>
<?= $el($props, $attrs) ?>

    <?= $grid($props) ?>
    <?php foreach ($children as $child) : ?>
    <?= $cell($props, $builder->render($child, ['element' => $props])) ?>
    <?php endforeach ?>
    </div>

</div>
<?php endif */ ?>
<?php 
//     echo "<pre>";
//  echo   $num_str = sprintf("%06d", mt_rand(1, 999999));
//         print_R($props);
//         print_R($attrs);
//     echo "</pre>";    
$num_str = sprintf("%06d", mt_rand(1, 999999));
?>
<?= $el($props, $attrs) ?>
<div class="cmp cmp-gallery">
    <section data-component="gallery" data-scroll-component="" data-shared="" data-shared-component-id="gallery-1" data-initialized="">

     	<div data-component="image-grid">
					<div class="grid">
							<?php
                                foreach($children as $key=>$child):
							?>				
									<div class="grid-item" style="background-image: url(<?php echo URI::root().$child->props['image'] ?>); background-position: center center; visibility: inherit;">
										<div class="grid-item-content">
											<div class="grid-item-background" style="background-image: url(<?php echo URI::root().$child->props['image'] ?>); background-position: center center;">
											 </div>
										</div>
									</div>
						<?php
							endforeach;
                        ?>
					</div>
				</div>

        <div data-component="slider" data-share="">
            <div class="slider-wrapper js-slider-wrapper">
                <ul class="slider js-slider" style="transform: translate3d(580px, 0px, 0px); cursor: move; touch-action: pan-y; user-select: none;">
                  	<?php
                                foreach($children as $key=>$child):
							?>				
								
                     <li class="slide js-slide is-active" style="width: 423px; height: 317px;">
                        <div class="background js-background" style="background-image: url(<?php echo URI::root().$child->props['image'] ?>); background-position: center center;">
                            <img src="<?php  echo URI::root().$child->props['image'] ?>" alt="2023 Genesis Electrified GV70 shown" class="js-background-image">
                        </div>
						
                        <h1 class="title js-title is-light">
                            2023 GENESIS ELECTRIFIED GV70

                          
                        </h1>
                      
						
                        <div class="share-overlay js-share-overlay"></div>
    <div class="share" data-component="share">
        <button class="share-button" data-share-ref="open-button" aria-label="Open Share Options">
            <span data-component="icon" class="icon" data-icon="share"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28 20.22"><path d="M17.5,19.06,28,9.41,17.5,0V4.14S3.24,6.1,0,20.22c6.9-7.39,17.5-5.54,17.5-5.54v4.38" fill="currentColor"></path></svg></span>
        </button>
        <button class="share-close-button" data-share-ref="close-button" aria-label="Close Share Options">
            <span data-component="icon" class="icon" data-icon="cross"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path transform="rotate(-45 12 12)" d="M0.43 10.84H23.57V13.15H0.43z"></path><path transform="rotate(-45 12 12)" d="M10.84 0.43H13.15V23.57H10.84z"></path><g><path fill="none" d="M0 0H24V24H0z"></path></g></svg></span>
        </button>

    <ul class="share-buttons">
        <li class="item-share-facebook">
            <button class="share-link" data-share-ref="facebook-button" aria-label="Share on Facebook">

                <span data-component="icon" class="icon" data-icon="facebook"><svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><path d="M22,36H26.5V25.5H31V21H26.5V18a1.43,1.43,0,0,1,1.33-1.5H31V12H27.25A5.32,5.32,0,0,0,22,17.25V21H19v4.5h3Z"></path></svg></span>
            </button>
        </li>
        <li class="item-share-twitter">
            <button class="share-link" data-share-ref="twitter-button" data-twitter-text="" data-twitter-hashtags="" aria-label="Share on Twitter">
                <span data-component="icon" class="icon" data-icon="twitter"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><path data-name="twitter" d="M12 33.16a15.07 15.07 0 0 0 8.73 2.38c8.94-.4 14.83-6.75 15-15.86 1-.79 2-1.59 2.24-2.58a11.76 11.76 0 0 1-2.84.79 5.53 5.53 0 0 0 2.23-3 13.56 13.56 0 0 1-3.45 1.19c-3-3.77-10.77-.79-9.35 4.76a16.26 16.26 0 0 1-11.17-5.55C12 17.7 13.22 21.46 15 22.45a4.17 4.17 0 0 1-2.23-.59c.2 3.17 1.83 4.56 4.27 5.35a8.4 8.4 0 0 1-2.24 0A5.47 5.47 0 0 0 19.92 31 11 11 0 0 1 12 33.16z"></path></svg></span>
            </button>
        </li>
        <li class="item-share-download">
            <button class="share-link" data-share-ref="download-button" aria-label="Download">

                <span data-component="icon" class="icon" data-icon="download"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28 28"><path class="cls-1" fill="currentColor" d="M25.09 13.5L19.25 13.5 19.25 0 8.75 0 8.75 13.5 2.91 13.5 14 23.88 25.09 13.5z"></path><path class="cls-2" fill="currentColor" d="M0 25.69H28V28H0z"></path></svg></span>
            </button>
        </li>
    </ul>
<div class="block-debug-label">share</div></div>
                    </li> 
                <?php
							endforeach;
                        ?>
                </ul>
            </div>

            <div class="share-overlay js-share-overlay"></div>
   

            <div data-component="indicator"><button class="prev-button-gallery" style="opacity: 0.4;"><img src="/pr/en/images/Electrified_gv70_gallery/nav-power-arrow_left.svg" class="prev-button-gallery"></button>
                <ul class="bullets">
                    <li class="js-bullet is-active"><button aria-label="Item 1"></button></li>
                
                    <li class="js-bullet"><button aria-label="Item 2"></button></li>
                
                    <li class="js-bullet"><button aria-label="Item 3"></button></li>
                
                    <li class="js-bullet"><button aria-label="Item 4"></button></li>
                
                    <li class="js-bullet"><button aria-label="Item 5"></button></li>
                </ul>
            <button class="next-button-gallery" style="opacity: 1;"><img src="/pr/en/images/Electrified_gv70_gallery/nav-power-arrow_right.svg" class="next-button-gallery"></button></div>
        <div class="block-debug-label">slider</div>
    </div>

        <button class="close-button" aria-label="Close Modal">
            <span data-component="icon" class="icon" data-icon="cross"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path transform="rotate(-45 12 12)" d="M0.43 10.84H23.57V13.15H0.43z"></path><path transform="rotate(-45 12 12)" d="M10.84 0.43H13.15V23.57H10.84z"></path><g><path fill="none" d="M0 0H24V24H0z"></path></g></svg></span>
        </button>
    <div class="block-debug-label">gallery</div></section>


    
</div>

