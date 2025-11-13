<div class="container">
    <div class="row about-the-issues-section">
        <div class="col-md-12">
            <h2 class="about-the-issues-heading">
                <?php the_field("about_issues_section_heading");?>
            </h2>
        </div>
        <?php if ( have_rows('about_issues_section_repeater') ) : ?>
        <?php while( have_rows('about_issues_section_repeater') ) : the_row(); ?>
        <div class="col-md-4 about-the-issues-description">
            <div class="about-the-issues-repeater">
                <h3><?php the_sub_field("section_repeater_title");?></h3>
                <img src="<?php the_sub_field("section_repeater_image");?>" alt="small business advocate sa tx
">
                <div class="about-the-issues-button">
                    <a href="<?php the_sub_field("section_repeater_url");?>">
                        <?php the_sub_field("section_repeater_text");?>
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>