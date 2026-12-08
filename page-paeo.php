<?php
/**
 * Template Name: PAEO Results & Certificates
 * Description: 2026 Pan African Economics Olympiad results, medalists and certificates.
 *
 * @package iagifted
 */

get_header();

$paeo_upload = wp_upload_dir();
$paeo_base   = trailingslashit( $paeo_upload['baseurl'] ) . 'paeo-2026';
$paeo_path   = trailingslashit( $paeo_upload['basedir'] ) . 'paeo-2026';

$paeo_logo = is_readable( $paeo_path . '/logo.png' )
	? $paeo_base . '/logo.png'
	: get_template_directory_uri() . '/assets/img/partners/paeo.png';

$paeo_data_file = get_template_directory() . '/assets/data/paeo-2026.json';
$paeo_data      = is_readable( $paeo_data_file )
	? json_decode( file_get_contents( $paeo_data_file ), true )
	: null;

if ( empty( $paeo_data['rows'] ) ) {
	echo '<div class="paeo-page"><div class="paeo-wrap" style="padding:80px 24px;"><p>Results data is not available yet.</p></div></div>';
	get_footer();
	return;
}

$paeo_rows          = $paeo_data['rows'];
$paeo_medal_certs   = $paeo_data['medals'];
$paeo_part_certs    = $paeo_data['participation'];
$paeo_medals        = array_values( array_filter( $paeo_rows, function ( $r ) { return ! empty( $r['medal'] ); } ) );
$paeo_seniors       = array_values( array_filter( $paeo_rows, function ( $r ) { return 'Senior' === $r['category']; } ) );
$paeo_juniors       = array_values( array_filter( $paeo_rows, function ( $r ) { return 'Junior' === $r['category']; } ) );
$paeo_total_certs   = count( $paeo_medal_certs ) + count( $paeo_part_certs );
$paeo_schools       = array_values( array_unique( array_filter( array_column( $paeo_rows, 'school' ) ) ) );
$paeo_gold          = count( array_filter( $paeo_rows, function ( $r ) { return 'GOLD' === $r['medal']; } ) );
$paeo_silver        = count( array_filter( $paeo_rows, function ( $r ) { return 'SILVER' === $r['medal']; } ) );
$paeo_bronze        = count( array_filter( $paeo_rows, function ( $r ) { return 'BRONZE' === $r['medal']; } ) );

$paeo_fmt = function ( $value ) {
	if ( null === $value || '' === $value ) {
		return '&ndash;';
	}
	return rtrim( rtrim( number_format( (float) $value, 2, '.', '' ), '0' ), '.' );
};

$paeo_chip = function ( $medal ) {
	if ( empty( $medal ) ) {
		return '<span class="paeo-medalchip paeo-medalchip--none">&ndash;</span>';
	}
	$class = 'paeo-medalchip paeo-medalchip--' . strtolower( $medal );
	return '<span class="' . esc_attr( $class ) . '">' . esc_html( $medal ) . '</span>';
};

$paeo_size = function ( $file ) use ( $paeo_path ) {
	$full = $paeo_path . '/' . $file;
	if ( ! is_readable( $full ) ) {
		return '';
	}
	$bytes = filesize( $full );
	$units = array( 'B', 'KB', 'MB', 'GB' );
	$i     = 0;
	while ( $bytes >= 1024 && $i < count( $units ) - 1 ) {
		$bytes /= 1024;
		$i++;
	}
	return round( $bytes, $i > 1 ? 1 : 0 ) . ' ' . $units[ $i ];
};

$paeo_cert_link = function ( $cert, $label ) use ( $paeo_base ) {
	if ( empty( $cert['file'] ) ) {
		return '<span class="muted">&ndash;</span>';
	}
	$url = $paeo_base . '/' . ltrim( $cert['file'], '/' );
	return '<a class="paeo-dl" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">'
		. '<i class="fas fa-file-pdf" aria-hidden="true"></i>' . esc_html( $label ) . '</a>';
};

/**
 * Render a results table.
 */
