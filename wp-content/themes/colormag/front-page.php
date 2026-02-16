<?php
/**
 * Custom front page template for psychology & love website (English).
 *
 * A high-converting landing page focused on
 * psychology, self‑discovery and relationship coaching.
 *
 * @package ColorMag
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

/**
 * Basic WebSite schema for better SEO.
 */
$cm_front_page_schema = array(
	'@context'    => 'https://schema.org',
	'@type'       => 'WebSite',
	'url'         => home_url( '/' ),
	'name'        => get_bloginfo( 'name' ),
	'description' => get_bloginfo( 'description' ),
	'inLanguage'  => get_bloginfo( 'language' ),
);
?>

<script type="application/ld+json">
<?php echo wp_json_encode( $cm_front_page_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ); ?>
</script>

<?php
/**
 * Hook: colormag_before_body_content.
 */
do_action( 'colormag_before_body_content' );
?>

<div class="cm-front-page-psychology">

	<?php if ( current_user_can( 'manage_options' ) ) : ?>
		<a class="cm-admin-badge" href="<?php echo esc_url( admin_url() ); ?>">
			Admin panel
		</a>
	<?php endif; ?>

	<section id="top" class="cm-hero-psychology">
		<div class="cm-container-psychology cm-hero-layout">
			<div class="cm-hero-text">
				<h1 class="cm-hero-title">
					Love & Psychology Coaching Studio
				</h1>
				<p class="cm-hero-subtitle">
					Build healthier relationships, understand your patterns in love, and feel emotionally safe
					again – with science‑based psychology and warm, human support.
				</p>

				<div class="cm-hero-cta">
					<a href="<?php echo esc_url( home_url( '/booking' ) ); ?>" class="cm-btn cm-btn-primary">
						Book a 1:1 session
					</a>
				</div>

				<ul class="cm-hero-benefits">
					<li>Evidence‑based psychology for love, dating and long‑term relationships.</li>
					<li>Clear plans and practical tools instead of vague advice.</li>
					<li>Designed to be friendly, beautiful and conversion‑focused.</li>
				</ul>
			</div>

			<div class="cm-hero-highlight">
				<div class="cm-hero-highlight-box">
					<p class="cm-hero-highlight-kicker">Your love story can change</p>
					<p class="cm-hero-highlight-text">
						We help you understand why you repeat the same patterns in love, heal old wounds,
						and create relationships that feel secure, exciting and deeply connected.
					</p>
				</div>
			</div>
		</div>
	</section>

	<section id="programs" class="cm-section-psychology cm-section-programs">
		<div class="cm-container-psychology">
			<header class="cm-section-header">
				<h2 class="cm-section-title">Coaching programs that actually move you forward</h2>
				<p class="cm-section-subtitle">
					Whether you are healing from a breakup, trying to save a relationship, or learning to choose
					better partners, these plans are built to be clear, attractive and results‑driven.
				</p>
			</header>

			<div class="cm-programs-grid">
				<article class="cm-pricing-card">
					<h3 class="cm-pricing-title">Breakup Recovery Blueprint</h3>
					<p class="cm-pricing-tagline">Turn heartbreak into a clean, confident new chapter.</p>
					<ul class="cm-pricing-list">
						<li>Stop obsessive overthinking and “what if” loops.</li>
						<li>Detach with dignity instead of chasing or begging.</li>
						<li>Rebuild self‑esteem so the next relationship starts healthier.</li>
					</ul>
					<p class="cm-pricing-price">From $<span>199</span></p>
					<a href="<?php echo esc_url( home_url( '/programs/breakup-recovery' ) ); ?>" class="cm-btn cm-btn-primary">
						View details
					</a>
				</article>

				<article class="cm-pricing-card cm-pricing-card-featured">
					<div class="cm-pricing-pill">Most Popular</div>
					<h3 class="cm-pricing-title">Couples Deep‑Dive Intensive</h3>
					<p class="cm-pricing-tagline">Repair trust, communication and emotional intimacy together.</p>
					<ul class="cm-pricing-list">
						<li>Structured sessions for both partners – not random conversations.</li>
						<li>Tools to de‑escalate fights and speak so you feel heard.</li>
						<li>Custom action plan between sessions to keep momentum.</li>
					</ul>
					<p class="cm-pricing-price">From $<span>349</span></p>
					<a href="<?php echo esc_url( home_url( '/programs/couples-intensive' ) ); ?>" class="cm-btn cm-btn-primary">
						Apply for a spot
					</a>
				</article>

				<article class="cm-pricing-card">
					<h3 class="cm-pricing-title">Self‑Discovery & Attachment Lab</h3>
					<p class="cm-pricing-tagline">Understand your patterns before you repeat them again.</p>
					<ul class="cm-pricing-list">
						<li>Attachment style mapping and core belief work.</li>
						<li>Gentle exploration of childhood dynamics and past partners.</li>
						<li>Personal roadmap for secure, grounded love.</li>
					</ul>
					<p class="cm-pricing-price">From $<span>249</span></p>
					<a href="<?php echo esc_url( home_url( '/programs/self-discovery' ) ); ?>" class="cm-btn cm-btn-primary">
						Start your journey
					</a>
				</article>
			</div>
		</div>
	</section>

	<section id="tests" class="cm-section-psychology cm-section-tests">
		<div class="cm-container-psychology">
			<header class="cm-section-header">
				<h2 class="cm-section-title">Psychology & personality tests</h2>
				<p class="cm-section-subtitle">
					Choose a test to explore your patterns in love, attachment and self‑worth. Each test opens
					on its own page with multiple questions and a professional, conversion‑ready result screen.
				</p>
			</header>

			<div class="cm-tests-grid">
				<article class="cm-test-card">
					<h3 class="cm-test-title">Attachment Style Test</h3>
					<p class="cm-test-text">
						Discover whether you tend to be secure, anxious or avoidant in love – and how that
						shows up in your current relationships.
					</p>
					<div class="cm-test-footer">
						<span class="cm-test-tag">Emotional safety</span>
						<a href="<?php echo esc_url( home_url( '/start-test' ) ); ?>" class="cm-test-link">
							Start test
						</a>
					</div>
				</article>

				<article class="cm-test-card">
					<h3 class="cm-test-title">MBTI‑style Personality Snapshot</h3>
					<p class="cm-test-text">
						Create an MBTI‑inspired test that explains how your personality type tends to love,
						process conflict and recharge after emotional stress.
					</p>
					<div class="cm-test-footer">
						<span class="cm-test-tag">MBTI</span>
						<a href="<?php echo esc_url( home_url( '/mbti-love-test' ) ); ?>" class="cm-test-link">
							Start test
						</a>
					</div>
				</article>

				<article class="cm-test-card">
					<h3 class="cm-test-title">Love Languages Mini Quiz</h3>
					<p class="cm-test-text">
						Help users quickly see which types of affection make them feel most loved, and
						how to ask for those needs clearly.
					</p>
					<div class="cm-test-footer">
						<span class="cm-test-tag">Love languages</span>
						<a href="<?php echo esc_url( home_url( '/love-languages-test' ) ); ?>" class="cm-test-link">
							Start test
						</a>
					</div>
				</article>

				<article class="cm-test-card">
					<h3 class="cm-test-title">Self‑Worth & Boundaries Check‑In</h3>
					<p class="cm-test-text">
						Show users whether they tend to overgive, people‑please, or disappear emotionally
						when things get hard – then invite them into coaching.
					</p>
					<div class="cm-test-footer">
						<span class="cm-test-tag">Self‑esteem</span>
						<a href="<?php echo esc_url( home_url( '/boundaries-test' ) ); ?>" class="cm-test-link">
							Start test
						</a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section id="articles" class="cm-section-psychology cm-section-articles">
		<div class="cm-container-psychology">
			<header class="cm-section-header">
				<h2 class="cm-section-title">Latest articles on love & psychology</h2>
				<p class="cm-section-subtitle">
					Publish consistent, SEO‑friendly content around relationships, self‑knowledge and emotional
					health to attract, educate and warm up potential clients.
				</p>
			</header>

			<?php
			$cm_articles_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => 6,
					'ignore_sticky_posts' => true,
				)
			);

			if ( $cm_articles_query->have_posts() ) :
				?>
				<div class="cm-articles-grid">
					<?php
					while ( $cm_articles_query->have_posts() ) :
						$cm_articles_query->the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'cm-article-card' ); ?>>
							<a href="<?php the_permalink(); ?>" class="cm-article-thumb" aria-label="<?php the_title_attribute(); ?>">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'medium_large' );
								}
								?>
							</a>

							<div class="cm-article-content">
								<?php
								$categories_list = get_the_category_list( ', ' );
								if ( $categories_list ) :
									?>
									<div class="cm-article-categories">
										<?php echo wp_kses_post( $categories_list ); ?>
									</div>
								<?php endif; ?>

								<h3 class="cm-article-title">
									<a href="<?php the_permalink(); ?>">
										<?php the_title(); ?>
									</a>
								</h3>

								<div class="cm-article-meta">
									<span class="cm-article-date">
										<?php echo esc_html( get_the_date() ); ?>
									</span>
								</div>

								<p class="cm-article-excerpt">
									<?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?>
								</p>

								<a class="cm-article-read-more" href="<?php the_permalink(); ?>">
									Read article
								</a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<p class="cm-no-articles">
					No articles published yet. Start posting from “Posts → Add New” in your WordPress dashboard.
				</p>
			<?php endif; ?>

			<?php
			$cm_blog_page_id = get_option( 'page_for_posts' );
			if ( $cm_blog_page_id ) :
				?>
				<div class="cm-section-footer">
					<a class="cm-btn cm-btn-outline" href="<?php echo esc_url( get_permalink( $cm_blog_page_id ) ); ?>">
						View all articles
					</a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section id="community" class="cm-section-psychology cm-section-community">
		<div class="cm-container-psychology cm-community-layout">
			<div class="cm-community-poll">
				<header class="cm-section-header">
					<h2 class="cm-section-title">Community pulse: How is love feeling for you right now?</h2>
					<p class="cm-section-subtitle">
						Share how your love life feels in this moment. This simple poll plus comments section
						gives you a live sense of what your audience is struggling with.
					</p>
				</header>

				<?php
				$cm_poll_results = get_option(
					'cm_front_page_poll_results',
					array(
						'good'        => 0,
						'uncertain'   => 0,
						'struggling'  => 0,
					)
				);

				$cm_total_votes = array_sum( $cm_poll_results );
				?>

				<?php if ( isset( $_GET['cm_poll_voted'] ) ) : ?>
					<p class="cm-poll-message">
						Thank you for voting – your experience matters and helps shape future content.
					</p>
				<?php endif; ?>

				<form class="cm-poll-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'cm_front_page_poll', 'cm_poll_nonce' ); ?>
					<input type="hidden" name="action" value="cm_front_page_poll_vote" />

					<div class="cm-poll-options">
						<label class="cm-poll-option">
							<input type="radio" name="cm_poll_option" value="good" required>
							My love life feels mostly good and stable.
						</label>
						<label class="cm-poll-option">
							<input type="radio" name="cm_poll_option" value="uncertain">
							I’m confused / unsure where a relationship is heading.
						</label>
						<label class="cm-poll-option">
							<input type="radio" name="cm_poll_option" value="struggling">
							I’m going through something painful or very difficult.
						</label>
					</div>

					<button type="submit" class="cm-btn cm-btn-primary cm-poll-submit">
						Cast my vote
					</button>
				</form>

				<?php if ( $cm_total_votes > 0 ) : ?>
					<div class="cm-poll-results" aria-label="Poll results">
						<p class="cm-poll-results-label">
							Live snapshot from visitors (<?php echo (int) $cm_total_votes; ?> votes):
						</p>
						<ul class="cm-poll-results-list">
							<?php foreach ( $cm_poll_results as $key => $count ) : ?>
								<?php
								$percent = $cm_total_votes > 0 ? round( ( $count / $cm_total_votes ) * 100 ) : 0;
								$label   = '';
								if ( 'good' === $key ) {
									$label = 'Mostly good & stable';
								} elseif ( 'uncertain' === $key ) {
									$label = 'Confused / unsure';
								} elseif ( 'struggling' === $key ) {
									$label = 'Struggling / in pain';
								}
								?>
								<li>
									<span class="cm-poll-result-label"><?php echo esc_html( $label ); ?></span>
									<span class="cm-poll-result-bar">
										<span style="width: <?php echo (int) $percent; ?>%;"></span>
									</span>
									<span class="cm-poll-result-percent">
										<?php echo (int) $percent; ?>%
									</span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<div class="cm-community-comments">
				<h3 class="cm-community-comments-title">Join the conversation</h3>
				<p class="cm-community-comments-subtitle">
					What is one pattern in love or relationships you would love to understand or change?
					Share below – your comment could inspire future posts, tests or programs.
				</p>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>
	</section>

	<section id="auth" class="cm-section-psychology cm-section-auth">
		<div class="cm-container-psychology cm-community-layout">
			<div class="cm-community-poll">
				<header class="cm-section-header">
					<h2 class="cm-section-title">Log in to your love & growth space</h2>
					<p class="cm-section-subtitle">
						Access members‑only content, track your tests and save notes from coaching sessions –
						all in one private place.
					</p>
				</header>

				<?php if ( is_user_logged_in() ) : ?>
					<?php
					$current_user = wp_get_current_user();
					?>
					<p class="cm-poll-message">
						You are logged in as <strong><?php echo esc_html( $current_user->display_name ); ?></strong>.
					</p>
					<a class="cm-btn cm-btn-primary" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">
						Log out
					</a>
				<?php else : ?>
					<?php if ( isset( $_GET['cm_auth_error'] ) && $_GET['cm_auth_error'] ) : ?>
						<p class="cm-poll-message" style="color:#b71c1c;">
							<?php echo esc_html( wp_unslash( $_GET['cm_auth_error'] ) ); ?>
						</p>
					<?php elseif ( isset( $_GET['cm_auth_success'] ) && $_GET['cm_auth_success'] ) : ?>
						<p class="cm-poll-message">
							<?php echo esc_html( wp_unslash( $_GET['cm_auth_success'] ) ); ?>
						</p>
					<?php endif; ?>

					<div class="cm-auth-grid">
						<div class="cm-auth-card">
							<h3>Already a member?</h3>
							<p>Log in to continue your journey where you left off.</p>
							<?php
							wp_login_form(
								array(
									'echo'           => true,
									'label_username' => __( 'Email or username', 'colormag' ),
									'label_password' => __( 'Password', 'colormag' ),
									'label_remember' => __( 'Remember me', 'colormag' ),
									'label_log_in'   => __( 'Log in', 'colormag' ),
									'redirect'       => home_url( '/' ),
								)
							);
							?>
						</div>

						<div class="cm-auth-card cm-auth-card-secondary">
							<h3>New here? Create an account</h3>
							<p>Save your test results, session notes and favourite articles in one secure place.</p>
							<form class="cm-auth-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<?php wp_nonce_field( 'cm_front_register', 'cm_front_register_nonce' ); ?>
								<input type="hidden" name="action" value="cm_front_register" />
								<div class="cm-auth-field">
									<label for="cm_reg_username">Username</label>
									<input type="text" id="cm_reg_username" name="cm_reg_username" required>
								</div>
								<div class="cm-auth-field">
									<label for="cm_reg_email">Email</label>
									<input type="email" id="cm_reg_email" name="cm_reg_email" required>
								</div>
								<div class="cm-auth-field">
									<label for="cm_reg_password">Password</label>
									<input type="password" id="cm_reg_password" name="cm_reg_password" required>
								</div>
								<button type="submit" class="cm-btn cm-btn-primary">
									Sign up
								</button>
								<p class="cm-quiz-disclaimer">
									By creating an account you agree to keep your login details private and respect
									the confidentiality of any shared stories in the community.
								</p>
							</form>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

</div>

<?php
/**
 * Hook: colormag_after_body_content.
 */
do_action( 'colormag_after_body_content' );

get_footer();
?>

