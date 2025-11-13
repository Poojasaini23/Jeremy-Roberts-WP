<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="header-banner-image home-banner-image"
    style="background-image: url('<?php the_field("header_banner_image");?>');">
    <img src="<?php the_field("header_banner_image");?>" alt="Jeremy Roberts an experienced community leader" style="visibility: hidden;">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="header-banner-section">
                    <h1 class="header-title">
                        <span><?php the_field("header_banner_title");?></span>
                        <?php the_field("header_banner_heading");?>
                    </h1>
                </div>
            </div>
            <div class="col-lg-6 header-banner-description">
                <div class="header-banner-right-section header-banner-section">
                    <div class="header-border-section">
                        <?php the_field("header_banner_right_content");?>
                        <h2><?php the_field("header_banner_right_title");?></h2>
                        <div class="header-banner-form"><?php the_field("header_banner_right_form");?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="about-section-2 home-section-2">
    <div class="container">
        <div class="row fancy-section">
            <div class="col-md-6 fancy-section-left">
                <img src="<?php the_field("section_2_top_image");?>" alt="Icommunity outreach san antonio">
                <div class="email-card-paly">
                    <a data-fancybox href="<?php the_field("section_2_top_image_url");?>" class="glightbox play-btn"></a>
                </div>
            </div>
            <div class="col-md-6 fancy-section-right">
                <div class="fancy-section-content">
                    <?php the_field("section_2_top_content");?>
                </div>
                <div class="home-section-2-button">
                    <a href="<?php the_field("section_2_top_url");?>">
                        <?php the_field("section_2_top_text");?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row home-section-2-bottom">
            <div class="col-md-6 home-section-2-left">
                <div class="home-section-2-description">
                    <h2><?php the_field("section_2_title");?></h2>
                    <?php the_field("section_2_content");?>
                    <div class="home-section-2-button">
                        <a href="<?php the_field("section_2_text_url");?>">
                            <?php the_field("section_2_text");?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 home-section-2-right">
                <div class="row">
                    <div class="col-6 home-section-2-images">
                        <img class="home-section-2-image-1" src="<?php the_field("section_2_image1");?>" alt="Jeremy Roberts A business outreach specialist san antonio ">
                    </div>
                    <div class="col-6 home-section-2-images">
                        <img class="home-section-2-image-2" src="<?php the_field("section_2_image2");?>" alt="Jeremy Roberts A community safety consultant 
in San Antonio">
                        <img class="home-section-2-image-3" src="<?php the_field("section_2_image3");?>" alt="Jeremy Roberts A small business commissioner in san antonio 
">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_template_part("about-the-issues");?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>