<?php

/**
 * The template for displaying 404 pages (not found)
 */

get_header();
?>

<main id="primary" class="site-main container py-5">
	<div class="row justify-content-center">
		<div class="col-md-8 text-center">
			<!-- أيقونة أو صورة -->
			<div class="mb-4">
				<i class="bi bi-exclamation-triangle-fill display-1 text-warning"></i>
			</div>

			<!-- العنوان -->
			<h1 class="display-4 fw-bold mb-3">

				<?php esc_html_e('404 - Page Not Found', 'ec-ashion'); ?>

			</h1>

			<!-- Description -->

			<p class="lead mb-4">

				<?php esc_html_e('Sorry, the page you are looking for is not available. It may have been deleted or no longer exists.', 'ec-ashion'); ?>

			</p>

			<!-- Back to Home Button -->

			<a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-dark btn-lg">

				<i class="bi bi-house-door-fill"></i> Back to Home

			</a>
		</div>
	</div>
</main>

<?php
get_footer();
