<?php
/**
 * Template Name: Attachment Quiz Result
 *
 * Dedicated result page for the mini attachment & love pattern test.
 *
 * @package ColorMag
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

/**
 * Hook: colormag_before_body_content.
 */
do_action( 'colormag_before_body_content' );

// Read quiz answers from query string.
$answers_raw = array(
	'q1' => isset( $_GET['q1'] ) ? sanitize_text_field( wp_unslash( $_GET['q1'] ) ) : '',
	'q2' => isset( $_GET['q2'] ) ? sanitize_text_field( wp_unslash( $_GET['q2'] ) ) : '',
	'q3' => isset( $_GET['q3'] ) ? sanitize_text_field( wp_unslash( $_GET['q3'] ) ) : '',
);

$counts = array(
	'secure'   => 0,
	'anxious'  => 0,
	'avoidant' => 0,
);

foreach ( $answers_raw as $value ) {
	if ( isset( $counts[ $value ] ) ) {
		$counts[ $value ] ++;
	}
}

$total_answered = array_sum( $counts );

// Decide dominant style.
$dominant       = '';
$result_heading = '';
$result_label   = '';
$result_body    = '';
$result_notes   = '';

if ( $total_answered < 3 ) {
	$result_heading = 'Please complete the test first';
	$result_body    = 'It looks like some answers are missing or the link was opened directly. '
		. 'Go back to the main test page, answer all three questions and then view your result here.';
} else {
	$dominant = 'secure';

	if ( $counts['anxious'] >= $counts['secure'] && $counts['anxious'] >= $counts['avoidant'] ) {
		$dominant = 'anxious';
	} elseif ( $counts['avoidant'] >= $counts['secure'] && $counts['avoidant'] >= $counts['anxious'] ) {
		$dominant = 'avoidant';
	}

	if ( 'secure' === $dominant ) {
		$result_label   = 'Leaning Secure Attachment';
		$result_heading = 'You show signs of a more secure way of loving';
		$result_body    = 'From this very short snapshot, you seem able to stay connected in conflict, enjoy closeness '
			. 'and repair after misunderstandings. That does not mean things are always easy – but it suggests you hold '
			. 'a basic trust that love can be stable and safe.';
		$result_notes   = 'Focus your growth on refining communication skills, honouring your own needs while staying '
			. 'open to your partner&apos;s needs, and choosing relationships that match the level of safety you can offer.';
	} elseif ( 'anxious' === $dominant ) {
		$result_label   = 'Anxious‑leaning Attachment';
		$result_heading = 'Your love style may lean toward anxious attachment';
		$result_body    = 'These answers suggest that when you care deeply, you may also feel a lot of fear – fear of being '
			. 'left, ignored or replaced. You might overthink messages, chase reassurance or find it hard to relax when the '
			. 'relationship feels uncertain.';
		$result_notes   = 'Growth work for you often includes soothing your nervous system, building self‑worth separate from '
			. 'any partner, and learning to choose people who meet you halfway instead of feeding old fears.';
	} else {
		$result_label   = 'Avoidant‑leaning Attachment';
		$result_heading = 'Your love style may lean toward avoidant attachment';
		$result_body    = 'Your answers point to a strategy of staying safe by staying slightly distant. When closeness or conflict '
			. 'intensifies, you may shut down, go into your head or feel an urge to pull away rather than talk it through.';
		$result_notes   = 'Growth work for you often includes learning to stay present in vulnerable moments, expressing '
			. 'needs out loud instead of withdrawing, and discovering that emotional intimacy can feel spacious instead of suffocating.';
	}
}

?>

<div class="cm-quiz-result-page">
	<div class="cm-container-psychology">
		<section class="cm-quiz-result-hero">
			<p class="cm-quiz-result-kicker">Attachment & love pattern snapshot</p>
			<h1 class="cm-quiz-result-title">
				<?php echo esc_html( $result_heading ); ?>
			</h1>

			<?php if ( $dominant ) : ?>
				<div class="cm-quiz-result-pill">
					<span class="cm-quiz-result-pill-icon">♥</span>
					<span class="cm-quiz-result-pill-label">
						<?php echo esc_html( $result_label ); ?>
					</span>
				</div>
			<?php endif; ?>
		</section>

		<section class="cm-quiz-result-body">
			<div class="cm-quiz-result-main">
				<p class="cm-quiz-result-text">
					<?php echo wp_kses_post( wpautop( $result_body ) ); ?>
				</p>

				<?php if ( $result_notes ) : ?>
					<div class="cm-quiz-result-notes">
						<h2>How to use this insight</h2>
						<p>
							<?php echo wp_kses_post( $result_notes ); ?>
						</p>
						<p class="cm-quiz-result-disclaimer">
							This mini test is an educational tool only. It cannot diagnose, label or replace therapy,
							but it can give language to patterns you may already feel – and point to where deeper work
							could be life‑changing.
						</p>
					</div>
				<?php endif; ?>
			</div>

			<aside class="cm-quiz-result-sidebar">
				<div class="cm-quiz-result-card">
					<h3>Turn insight into change</h3>
					<p>
						Reading about your pattern is a powerful first step. The next step is having a safe, structured
						space to explore your story in depth and build new ways of relating.
					</p>
					<ul>
						<li>Bring one current or past relationship into a focused session.</li>
						<li>Map the key moments where your pattern shows up.</li>
						<li>Leave with 2–3 concrete practices to try immediately.</li>
					</ul>
					<a class="cm-btn cm-btn-primary cm-quiz-result-cta" href="<?php echo esc_url( home_url( '/booking' ) ); ?>">
						Book a 1:1 session
					</a>
				</div>

				<div class="cm-quiz-result-card cm-quiz-result-card-secondary">
					<h3>Explore more tests</h3>
					<p>
						Grow a complete picture of how you love and attach using multiple lenses.
					</p>
					<ul>
						<li>Personality‑style test (MBTI‑inspired) for how you process emotions.</li>
						<li>Love languages check‑in for how you give and receive affection.</li>
						<li>Self‑worth & boundaries snapshot to see where you over‑stretch.</li>
					</ul>
					<a class="cm-quiz-result-link" href="<?php echo esc_url( home_url( '#tests' ) ); ?>">
						Back to all tests on the main page
					</a>
				</div>
			</aside>
		</section>

		<div class="cm-quiz-result-footer-links">
			<a href="<?php echo esc_url( home_url( '#quiz' ) ); ?>" class="cm-quiz-result-link">
				← Take the test again
			</a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="cm-quiz-result-link">
				Back to home
			</a>
		</div>
	</div>
</div>

<?php
/**
 * Hook: colormag_after_body_content.
 */
do_action( 'colormag_after_body_content' );

get_footer();
?>

