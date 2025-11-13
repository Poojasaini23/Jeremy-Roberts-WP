<?php /* Template Name: About Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="header-banner-image" style="background-image: url('<?php the_field("header_banner_image");?>');">
    <img src="<?php the_field("header_banner_image");?>" alt="Meet Jeremy Roberts team" style="visibility: hidden;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="header-banner-title about-header-title">
                    <h1><?php the_field("header_banner_title");?></h1>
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

<div class="about-section-2">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto about-section-2-description">
                <h2><?php the_field("section_2_title");?></h2>
                <?php the_field("section_2_description");?>
            </div>
        </div>
    </div>
</div>

<?php get_template_part("about-the-issues");?>


<?php endwhile;
endif; ?>
<?php get_footer() ?>