$paeo_results_table = function ( $rows, $context ) use ( $paeo_fmt, $paeo_chip, $paeo_cert_link ) {
	$is_medal_tab = 'medalists' === $context;
	echo '<div class="paeo-table-wrap">';
	echo '<table class="paeo-table">';
	echo '<thead><tr>';
	echo '<th scope="col">#</th><th scope="col">Name</th><th scope="col">School</th><th scope="col">Category</th>';
	echo '<th scope="col" class="num">MCQ</th><th scope="col" class="num">Open</th>';
	echo '<th scope="col" class="num">BC</th><th scope="col" class="num">BC/2</th>';
	echo '<th scope="col" class="num">Total</th><th scope="col">Medal</th><th scope="col">Certificate</th>';
	echo '</tr></thead><tbody>';

	$rank = 0;
	foreach ( $rows as $row ) {
		$rank++;
		$label = $is_medal_tab ? 'Certificate' : ( $row['medal'] ? 'Medal' : 'Participation' );

		echo '<tr>';
		echo '<td class="num">' . esc_html( $rank ) . '</td>';
		echo '<td class="name">' . esc_html( $row['name'] ) . '</td>';
		echo '<td class="school">' . esc_html( $row['school'] ) . '</td>';
		echo '<td>' . esc_html( $row['category'] ) . '</td>';
		echo '<td class="num">' . $paeo_fmt( $row['mcq'] ) . '</td>';
		echo '<td class="num">' . $paeo_fmt( $row['open'] ) . '</td>';
		echo '<td class="num">' . $paeo_fmt( $row['bc'] ) . '</td>';
		echo '<td class="num">' . $paeo_fmt( $row['bch'] ) . '</td>';
		echo '<td class="num total">' . $paeo_fmt( $row['total'] ) . '</td>';
		echo '<td>' . $paeo_chip( $row['medal'] ) . '</td>';
		echo '<td>' . $paeo_cert_link( $row['cert'], $label ) . '</td>';
		echo '</tr>';
	}

	echo '</tbody></table></div>';
};

/**
 * Render a certificate group.
 */
$paeo_cert_group = function ( $title, $subtitle, $certs, $type ) use ( $paeo_base ) {
	$count = count( $certs );
	?>
	<div class="paeo-cert-group" data-group="<?php echo esc_attr( $type ); ?>">
		<div class="paeo-group-head">
			<h3><?php echo esc_html( $title ); ?> <span style="font-weight:normal;color:#7b8794;"><?php echo esc_html( $subtitle ); ?></span></h3>
			<span class="paeo-group-count"><?php echo esc_html( $count ); ?></span>
		</div>
		<div class="paeo-table-wrap">
			<table class="paeo-table">
				<thead>
					<tr>
						<th scope="col">Name</th>
						<th scope="col">School</th>
						<th scope="col">Category</th>
						<th scope="col"><?php echo 'excellence' === $type ? 'Medal' : 'Role'; ?></th>
						<th scope="col">Download</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $certs as $cert ) : ?>
						<?php
						$medal      = 'excellence' === $type ? ( $cert['medal'] ? $cert['medal'] : '' ) : '';
						$role       = 'excellence' === $type ? '' : ( $cert['role'] ? ucwords( strtolower( $cert['role'] ) ) : 'Participant' );
						$category   = ! empty( $cert['category'] ) ? $cert['category'] : '';
						$school_out = ! empty( $cert['school'] ) ? $cert['school'] : '';
						$search     = strtolower( trim( $cert['name'] . ' ' . $school_out . ' ' . $category . ' ' . $medal . ' ' . $role ) );
						?>
						<tr class="paeo-cert-row" data-search="<?php echo esc_attr( $search ); ?>">
							<td class="name"><?php echo esc_html( $cert['name'] ); ?></td>
							<td class="school"><?php echo $school_out ? esc_html( $school_out ) : '<span class="muted">&ndash;</span>'; ?></td>
							<td><?php echo $category ? esc_html( $category ) : '<span class="muted">&ndash;</span>'; ?></td>
							<td>
								<?php
								if ( 'excellence' === $type ) {
									echo $medal ? '<span class="paeo-medalchip paeo-medalchip--' . esc_attr( strtolower( $medal ) ) . '">' . esc_html( $medal ) . '</span>' : '<span class="muted">&ndash;</span>';
								} else {
									echo esc_html( $role );
								}
								?>
							</td>
							<td>
								<a class="paeo-dl" href="<?php echo esc_url( $paeo_base . '/' . ltrim( $cert['file'], '/' ) ); ?>" target="_blank" rel="noopener">
									<i class="fas fa-file-pdf" aria-hidden="true"></i>Download
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
};

