<?php
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="default-header-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="default-header-title">
                    <?php the_title();?>
                </h1>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto default-section">
            <?php the_content(); ?>
        </div>
    </div>
</div>

<?php get_template_part("about-the-issues");?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>