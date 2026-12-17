<?php
/**
 * Homepage Hero (above the fold).
 *
 * Placed directly in templates/front-page.html. Content comes from the
 * "Homepage" options screen in wp-admin, not from block fields.
 * Layout and background are rendered here; the text and buttons are the
 * Vue island src/frontend/components/Hero.vue, with the same markup below
 * as the no-JS / editor fallback.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

// Project naming convention: camelCase template variables ($sectionTitle, $pageTitle, ...).
// phpcs:disable WordPress.NamingConventions.ValidVariableName, WordPress.NamingConventions.PrefixAllGlobals

use Starter\Core\Button;

defined( 'ABSPATH' ) || exit;

// Site title and tagline are the fallbacks when the hero fields are empty.
$pageTitle    = (string) get_bloginfo( 'name' );
$pageSubtitle = (string) get_bloginfo( 'description' );

$sectionTitle    = trim( (string) get_field( 'home_hero_title', 'option' ) );
$sectionTitle    = '' !== $sectionTitle ? $sectionTitle : $pageTitle;
$sectionSubtitle = trim( (string) get_field( 'home_hero_subtitle', 'option' ) );
$sectionSubtitle = '' !== $sectionSubtitle ? $sectionSubtitle : $pageSubtitle;

// Never saved (null) follows the field's default: full screen on.
$fullScreenRaw  = get_field( 'home_hero_full_screen', 'option' );
$isFullScreen   = null === $fullScreenRaw ? true : (bool) $fullScreenRaw;
$backgroundType = 'color' === get_field( 'home_hero_background_type', 'option' ) ? 'color' : 'image';
$backgroundId   = 'image' === $backgroundType ? (int) get_field( 'home_hero_background_image', 'option' ) : 0;
$backgroundHex  = 'color' === $backgroundType ? sanitize_hex_color( (string) get_field( 'home_hero_background_color', 'option' ) ) : null;

$buttons = array();
foreach ( (array) get_field( 'home_hero_buttons', 'option' ) as $row ) {
	$link = Button::link( $row['link'] ?? null );
	if ( null !== $link ) {
		$buttons[] = $link + array( 'variant' => Button::variant( $row['style'] ?? '' ) );
	}
}

$wrapperClasses = array( 'home-hero', 'alignfull' );
if ( $isFullScreen ) {
	$wrapperClasses[] = 'home-hero--full-screen';
}
if ( $backgroundId ) {
	$wrapperClasses[] = 'home-hero--has-image';
}

$wrapper = array( 'class' => implode( ' ', $wrapperClasses ) );
if ( $backgroundHex ) {
	$wrapper['style'] = '--home-hero-bg: ' . $backgroundHex . ';';
}

$islandProps = array(
	'sectionTitle'    => $sectionTitle,
	'sectionSubtitle' => $sectionSubtitle,
	'buttons'         => $buttons,
);
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $backgroundId ) : ?>
		<?php
		echo wp_get_attachment_image(
			$backgroundId,
			'full',
			false,
			array(
				'class'         => 'home-hero__media',
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
				'sizes'         => '100vw',
			)
		);
		?>
		<span class="home-hero__overlay" aria-hidden="true"></span>
	<?php endif; ?>

	<div class="home-hero__inner" data-vue="Hero" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<div class="home-hero__content">
			<h1 class="home-hero__title"><?php echo esc_html( $sectionTitle ); ?></h1>

			<?php if ( '' !== $sectionSubtitle ) : ?>
				<p class="home-hero__subtitle"><?php echo esc_html( $sectionSubtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $buttons ) : ?>
				<div class="home-hero__actions">
					<?php foreach ( $buttons as $button ) : ?>
						<a
							class="<?php echo esc_attr( Button::classes( $button['variant'], 'lg' ) ); ?>"
							href="<?php echo esc_url( $button['url'] ); ?>"
							<?php if ( $button['target'] ) : ?>
								target="_blank" rel="noopener noreferrer"
							<?php endif; ?>
						><?php echo esc_html( $button['title'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
