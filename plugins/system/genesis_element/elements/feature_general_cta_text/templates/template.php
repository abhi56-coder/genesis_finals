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

<div class="general-cta parbase"><div class="  <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-dark">
        

    <div class="cp-general-cta type-cta3 <?php echo ($props['box_style_background'] ? $props['box_style_background'] : 'dark-bg1') ?>">
        <div class="cp-general-cta__inner">
            <div class="cp-general-cta__head">
                <em><?php echo $props['content']; ?></em>
            </div>
            <div class="cp-general-cta__cta-wrap">

                <a href="<?php echo $props['link']; ?>" class="cm-btn-more cp-general-cta__cta-item  type-white" title="<?php echo $props['link_text']; ?>">
                    <span><?php echo $props['link_text']; ?></span>
                </a>
                <?php if($props['sub_link']){ ?>
                 <a href="<?php echo $props['sub_link']; ?>" class="cm-btn-more cp-general-cta__cta-item  type-white" title="<?php echo $props['sub_link_text']; ?>">
                    <span><?php echo $props['sub_link_text']; ?></span>
                </a>
                <?php } ?>
            </div>
        </div>
    </div>






</div></div>