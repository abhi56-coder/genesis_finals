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


<div class="cmp cmp-pullquote">
    <section data-component="pull-quote" class="pull-quote is-light  same-color" data-scroll-component="" data-initialized="">
        <div class="content-wrapper">
            <h3 class="heading heading-4 title js-animation-item" style="visibility: inherit;"><?php echo $props['title'] ?></h3>
            <p class="copy copy-1 js-animation-item" style="visibility: inherit;"><?php echo $props['content'] ?></p>
            

        </div>
    <div class="block-debug-label">pull-quote</div></section>


    
</div>