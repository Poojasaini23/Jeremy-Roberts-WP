<?php get_header(); ?>

	<main role="main">
		<!-- section -->
		<section class="container">
            <div class="row">
                <div class="col-sm-7">
                    <!-- article -->
                    <article id="post-404">
<div style="padding-top: 40px;padding-bottom: 40px;">
                        <h1><?php _e( '404 Page Not found', 'html5blank' ); ?></h1>
                        <p>Sorry! We cannot find the page you were looking for. It may be that you have typed in a page that no longer exists or have made a mistake when typing the URL.</p> 
<p>Here are some links that you might find useful:</p>
<?php wp_nav_menu(array('main_nav' => 'main nav menu','menu_class'=> 'error-menu','menu'=> 'Main Menu')); ?>

</div>
                    </article>
                    <!-- /article -->
                </div>

            </div>
		</section>
		<!-- /section -->
	</main>

<?php get_footer(); ?>