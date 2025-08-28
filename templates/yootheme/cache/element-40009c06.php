<?php // $file = D:/xampp8/htdocs/otherprojects/genesis-final/templates/yootheme_genesis/builder/gallery_item_overview/element.json

return [
  '@import' => $filter->apply('path', './element.php', $file), 
  'name' => 'gallery_item_overview', 
  'title' => 'Exterior Gallery Item', 
  'width' => 500, 
  'placeholder' => [
    'props' => [
      'image' => $filter->apply('url', '~yootheme/theme/assets/images/element-image-placeholder.png', $file), 
      'video' => '', 
      'title' => 'Title', 
      'meta' => '', 
      'content' => '', 
      'hover_image' => ''
    ]
  ], 
  'templates' => [
    'render' => $filter->apply('path', './templates/template.php', $file), 
    'content' => $filter->apply('path', './templates/content.php', $file)
  ], 
  'fields' => [
    'image' => [
      'label' => 'Image', 
      'type' => 'image', 
      'source' => true, 
      'show' => '!video', 
      'altRef' => '%name%_alt'
    ], 
    'video' => [
      'label' => 'Video', 
      'description' => 'Select a video file or enter a link from <a href="https://www.youtube.com" target="_blank">YouTube</a> or <a href="https://vimeo.com" target="_blank">Vimeo</a>.', 
      'type' => 'video', 
      'source' => true, 
      'show' => '!image'
    ], 
    '_media' => [
      'type' => 'button-panel', 
      'panel' => 'builder-gallery-item-media', 
      'text' => 'Edit Settings', 
      'show' => 'image || video'
    ], 
    'image_alt' => [
      'label' => 'Image Alt', 
      'source' => true, 
      'show' => 'image && !video'
    ], 
    'title' => [
      'label' => 'Title', 
      'source' => true
    ], 
    'tab_title' => [
      'label' => 'Tab Title', 
      'source' => true
    ], 
    'meta' => [
      'label' => 'Meta', 
      'source' => true
    ], 
    'overview_1_title' => [
      'label' => 'Overview 1 Title', 
      'type' => 'text'
    ], 
    'overview_1_description' => [
      'label' => 'Overview 1 Description', 
      'type' => 'editor'
    ], 
    'overview_2_title' => [
      'label' => 'Overview 2 Title', 
      'type' => 'text'
    ], 
    'overview_2_description' => [
      'label' => 'Overview 2 Description', 
      'type' => 'editor'
    ], 
    'overview_3_title' => [
      'label' => 'Overview 3 Title', 
      'type' => 'text'
    ], 
    'overview_3_description' => [
      'label' => 'Overview 3 Description', 
      'type' => 'editor'
    ], 
    'layout_type' => [
      'label' => 'Layout Type', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        'b' => 'b', 
        'c' => 'c'
      ], 
      'source' => true
    ], 
    'small_image' => [
      'label' => 'Small Image', 
      'type' => 'image', 
      'source' => true
    ], 
    'small_image2' => [
      'label' => 'Small Image Second', 
      'type' => 'image', 
      'source' => true, 
      'show' => 'layout_type==\'c\''
    ], 
    'image2' => [
      'label' => 'Second Image', 
      'type' => 'image', 
      'source' => true, 
      'show' => 'layout_type==\'c\''
    ], 
    'icon' => [
      'label' => 'Icon Name', 
      'source' => true
    ], 
    'is_terrain' => [
      'type' => 'checkbox', 
      'text' => 'Check to Show Terrain Content'
    ], 
    'content' => [
      'label' => 'Content', 
      'type' => 'editor', 
      'source' => true
    ], 
    'second_title' => [
      'label' => 'Second Title', 
      'description' => 'Use For Big Quote Image Section', 
      'source' => true
    ], 
    'sub_content' => [
      'label' => 'Sub Content', 
      'description' => 'Use For Big Quote Image Section', 
      'type' => 'editor', 
      'source' => true
    ], 
    'color' => [
      'label' => 'Color', 
      'description' => 'Color Section', 
      'type' => 'color'
    ], 
    'color_secondary' => [
      'label' => 'Color', 
      'description' => 'Color Secondary', 
      'type' => 'color'
    ], 
    'link' => $config->get('builder.link'), 
    'link_text' => [
      'label' => 'Link Text', 
      'description' => 'Set a different link text for this item.', 
      'source' => true, 
      'enable' => 'link'
    ], 
    'light_image' => [
      'label' => 'Light Box  Image', 
      'description' => 'Select an  image that appears on Light Box.', 
      'type' => 'image', 
      'source' => true
    ], 
    'tags' => [
      'label' => 'Tags', 
      'description' => 'Enter a comma-separated list of tags, for example, <code>blue, white, black</code>.', 
      'source' => true
    ], 
    'text_color' => [
      'label' => 'Text Color', 
      'description' => 'Set a different text color for this item.', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        'Light' => 'light', 
        'Dark' => 'dark'
      ], 
      'source' => true
    ], 
    'template_type' => [
      'label' => 'Template Type', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        360 => '360'
      ], 
      'source' => true
    ], 
    'appear_index' => [
      'label' => 'Canvas Text Appear Index', 
      'source' => true, 
      'show' => 'template_type==\'360\''
    ], 
    'disappear_index' => [
      'label' => 'Canvas Text Disappear Index', 
      'source' => true, 
      'show' => 'template_type==\'360\''
    ], 
    'end_frame' => [
      'label' => 'Canvas Text End Frame', 
      'source' => true, 
      'show' => 'template_type==\'360\''
    ], 
    'start_frame' => [
      'label' => 'Canvas Text Start Index', 
      'source' => true, 
      'show' => 'template_type==\'360\''
    ], 
    'model_type' => [
      'label' => 'Model Type', 
      'description' => 'Set Model Type', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        'standard' => 'standard', 
        'sport' => 'sport'
      ], 
      'source' => true
    ], 
    'text_color_hover' => [
      'type' => 'checkbox', 
      'text' => 'Inverse the text color on hover'
    ], 
    'status' => $config->get('builder.statusItem'), 
    'source' => $config->get('builder.source')
  ], 
  'fieldset' => [
    'default' => [
      'type' => 'tabs', 
      'fields' => [[
          'title' => 'Content', 
          'fields' => ['image', 'video', '_media', 'image_alt', 'overview_1_title', 'overview_1_description', 'overview_2_title', 'overview_2_description', 'overview_3_title', 'overview_3_description']
        ], [
          'title' => 'Settings', 
          'fields' => [[
              'label' => 'Overlay', 
              'type' => 'group', 
              'fields' => ['text_color', 'text_color_hover']
            ]]
        ], $config->get('builder.advancedItem')]
    ]
  ], 
  'panels' => [
    'builder-gallery-item-media' => [
      'title' => 'Image/Video', 
      'width' => 500, 
      'fields' => [
        'media_background' => [
          'label' => 'Background Color', 
          'description' => 'Use the background color in combination with blend modes.', 
          'type' => 'color'
        ], 
        'media_blend_mode' => [
          'label' => 'Blend Mode', 
          'description' => 'Determine how the image or video will blend with the background color.', 
          'type' => 'select', 
          'options' => [
            'Normal' => '', 
            'Multiply' => 'multiply', 
            'Screen' => 'screen', 
            'Overlay' => 'overlay', 
            'Darken' => 'darken', 
            'Lighten' => 'lighten', 
            'Color-dodge' => 'color-dodge', 
            'Color-burn' => 'color-burn', 
            'Hard-light' => 'hard-light', 
            'Soft-light' => 'soft-light', 
            'Difference' => 'difference', 
            'Exclusion' => 'exclusion', 
            'Hue' => 'hue', 
            'Saturation' => 'saturation', 
            'Color' => 'color', 
            'Luminosity' => 'luminosity'
          ], 
          'enable' => 'media_background'
        ], 
        'media_overlay' => [
          'label' => 'Overlay Color', 
          'description' => 'Set an additional transparent overlay to soften the image or video.', 
          'type' => 'color'
        ]
      ], 
      'fieldset' => [
        'default' => [
          'fields' => ['media_background', 'media_blend_mode', 'media_overlay']
        ]
      ]
    ]
  ]
];
