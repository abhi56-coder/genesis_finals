<?php

$el = $this->el('div', [

    'uk-accordion' => [
        'multiple: {multiple};',
        'collapsible: {0};' => $props['collapsible'] ? 'true' : 'false',
    ],

]);


?>

<?= $el($props, $attrs) ?>
    <div class="el-item">
        <div id="<?php echo str_replace('#','',$attrs['data-id']) ?>" class="slidorion <?php echo ($props['accordion_layout']=='right' ? 'reverse-direction' : '') ?>">
                
                <div class="slider">
                 <?php foreach ($children as $child) : ?>
                    <div class="slide">
                        <img src="<?php echo  $child->props['image'] ?>" alt="<?php echo $child->props['image_alt'] ?>">
                    </div>
                    <?php endforeach ?>    
                </div>
             
                <div class="accordion">
                    <?php if(!empty($props['accordion_title'])){ ?>
                        <h2><?php echo $props['accordion_title'] ?></h2>
                    <?php } ?>    
                    <?php foreach ($children as $child) : ?>
            			<div class="header"><?= $child->props['title'] ?></div>
            			<div class="content slidorion-content">
            				<?php if ($child->props['content']) : ?>
                                <div><?= $child->props['content'] ?></div>
                            <?php endif ?>
            			</div>
            		<?php endforeach ?>  	
        		</div>	
                
                
           
        </div>
    </div>    
    <?php /*foreach ($children as $child) :

        $content = $this->el('div', [

            'class' => [
                'uk-accordion-content',
                'uk-margin-remove-first-child' => !$child->props['image'] || !in_array($props['image_align'], ['left', 'right']),
            ],

        ]);

    ?>
    <div class="el-item">

        <a class="el-title uk-accordion-title" href="#"><?= $child->props['title'] ?></a>

        <?= $content($props) ?>
            <?= $builder->render($child, ['element' => $props]) ?>
        <?= $content->end() ?>

    </div>
    <?php endforeach*/ ?>

</div>
 <script>
jQuery(document).ready(function($){
    
		$("#<?php echo str_replace('#','',$attrs['data-id']) ?>").slidorion({
			autoPlay :false,
			effect: 'slideLeft'
		});
	});
</script>
