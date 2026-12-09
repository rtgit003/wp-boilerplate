<?php
/**
 * Comments on posts (only when comments are open).
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="h4"><?php echo esc_html( sprintf( _n( '%s comentariu', '%s comentarii', get_comments_number(), 'boilerplate' ), number_format_i18n( get_comments_number() ) ) ); ?></h2>
		<ol class="comment-list list-unstyled">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'class_submit' => 'btn btn-primary' ) ); ?>
</section>
