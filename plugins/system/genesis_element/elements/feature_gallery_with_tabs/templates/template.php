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
		<div class="gallery-with-tabs parbase"><div class=" <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-<?php echo $props['box_style'] ?>">
			
			<!-- component -->
			<div class="cp-gallery-with-tabs gallery_with_tabs" data-global-text='{
				"Play" : "Play",
				"Pause" : "Pause"
			}' data-component-id="gallery_with_tabs" data-check="share-GA1B">
				<div class="cp-gallery-with-tabs__inner">
				   <?php if(!empty($props['title'])){ ?>
					<div class="cp-gallery-with-tabs__title">
                        <strong class="el-title"> <?php echo $props['title'] ?></strong>
                    </div>
                    <?php } ?>
					<div class="cm-tab cp-gallery-with-tabs__wrap">
						<div class="cm-tab-btn cp-swiper-tab-area" style="display: none">
							<div class="cm-tab-inner swiper-container">
								<ul class="swiper-wrapper" role="tablist">

									 <li class="swiper-slide">
										 <div class="btn-wrap">
											 
											 <a href="#" class="tab-btn" role="tab" data-tabtarget-name="gallery_with_tabs-tab0">
												 <span class="text"></span>
												 <span class="line">
													 <span class="line-inner"></span>
												 </span>
											 </a>
										 </div>
									 </li>

								</ul>
							</div>
						</div>
						<div class="cm-tab-content">

							<div class="cm-tab-item" role="tabpanel" data-tabtarget="gallery_with_tabs-tab0">
								<div class="img-gallery-inner">
                                    <?php
                                        $x = 1;
                                        $z = 1;
                                        // Total items in the repeater field
                                        $total_items = count($children);
                                    ?>
                                    <?php
                                        foreach($children as $key=>$child):
                                            // Check if $x is bigger than 3 then we set it back to 1
                                            $x = ($x > 2) ? 1 : $x;
                                            // if $x = 1 then we start a new row
                                            echo ($x == 1) ? '<div class="img-gallery-area">' : '';
                                                ?>
                                               	<div class="img-gallery-box">
        											<a href="#" class="img js-layer-opener" role="button" data-swiper-index="<?php echo $key ?>" data-layer-target="#gallery_with_tabs-tab<?php echo $num_str ?>-layer0">
        												<div class="js-animate-picture">
        													<img data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="G80 Exterior -1 side"/>
        												</div>
        											</a>
        										</div>
                                            <?php
                                            // Check if $x is equal to 3 or if $z equal to the total of the items in the repeater
                                            // then its true we close the row
                                            echo ($x == 2) || ($z == $total_items) ? '</div>' : '';
                                            $x++;
                                            $z++;
                                        endforeach;
                                    ?>
								</div>
							</div>

						</div>
					</div>
				</div>
				<!-- Popup -->
				<div class="cp-gallery-layer-wrap">

					<div class="cm-layer gallery-tabs-popup" id="gallery_with_tabs-tab<?php echo $num_str ?>-layer0" data-tabtarget="gallery_with_tabs-tab0" style="display: none">
						<span class="cm-layer__dimmed"></span>
						<div class="cm-layer__body">
							<div class="cm-layer__wrapper" role="dialog">
								<div class="cm-layer__content">
									<div class="cm-layer__content-inner">
										<div class="swiper-container hiveSwiper-container">
											<div class="swiper-wrapper" role="tablist">
                                                 <?php  foreach($children as $key=>$child): ?>
												<div class="swiper-slide" data-col-index="c<?php echo $key; ?>">
													<div class="slide-inner">
														<div class="slide-image" data-download-url="<?php echo URI::root().$child->props['light_image'] ?>">
															<div class="js-animate-picture">
																<img data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$child->props['light_image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="G80 Exterior -1 side"/>
															</div>
														</div>
														<div class="fold-text-wrap">
															<div class="fold-text-inner">
																<strong class="fold-text-title"><?php echo $child->props['title'] ?></strong>
															</div>
														</div>
													
													
													</div>
												</div>
												<?php endforeach; ?>
											

											
									

											</div>
										</div>
					
										<div class="cm-share js-share">
											<div class="cm-share__dimmed"></div>
											<div class="cm-share__link">
												<button type="button" class="btn-share">
													<span class="js-svg-icon" data-icon="svg-share"></span>
													<span class="blind">Expand share menu</span>
												</button>
												<button type="button" class="btn-close" aria-hidden="true">
													<span class="js-svg-icon" data-icon="svg-cross"></span>
													<span class="blind">Collapse share menu</span>
												</button>
												<div class="cm-share__layer">
													<ul>
														 <li class="share-item">
															 <a href="#" class="share-item-link" data-link-text="_Facebook">
																 <span class="js-svg-icon" data-icon="svg-facebook"></span>
																 <span class="blind">Facebook</span>
															 </a>
														 </li>
														 <li class="share-item">
															 <a href="#" class="share-item-link" data-link-text="_Twitter">
																 <span class="js-svg-icon" data-icon="svg-twitter"></span>
																 <span class="blind">Twitter</span>
															 </a>
														 </li>
														 <li class="share-item">
															 <a href="#" class="share-item-link" download>
																 <span class="js-svg-icon" data-icon="svg-download"></span>
																 <span class="blind">Download</span>
															 </a>
														 </li>
													</ul>
												</div>
											</div>
										</div>
										<div class="swiper-interface">
											<div class="swiper-pagination"></div>
										</div>
										<div class="swiper-button-prev"><button type="button"><span class="blind">Previous Slide</span></button></div>
									<div class="swiper-button-next"><button type="button"><span class="blind">Next Slide</span></button></div>
									</div>
								</div>
								<div class="cm-layer__close-wrap">
									<button type="button" class="js-layer-closer">
										<span class="js-svg-icon" data-icon="svg-cross"></span>
										<span class="blind">Close popup</span>
									</button>
								</div>
							</div>
						</div>
					</div>

				</div>
				<!-- // Popup -->
			</div>
			<!-- //component -->


			

		</div></div>


</div>
