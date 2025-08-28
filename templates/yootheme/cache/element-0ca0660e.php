<?php // $file = D:/xampp8/htdocs/otherprojects/genesis-final/templates/yootheme_genesis/builder/color_model_gallery_item/element.json

return [
  '@import' => $filter->apply('path', './element.php', $file), 
  'name' => 'color_model_gallery_item', 
  'title' => 'Item', 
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
    'model_type' => [
      'label' => 'Model Type', 
      'description' => 'Select Model Type For Model Toggle', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        'Standard' => 'Standard', 
        'Sport' => 'Sport'
      ]
    ], 
    'glossary' => [
      'label' => 'Glossary', 
      'description' => 'Select a Glossary color.', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        'Vatna Gray' => 'Vatna Gray', 
        'Geneva Silver' => 'Geneva Silver', 
        'Kawah Blue' => 'Kawah Blue', 
        'Uyuni White' => 'Uyuni White', 
        'Savile Silver' => 'Savile Silver', 
        'Vik Black' => 'Vik Black', 
        'Tasman Blue' => 'Tasman Blue', 
        'Makalu Gray' => 'Makalu Gray', 
        'Cavendish Red' => 'Cavendish Red', 
        'Capri Blue' => 'Capri Blue', 
        'Hallasan Green' => 'Hallasan Green', 
        'Storr Green' => 'Storr Green', 
        'Ceres Blue' => 'Ceres Blue', 
        'Seres Blue' => 'Seres Blue', 
        'Mauna Red' => 'Mauna Red', 
        'Brooklyn Brown' => 'Brooklyn Brown', 
        'Tromsø Green' => 'Tromsø Green', 
        'Bering Blue' => 'Bering Blue'
      ]
    ], 
    'matte' => [
      'label' => 'Matte', 
      'description' => 'Select a Matte color.', 
      'type' => 'select', 
      'options' => [
        'None' => '', 
        'Bond Silver' => 'Bond Silver', 
        'Makalu Gray' => 'Makalu Gray', 
        'Burleigh Blue' => 'Burleigh Blue', 
        'Matterhorn White' => 'Matterhorn White', 
        'Storr Green' => 'Storr Green', 
        'Ceres Blue' => 'Ceres Blue', 
        'Seres Blue' => 'Seres Blue'
      ]
    ], 
    'color' => [
      'label' => 'Color', 
      'source' => true, 
      'type' => 'color'
    ], 
    'color_gradient_second' => [
      'label' => 'Color Gradient Second', 
      'source' => true, 
      'type' => 'color'
    ], 
    'bg_image' => [
      'label' => 'Background Image', 
      'type' => 'image', 
      'source' => true
    ], 
    'is_active_standard' => [
      'type' => 'checkbox', 
      'text' => 'Select Standard only one tab active'
    ], 
    'is_active_sport' => [
      'type' => 'checkbox', 
      'text' => 'Select Sport only one tab active'
    ], 
    'is_active_glossary' => [
      'type' => 'checkbox', 
      'text' => 'Select Glossary only one tab  active'
    ], 
    'is_active_matte' => [
      'type' => 'checkbox', 
      'text' => 'Select Matte only one tab  active'
    ], 
    'is_inversion_glossary' => [
      'type' => 'checkbox', 
      'text' => 'Select Glossary Inversion only for one entry'
    ], 
    'is_inversion_matte' => [
      'type' => 'checkbox', 
      'text' => 'Select Matte Inversion only for one entry'
    ], 
    'image' => [
      'label' => 'Image', 
      'type' => 'image', 
      'source' => true, 
      'show' => '!video', 
      'altRef' => '%name%_alt'
    ], 
    'image_sport' => [
      'label' => 'Sport Image', 
      'type' => 'image', 
      'source' => true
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
    'icon' => [
      'label' => 'Icon Name', 
      'source' => true
    ], 
    'content' => [
      'label' => 'Content', 
      'type' => 'editor', 
      'source' => true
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
          'fields' => ['title', 'model_type', 'glossary', 'matte', 'color', 'color_gradient_second', 'is_active_standard', 'is_active_sport', 'is_active_glossary', 'is_active_matte', 'is_inversion_glossary', 'is_inversion_matte', 'image', 'bg_image', 'image_sport', 'video', '_media', 'image_alt', 'meta', 'tab_title', 'content', 'link', 'link_text', 'light_image', 'tags', 'icon']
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
