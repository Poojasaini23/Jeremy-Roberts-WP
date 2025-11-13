<?php /* Template Name: contact */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="default-header-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto contact-title">
                <h1>
                    <?php the_field("contact_title");?>
                </h1>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto default-section">
            <div class="contact-section-image">
                <?php the_post_thumbnail();?>
            </div>
            <div class="contact-section-content">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>