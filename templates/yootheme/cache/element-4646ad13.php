<?php // $file = D:/xampp8/htdocs/otherprojects/genesis-final/plugins/system/genesis_element/elements/content_left_right_video/element.json

return [
  '@import' => $filter->apply('path', './element.php', $file), 
  'name' => 'content_left_right_video', 
  'title' => 'Content Left Right Video', 
  'group' => 'basic', 
  'icon' => $filter->apply('url', 'images/icon.svg', $file), 
  'iconSmall' => $filter->apply('url', 'images/iconSmall.svg', $file), 
  'element' => true, 
  'width' => 500, 
  'defaults' => [
    'margin' => 'default', 
    'image_svg_color' => 'emphasis'
  ], 
  'placeholder' => [
    'props' => [
      'image' => $filter->apply('url', '~yootheme/theme/assets/images/element-image-placeholder.png', $file)
    ]
  ], 
  'templates' => [
    'render' => $filter->apply('path', './templates/template.php', $file), 
    'content' => $filter->apply('path', './templates/content.php', $file)
  ], 
  'fields' => [
    'box_align' => [
      'description' => 'It  will align text right and images as left ', 
      'type' => 'checkbox', 
      'text' => 'Align Text Right'
    ], 
    'box_style' => [
      'label' => 'Box Style', 
      'description' => 'Select the Box Style', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        'light' => 'light', 
        'dark' => 'dark'
      ]
    ], 
    'box_padding_top' => [
      'label' => 'Box Padding Top', 
      'description' => 'Box Padding Top', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        1 => '1', 
        2 => '2', 
        3 => '3', 
        4 => '4', 
        5 => '5', 
        6 => '6', 
        7 => '7', 
        8 => '8', 
        9 => '9', 
        10 => '10'
      ]
    ], 
    'box_padding_bottom' => [
      'label' => 'Box Padding Bottom', 
      'description' => 'Box Padding Bottom', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        1 => '1', 
        2 => '2', 
        3 => '3', 
        4 => '4', 
        5 => '5', 
        6 => '6', 
        7 => '7', 
        8 => '8', 
        9 => '9', 
        10 => '10'
      ]
    ], 
    'box_margin_top' => [
      'label' => 'Box Margin Top', 
      'description' => 'Box Margin Top', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        1 => '1', 
        2 => '2', 
        3 => '3', 
        4 => '4', 
        5 => '5', 
        6 => '6', 
        7 => '7', 
        8 => '8', 
        9 => '9', 
        10 => '10'
      ]
    ], 
    'box_margin_bottom' => [
      'label' => 'Box Margin Bottom', 
      'description' => 'Box Margin Bottom', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        1 => '1', 
        2 => '2', 
        3 => '3', 
        4 => '4', 
        5 => '5', 
        6 => '6', 
        7 => '7', 
        8 => '8', 
        9 => '9', 
        10 => '10'
      ]
    ], 
    'title' => [
      'label' => 'Title', 
      'type' => 'text'
    ], 
    'meta_title' => [
      'label' => 'Meta Title', 
      'type' => 'text'
    ], 
    'content' => [
      'label' => 'Content', 
      'type' => 'editor', 
      'source' => true
    ], 
    'video' => [
      'label' => 'Video', 
      'description' => 'Select a video file', 
      'type' => 'video', 
      'source' => true
    ], 
    'link' => $config->get('builder.link'), 
    'link_text' => [
      'label' => 'Link Text', 
      'description' => 'Set a different link text for this item.', 
      'source' => true, 
      'enable' => 'link'
    ], 
    'link_target' => [
      'label' => 'Link Target', 
      'type' => 'select', 
      'options' => [
        'Same Window' => '', 
        'New Window' => 'blank', 
        'Modal' => 'modal'
      ]
    ], 
    'lightbox_width' => [
      'attrs' => [
        'placeholder' => 'auto'
      ], 
      'enable' => 'link_target == \'modal\''
    ], 
    'lightbox_height' => [
      'attrs' => [
        'placeholder' => 'auto'
      ], 
      'enable' => 'link_target == \'modal\''
    ], 
    'position' => $config->get('builder.position'), 
    'position_left' => $config->get('builder.position_left'), 
    'position_right' => $config->get('builder.position_right'), 
    'position_top' => $config->get('builder.position_top'), 
    'position_bottom' => $config->get('builder.position_bottom'), 
    'position_z_index' => $config->get('builder.position_z_index'), 
    'margin' => $config->get('builder.margin'), 
    'margin_remove_top' => $config->get('builder.margin_remove_top'), 
    'margin_remove_bottom' => $config->get('builder.margin_remove_bottom'), 
    'maxwidth' => $config->get('builder.maxwidth'), 
    'maxwidth_breakpoint' => $config->get('builder.maxwidth_breakpoint'), 
    'block_align' => $config->get('builder.block_align'), 
    'block_align_breakpoint' => $config->get('builder.block_align_breakpoint'), 
    'block_align_fallback' => $config->get('builder.block_align_fallback'), 
    'text_align' => $config->get('builder.text_align'), 
    'text_align_breakpoint' => $config->get('builder.text_align_breakpoint'), 
    'text_align_fallback' => $config->get('builder.text_align_fallback'), 
    'animation' => $config->get('builder.animation'), 
    '_parallax_button' => $config->get('builder._parallax_button'), 
    'visibility' => $config->get('builder.visibility'), 
    'container_padding_remove' => $config->get('builder.container_padding_remove'), 
    'name' => $config->get('builder.name'), 
    'status' => $config->get('builder.status'), 
    'source' => $config->get('builder.source'), 
    'id' => $config->get('builder.id'), 
    'class' => $config->get('builder.cls'), 
    'attributes' => $config->get('builder.attrs'), 
    'css' => [
      'label' => 'CSS', 
      'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.el-image</code>, <code>.el-link</code>', 
      'type' => 'editor', 
      'editor' => 'code', 
      'mode' => 'css', 
      'attrs' => [
        'debounce' => 500
      ]
    ]
  ], 
  'fieldset' => [
    'default' => [
      'type' => 'tabs', 
      'fields' => [[
          'title' => 'Content', 
          'fields' => ['box_align', 'box_style', 'box_padding_top', 'box_padding_bottom', 'box_margin_top', 'box_margin_bottom', 'title', 'meta_title', 'content', 'video', 'link', 'link_text']
        ], [
          'title' => 'Settings', 
          'fields' => [[
              'label' => 'Image', 
              'type' => 'group', 
              'divider' => true, 
              'fields' => ['image_border', 'image_box_shadow', 'image_hover_box_shadow', 'image_box_decoration', 'image_box_decoration_inverse', 'image_svg_inline', 'image_svg_animate', 'image_svg_color']
            ], [
              'label' => 'Link', 
              'type' => 'group', 
              'divider' => true, 
              'fields' => ['link_target', [
                  'label' => 'Modal Width/Height', 
                  'description' => 'Set the width and height for the modal content, i.e. image, video or iframe.', 
                  'type' => 'grid', 
                  'width' => '1-2', 
                  'fields' => ['lightbox_width', 'lightbox_height']
                ]]
            ], [
              'label' => 'General', 
              'type' => 'group', 
              'fields' => ['position', 'position_left', 'position_right', 'position_top', 'position_bottom', 'position_z_index', 'margin', 'margin_remove_top', 'margin_remove_bottom', 'maxwidth', 'maxwidth_breakpoint', 'block_align', 'block_align_breakpoint', 'block_align_fallback', 'text_align', 'text_align_breakpoint', 'text_align_fallback', 'animation', '_parallax_button', 'visibility', 'container_padding_remove']
            ]]
        ], $config->get('builder.advanced')]
    ]
  ]
];
