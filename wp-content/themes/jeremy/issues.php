<?php /* Template Name: issues */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="header-banner-image" style="background-image: url('<?php the_field("section_banner_image");?>');">
    <img src="<?php the_field("section_banner_image");?>" alt="<?php the_field("section_banner_title");?>" style="visibility: hidden;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="header-banner-title">
                    <h1><?php the_field("section_banner_title");?></h1>
                </div>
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