$paeo_downloads = array(
	array(
		'title' => '2026 PAEO Results (Spreadsheet)',
		'file'  => '2026_PAEO_RESULTS.xlsx',
		'desc'  => 'Raw scores for all 52 contestants — JUNIOR, SENIOR and MEDALS sheets.',
		'icon'  => 'fa-file-excel',
		'kind'  => 'XLSX',
	),
	array(
		'title' => 'Medal Certificates (28)',
		'file'  => '2026_PAEO_MEDAL_CERTIFICATES.pdf',
		'desc'  => 'Certificates of Excellence for every medal winner, one medalist per page.',
		'icon'  => 'fa-file-pdf',
		'kind'  => 'PDF',
	),
	array(
		'title' => 'Participation Certificates (60)',
		'file'  => '2026_PAEO_PARTICIPATION_CERTIFICATES.pdf',
		'desc'  => 'Certificates of Participation for contestants, team leaders and delegates.',
		'icon'  => 'fa-file-pdf',
		'kind'  => 'PDF',
	),
	array(
		'title' => 'Event Backdrop',
		'file'  => 'PAN_AFRICAN_ECONOMICS_OLYMPIAD_BACKDROP.pdf',
		'desc'  => 'Official 2026 PAEO backdrop as used at the University of Lagos.',
		'icon'  => 'fa-image',
		'kind'  => 'PDF',
	),
);

$paeo_papers = array(
	array(
		'title' => 'Business Case Competition',
		'file'  => '2026_PAEO_BUSINESS_CASE_COMPETITION.pdf',
		'desc'  => 'AfriPay: Building Africa&rsquo;s Next Cross-Border Payments Platform &mdash; the 2026 team case.',
		'icon'  => 'fa-briefcase',
		'kind'  => 'PDF',
	),
	array(
		'title' => 'Economics &amp; Finance MCQ Paper',
		'file'  => 'PAEO2026_Economics_Finance_MCQ.pdf',
		'desc'  => 'Multiple-choice paper, 2 hours. Economics and finance questions as sat in Lagos.',
		'icon'  => 'fa-list-ol',
		'kind'  => 'PDF',
	),
	array(
		'title' => 'Economics &amp; Finance Open Questions',
		'file'  => 'PAEO2026_Economics_Finance_Open_Questions.pdf',
		'desc'  => 'Open-response paper, 2 hours &mdash; the written section of the 2026 Olympiad.',
		'icon'  => 'fa-file-alt',
		'kind'  => 'PDF',
	),
	array(
		'title' => 'MCQ Answer Key',
		'file'  => 'PAEO2026_MCQ_Answer_Key.pdf',
		'desc'  => 'Answer key and marking scheme for the multiple-choice paper.',
		'icon'  => 'fa-check-circle',
		'kind'  => 'PDF',
	),
	array(
		'title' => 'Open Questions &mdash; Model Solutions',
		'file'  => 'PAEO2026_Open_Questions_Solutions.pdf',
		'desc'  => 'Model solutions and marking schemes for the open questions.',
		'icon'  => 'fa-lightbulb',
		'kind'  => 'PDF',
	),
);

$paeo_card = function ( $download ) use ( $paeo_base, $paeo_size ) {
	?>
	<div class="paeo-card">
		<div class="ico"><i class="fas <?php echo esc_attr( $download['icon'] ); ?>" aria-hidden="true"></i></div>
		<div>
			<h4><?php echo wp_kses_post( $download['title'] ); ?></h4>
			<p><?php echo wp_kses_post( $download['desc'] ); ?></p>
			<div class="meta">
				<?php echo esc_html( $download['kind'] ); ?>
				<?php echo $paeo_size( $download['file'] ) ? ' &middot; ' . esc_html( $paeo_size( $download['file'] ) ) : ''; ?>
			</div>
			<a class="paeo-btn" href="<?php echo esc_url( $paeo_base . '/' . $download['file'] ); ?>" target="_blank" rel="noopener">
				<i class="fas fa-download" aria-hidden="true"></i>Download
			</a>
		</div>
	</div>
	<?php
};
?>

