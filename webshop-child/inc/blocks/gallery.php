<?php

?>

<div class="album-wrap" id="album-wrap">

    <?php
    $images = get_field('gallery');
    if( $images ): ?>
        <?php foreach( $images as $image ): ?>
            <a data-fancybox="gallery" data-src="<?php echo $image['url'] ?>" class="f-carousel__slide album-item fancybox text-center" data-thumb-src="<?php echo $image['url'] ?>">
                <img data-src="<?php echo $image['url']; ?>" data-lazy-src="<?php echo $image['url'] ; ?>" alt="Gallery img" class="lazy-load-img" loading="lazy">
            </a>
        <?php endforeach; ?>
    <?php endif; ?>



</div>
