<!-- footer -->
<?php wp_footer(); ?>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-5 footer-logo">
                <a class="navbar-brand footer-logo-image" href="<?php echo get_home_url(); ?>">
                    <img src="<?php the_field("footer_logo", "options"); ?>"
                        alt="Jeremy Roberts A True Community Leader Logo" />
                </a>

                <div class="socia-site-icons row">
                    <?php $Case = get_field('footer_social_icon_repeater', "options");
                    if (is_array($Case)) {
                        foreach ($Case as $Case_list) {
                    ?>
                    <div class="social-icon-app">
                        <a target="_blank" href="<?php echo $Case_list['icon_url']; ?>">
                            <?php echo $Case_list['icon']; ?>
                        </a>
                    </div>
                    <?php
                        }
                    }
                    ?>

                </div>
            </div>
            <div class="col-md-7 footer-description">
                <div class="row footer-right-section">
                    <div class="col-md-4 footer-menu">
                        <div class="footer-title">
                            <?php the_field("footer_title", "options"); ?>
                        </div>
                        <?php
                                $defaults = array(
                                    'menu' => 'footer menu',
                                    'menu_class' => 'nav navbar-nav'
                                );
                                wp_nav_menu($defaults);
                            ?>
                    </div>
                    <div class="col-md-3 footer-menu">
                        <div class="footer-title">
                            <?php the_field("footer_title_2", "options"); ?>
                        </div>
                        <?php
                                $defaults = array(
                                    'menu' => 'footer menu 1',
                                    'menu_class' => 'nav navbar-nav'
                                );
                                wp_nav_menu($defaults);
                            ?>
                    </div>
                    <div class="col-md-5 footer-button-section">
                        <div class="footer-right-button">
                            <a target="_blank" href="<?php the_field("footer_button_url", "options"); ?>">
                                <?php the_field("footer_button_text", "options"); ?>
                            </a>
                        </div>
                        <div class="footer-right-button-2">
                            <a target="_blank" href="<?php the_field("footer_button_url_2", "options"); ?>">
                                <?php the_field("footer_button_text_2", "options"); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row footer-bottom-section">
                    <div class="col-md-7 footer-bottom-left">
                        <?php the_field("footer_left_content", "options"); ?>
                    </div>
                    <div class="col-md-5 footer-bottom-right">
                        <a target="_blank" class="footer-bottom-menu"
                            href="<?php the_field("footer_right_title_url", "options"); ?>">
                            <?php the_field("footer_right_title_1", "options"); ?>
                        </a>
                        <a target="_blank" class="footer-bottom-menu-2"
                            href="<?php the_field("footer_right_title_url_2", "options"); ?>">
                            <?php the_field("footer_right_title_2", "options"); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>

</html>