<div class="paeo-page">

	<!-- ================= HERO ================= -->
	<header class="paeo-hero">
		<div class="paeo-wrap">
			<nav class="paeo-crumbs" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="sep">/</span>
				<span class="current">PAEO</span>
			</nav>

			<div class="paeo-hero-grid">
				<div>
					<div class="paeo-eyebrow">2026 Edition &middot; Lagos, Nigeria</div>
					<h1>Pan African Education Olympiad</h1>

					<div class="paeo-hero-meta">
						<span><i class="fas fa-calendar-alt" aria-hidden="true"></i>29 Nov &ndash; 5 Dec 2026</span>
						<span><i class="fas fa-map-marker-alt" aria-hidden="true"></i>University of Lagos</span>
						<span><i class="fas fa-coins" aria-hidden="true"></i>Digital Finance, Cryptocurrencies &amp; Blockchain</span>
					</div>

					<span class="paeo-status"><i class="fas fa-trophy" aria-hidden="true"></i>Results Published</span>
				</div>

				<div class="paeo-logo-panel">
					<img src="<?php echo esc_url( $paeo_logo ); ?>" alt="Pan African Economics Olympiad" />
				</div>
			</div>
		</div>
	</header>

	<!-- ================= ALERT + CTA ================= -->
	<div class="paeo-alert-outer">
		<div class="paeo-wrap">
			<div class="paeo-alert">
				<div>
					<h2>Results are out!</h2>
					<p>The 2026 PAEO ended Dec 5, 2026 &mdash; scores and certificates are now published below.</p>
				</div>
				<a class="paeo-btn" href="#results">View Results &amp; Certificates <i class="fas fa-arrow-down" aria-hidden="true"></i></a>
			</div>
		</div>
	</div>

	<!-- ================= SHORT INTRO ================= -->
	<section class="paeo-intro">
		<div class="paeo-wrap">
			<h2>Africa&rsquo;s brightest young economists, competing in Lagos</h2>
			<p>
				The Pan African Education Olympiad brought together secondary school students from across the continent
				to test their command of economics in a changing financial world. The 2026 edition explored digital finance,
				cryptocurrencies and blockchain in Africa &mdash; and crowned a new generation of medalists.
			</p>

			<div class="paeo-facts">
				<div class="paeo-fact">
					<div class="lbl">Theme</div>
					<div class="val">Digital Finance, Cryptocurrencies and Blockchain in Africa</div>
				</div>
				<div class="paeo-fact">
					<div class="lbl">Venue</div>
					<div class="val">University of Lagos, Akoka, Lagos, Nigeria</div>
				</div>
				<div class="paeo-fact">
					<div class="lbl">Dates</div>
					<div class="val">29 November &ndash; 5 December 2026</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ================= RESULTS ================= -->
	<section id="results" class="paeo-results">
		<div class="paeo-wrap">

			<div class="paeo-results-head">
				<h2>2026 PAEO Results &amp; Certificates</h2>
				<p>
					Final standings for the Junior and Senior categories, plus every certificate issued at the 2026 Olympiad.
					Total score = EFL-MCQ + EFL-Open + BC/2. Certificates can be viewed or downloaded individually, or in bulk.
				</p>
			</div>

			<div class="paeo-stats">
				<div class="paeo-stat">
					<div class="num"><?php echo esc_html( count( $paeo_rows ) ); ?></div>
					<div class="lbl">Contestants</div>
					<div class="sub"><?php echo esc_html( count( $paeo_juniors ) . ' Junior · ' . count( $paeo_seniors ) . ' Senior' ); ?></div>
				</div>
				<div class="paeo-stat">
					<div class="num"><?php echo esc_html( count( $paeo_medals ) ); ?></div>
					<div class="lbl">Medals Awarded</div>
					<div class="sub"><?php echo esc_html( $paeo_gold . ' Gold · ' . $paeo_silver . ' Silver · ' . $paeo_bronze . ' Bronze' ); ?></div>
				</div>
				<div class="paeo-stat">
					<div class="num"><?php echo esc_html( $paeo_total_certs ); ?></div>
					<div class="lbl">Certificates</div>
					<div class="sub"><?php echo esc_html( count( $paeo_medal_certs ) . ' Excellence · ' . count( $paeo_part_certs ) . ' Participation' ); ?></div>
				</div>
				<div class="paeo-stat">
					<div class="num"><?php echo esc_html( count( $paeo_schools ) ); ?></div>
					<div class="lbl">Schools</div>
					<div class="sub">Nigeria &amp; Kenya</div>
				</div>
			</div>

			<div class="paeo-tabs" role="tablist" aria-label="2026 PAEO results and certificates">
				<button type="button" class="paeo-tab" role="tab" id="paeo-tab-medalists" aria-controls="paeo-pane-medalists" aria-selected="true" tabindex="0" data-tab="medalists">Medalists <span class="count">(<?php echo esc_html( count( $paeo_medals ) ); ?>)</span></button>
				<button type="button" class="paeo-tab" role="tab" id="paeo-tab-senior" aria-controls="paeo-pane-senior" aria-selected="false" tabindex="-1" data-tab="senior">Senior Results <span class="count">(<?php echo esc_html( count( $paeo_seniors ) ); ?>)</span></button>
				<button type="button" class="paeo-tab" role="tab" id="paeo-tab-junior" aria-controls="paeo-pane-junior" aria-selected="false" tabindex="-1" data-tab="junior">Junior Results <span class="count">(<?php echo esc_html( count( $paeo_juniors ) ); ?>)</span></button>
				<button type="button" class="paeo-tab" role="tab" id="paeo-tab-certificates" aria-controls="paeo-pane-certificates" aria-selected="false" tabindex="-1" data-tab="certificates">Certificates <span class="count">(<?php echo esc_html( $paeo_total_certs ); ?>)</span></button>
				<button type="button" class="paeo-tab" role="tab" id="paeo-tab-downloads" aria-controls="paeo-pane-downloads" aria-selected="false" tabindex="-1" data-tab="downloads">Downloads</button>
			</div>

			<div class="paeo-pane" id="paeo-pane-medalists" role="tabpanel" aria-labelledby="paeo-tab-medalists" data-pane="medalists" tabindex="0">
				<?php $paeo_results_table( $paeo_medals, 'medalists' ); ?>
			</div>

			<div class="paeo-pane" id="paeo-pane-senior" role="tabpanel" aria-labelledby="paeo-tab-senior" data-pane="senior" tabindex="0" hidden>
				<?php $paeo_results_table( $paeo_seniors, 'category' ); ?>
			</div>

			<div class="paeo-pane" id="paeo-pane-junior" role="tabpanel" aria-labelledby="paeo-tab-junior" data-pane="junior" tabindex="0" hidden>
				<?php $paeo_results_table( $paeo_juniors, 'category' ); ?>
			</div>

			<div class="paeo-pane" id="paeo-pane-certificates" role="tabpanel" aria-labelledby="paeo-tab-certificates" data-pane="certificates" tabindex="0" hidden>
				<div class="paeo-search-row">
					<label class="paeo-search" for="paeo-cert-search">
						<i class="fas fa-search" aria-hidden="true"></i>
						<input type="search" id="paeo-cert-search" placeholder="Search by name or school&hellip;" autocomplete="off" />
					</label>
					<div class="paeo-counter" id="paeo-cert-count" aria-live="polite">Showing <?php echo esc_html( $paeo_total_certs ); ?> of <?php echo esc_html( $paeo_total_certs ); ?> certificates</div>
				</div>

				<?php
				$paeo_cert_group( 'Certificates of Excellence', '(Medal Winners)', $paeo_medal_certs, 'excellence' );
				$paeo_cert_group( 'Certificates of Participation', '', $paeo_part_certs, 'participation' );
				?>

				<div class="paeo-cert-empty" id="paeo-cert-empty" role="status">
					<i class="fas fa-search" aria-hidden="true"></i>
					<p style="margin-top:10px;">No certificates match your search. Try a different name or school.</p>
				</div>
			</div>

			<div class="paeo-pane" id="paeo-pane-downloads" role="tabpanel" aria-labelledby="paeo-tab-downloads" data-pane="downloads" tabindex="0" hidden>
				<div class="paeo-downloads">
					<?php foreach ( $paeo_downloads as $download ) { $paeo_card( $download ); } ?>
				</div>

				<h3 class="paeo-dl-group">2026 Exam Papers &amp; Solutions</h3>
				<div class="paeo-downloads">
					<?php foreach ( $paeo_papers as $download ) { $paeo_card( $download ); } ?>
				</div>
			</div>

		</div>
	</section>

</div>

<?php iagifted_partners_section(); ?>

<?php get_footer(); ?>
