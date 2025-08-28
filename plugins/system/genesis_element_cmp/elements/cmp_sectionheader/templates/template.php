<?php

$el = $this->el('div', [

    'class' => [
        'uk-panel',
        'uk-text-{text_style}',
        'uk-text-{text_size} {@!text_style}',
        'uk-text-{text_color}',
        'uk-dropcap {@dropcap}',
        'uk-column-{column}[@{column_breakpoint}]',
        'uk-column-divider {@column} {@column_divider}',
    ],

]);

// Column
$breakpoints = ['xl', 'l', 'm', 's', ''];

if ($props['column'] && false !== $index = array_search($props['column_breakpoint'], $breakpoints)) {

    list(, $columns) = explode('-', $props['column']);

    foreach (array_splice($breakpoints, $index + 1, 4) as $breakpoint) {

        if ($columns < 2) {
            break;
        }

        $el->attr('class', ['uk-column-1-' . (--$columns) . ($breakpoint ? "@{$breakpoint}" : '')]);
    }
}

//echo $el($props, $attrs, $props['content']);
?>
<div class="cmp cmp-sectionheader">
<section data-component="section-header" class="section-header is-<?php echo (!empty($props['box_style']) ? $props['box_style'] : 'light') ?>   
	 " data-scroll-component="" data-initialized="">
	<section class="visual-wrapper js-visual-wrapper" data-component="visual-wrapper" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);">
		<span class="visual default" style="background-image: url(); background-position: left top"></span>
		<span class="visual large" style="background-image: url(); background-position: left top"></span>
		<span class="visual full" style="background-image: url(); background-position: left top"></span>
	</section>
	<div class="content-wrapper ">
		<h2 class="heading heading-4 title js-title" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);">
           <?php echo $props['title'] ?>
        </h2>
		<h2 class="heading heading-5 subtitle js-subtitle" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);">
            <?php echo $props['content'] ?>
       </h2>
		
	</div>
<div class="block-debug-label">section-header</div></section>


    
</div>


    <?php /*<div class="pull-quote parbase"><div class="<?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-dark">
    
    <div class="cp-pull-quote">
        <div class="cp-pull-quote__inner">
            
            <div class="cp-pull-quote__desc">
                <p class="el-desc"><?php echo $props['content'] ?></p>
            </div>
            
        </div>
    </div>


    

</div></div>*/?>

