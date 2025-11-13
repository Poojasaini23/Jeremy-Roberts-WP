<?php get_header(); ?>

<main role="main">
    <!-- section -->
    <section>

        <div class="header-banner-image"
            style="background-image: url('<?php the_field("news_header_banner", "option");?>');">
            <img src="<?php the_field("news_header_banner", "option");?>" alt=""
                style="visibility: hidden; width: 100%;">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="header-banner-title">
                            <h1><?php the_field("news_header_title", "option");?></h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row news-section">
                <?php
                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                    $args = array(
                        'post_type' => 'news',
                        'order' => 'ASC',
                        'orderby' => 'ID',
                        'posts_per_page' => 4,
                        'paged' => $paged,
                    );

                    $the_query = new WP_Query($args);
                    if ($the_query->have_posts()) {
                        while ($the_query->have_posts()) {
                            $the_query->the_post(); ?>

                <div class="col-md-4 news-section-left">
                    <article>
                        <a href="<?php the_permalink();?>">
                            <div class="news-section-image">
                                <?php the_post_thumbnail();?>
                            </div>
                        </a>
                    </article>
                </div>
                <div class="col-md-8 blog-section-right">
                    <article>
                        <div class="news-section-left-description">
                            <h2 class="news-section-title"><?php the_title();?></h2>
                            <p><?php  echo wp_trim_words( get_the_content() ,40,null );?></p>
                            <div class="home-section-2-button">
                                <a href="<?php the_permalink();?>">Learn More</a>
                            </div>
                        </div>
                    </article>
                </div>
                <?php
                            }
                        } else {
                            // no posts found
                        }
                        /* Restore original Post Data */
                        wp_reset_postdata(); ?>
            </div>

            <?php get_template_part('pagination'); ?>
        </div>



    </section>
    <!-- /section -->
</main>

<?php get_footer(); ?>