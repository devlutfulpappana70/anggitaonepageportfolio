<?php

get_header();



//custom header
if (class_exists('Kirki')) {
	do_action('anggita-custom-header', 'anggita_header_start');
} else { ?>

<!--Fall back if no kirki plugin installed-->
<!--HOME START-->
<div class="default-header clearfix">
    <!--HEADER START-->
    <?php get_template_part('loop/menu', 'normal'); ?>
    <!--HEADER END-->
</div>
<!--/home end-->
<!--HOME END-->

<?php }  ?>


<div class="content blog-wrapper">
    <div class="container-fluid clearfix">
        <div class="row clearfix">
            <div class="blog-content
			<?php if (function_exists('dynamic_sidebar')) {
				if (is_active_sidebar('default-sidebar')) {
					echo 'col-md-8';
				} else {
					echo 'col-md-12';
				}
			} ?>">
                <?php while (have_posts()) : the_post();
					get_template_part('loop/loop', 'post');
				endwhile ?>

                <ul class="pagination clearfix">
                    <li><?php previous_posts_link(esc_html__('Previous Page', 'anggita')); ?></li>
                    <li><?php next_posts_link(esc_html__('Next Page', 'anggita')); ?> </li>
                </ul>

                <div class="spacing40 clearfix"></div>
            </div>
            <!--/.col-md-8-->

            <?php if (function_exists('dynamic_sidebar')) {
				if (is_active_sidebar('default-sidebar')) {
					get_sidebar();
				}
			} ?>

        </div>
        <!--/.row-->
    </div>
    <!--/.container-->
</div>
<!--/.blog-wrapper-->



<?php
//custom footer
if (class_exists('Kirki')) {
	do_action('anggita-custom-footer', 'anggita_footer_start');
} else {
	//fallback if no kirki installed
	get_template_part('loop/bottom', 'footer');
} ?>



<?php get_footer(); ?>