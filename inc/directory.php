<?php
/**
 * Member directory.
 *
 * Adds a "Directory" screen to WordPress where each member is one entry:
 *   - Title          the member or company name
 *   - Editor         their profile
 *   - Logo or photo  the featured image
 *   - Listing details level, tier, organisation, website, phone, address, contacts, links
 * The Member Directory page (page-templates/template-directory.php) lists every
 * published entry. Drafts are hidden, so unpublishing a member hides them.
 *
 * Also here: the one-time import of the listings from the old directory, and redirects
 * from the old /business-directory/... addresses.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AAF_MEMBER_TYPE', 'aaf_member' );

/**
 * Membership levels, in the order the directory shows them.
 *
 * @return array slug => array( label, heading )
 */
function aaf_member_levels() {
	return array(
		'corporate'    => array( 'label' => 'Corporate', 'heading' => 'Corporate members' ),
		'professional' => array( 'label' => 'Professional', 'heading' => 'Professional members' ),
		'student'      => array( 'label' => 'Student', 'heading' => 'Student members' ),
	);
}

/**
 * Corporate tiers, highest first.
 *
 * @return array
 */
function aaf_member_tiers() {
	return array(
		'gold'   => 'Gold',
		'silver' => 'Silver',
		'bronze' => 'Bronze',
	);
}

/**
 * The listing fields shown in the "Listing details" box.
 *
 * @return array key => array( label, type, help )
 */
function aaf_member_fields() {
	return array(
		'level'    => array( 'Membership level', 'level', '' ),
		'tier'     => array( 'Corporate tier', 'tier', 'Corporate members only.' ),
		'org'      => array( 'Company or school', 'text', 'For people: where they work or study. Leave empty for companies.' ),
		'website'  => array( 'Website', 'url', 'A LinkedIn profile works here too.' ),
		'phone'    => array( 'Phone', 'text', '' ),
		'address'  => array( 'Address', 'textarea', 'One line per line of the address.' ),
		'contacts' => array( 'Contacts', 'textarea', 'One person per line: Name - email@example.com' ),
		'links'    => array( 'Social links', 'textarea', 'One link per line (LinkedIn, Instagram, Facebook, X).' ),
	);
}

/**
 * Read one listing field.
 *
 * @param int    $post_id Member ID.
 * @param string $key     Field key from aaf_member_fields().
 * @return string
 */
function aaf_member_get( $post_id, $key ) {
	return (string) get_post_meta( $post_id, '_aaf_' . $key, true );
}

/* ---------------------------------------------------------------------------
 * The Directory screen
 * ------------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		register_post_type(
			AAF_MEMBER_TYPE,
			array(
				'labels'              => array(
					'name'                  => __( 'Directory', 'aaf-heartland' ),
					'singular_name'         => __( 'Member', 'aaf-heartland' ),
					'menu_name'             => __( 'Directory', 'aaf-heartland' ),
					'all_items'             => __( 'All members', 'aaf-heartland' ),
					'add_new'               => __( 'Add member', 'aaf-heartland' ),
					'add_new_item'          => __( 'Add member', 'aaf-heartland' ),
					'edit_item'             => __( 'Edit member', 'aaf-heartland' ),
					'new_item'              => __( 'New member', 'aaf-heartland' ),
					'search_items'          => __( 'Search members', 'aaf-heartland' ),
					'not_found'             => __( 'No members yet.', 'aaf-heartland' ),
					'not_found_in_trash'    => __( 'No members in the trash.', 'aaf-heartland' ),
					'featured_image'        => __( 'Logo or photo', 'aaf-heartland' ),
					'set_featured_image'    => __( 'Set logo or photo', 'aaf-heartland' ),
					'remove_featured_image' => __( 'Remove logo or photo', 'aaf-heartland' ),
					'use_featured_image'    => __( 'Use as logo or photo', 'aaf-heartland' ),
					'item_updated'          => __( 'Member updated.', 'aaf-heartland' ),
					'item_published'        => __( 'Member published.', 'aaf-heartland' ),
				),
				'description'         => __( 'Members listed on the Member Directory page.', 'aaf-heartland' ),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => true,
				'show_in_rest'        => false, // Simple classic edit screen.
				'menu_position'       => 21,
				'menu_icon'           => 'dashicons-groups',
				'capability_type'     => 'page', // Anyone who can edit pages can edit the directory.
				'map_meta_cap'        => true,
				'supports'            => array( 'title', 'editor', 'thumbnail', 'revisions' ),
				'rewrite'             => false,
				'query_var'           => false,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'has_archive'         => false,
			)
		);
	}
);

add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		return AAF_MEMBER_TYPE === $post->post_type ? __( 'Member or company name', 'aaf-heartland' ) : $text;
	},
	10,
	2
);

add_action(
	'edit_form_after_title',
	function ( $post ) {
		if ( AAF_MEMBER_TYPE !== $post->post_type ) {
			return;
		}
		echo '<p class="description" style="margin:12px 0 4px">' . esc_html__( 'Write the profile below. Level, website, phone and contacts go in Listing details further down; the logo or headshot goes in Logo or photo on the right.', 'aaf-heartland' ) . '</p>';
	}
);

add_action(
	'add_meta_boxes_' . AAF_MEMBER_TYPE,
	function () {
		add_meta_box( 'aaf_member_details', __( 'Listing details', 'aaf-heartland' ), 'aaf_member_details_box', AAF_MEMBER_TYPE, 'normal', 'high' );
	}
);

/**
 * Render the "Listing details" box.
 *
 * @param WP_Post $post Member.
 */
function aaf_member_details_box( $post ) {
	wp_nonce_field( 'aaf_member_save', 'aaf_member_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( aaf_member_fields() as $key => $f ) {
		list( $label, $type, $help ) = $f;
		$id    = 'aaf-' . $key;
		$name  = 'aaf_member[' . $key . ']';
		$value = aaf_member_get( $post->ID, $key );
		if ( 'level' === $key && '' === $value ) {
			$value = 'professional';
		}
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'level' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( aaf_member_levels() as $slug => $level ) {
				echo '<option value="' . esc_attr( $slug ) . '"' . selected( $value, $slug, false ) . '>' . esc_html( $level['label'] ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'tier' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"><option value="">' . esc_html__( 'None', 'aaf-heartland' ) . '</option>';
			foreach ( aaf_member_tiers() as $slug => $tier ) {
				echo '<option value="' . esc_attr( $slug ) . '"' . selected( $value, $slug, false ) . '>' . esc_html( $tier ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'textarea' === $type ) {
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . ( 'contacts' === $key ? 4 : 3 ) . '" class="large-text">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" type="' . ( 'url' === $type ? 'url' : 'text' ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
		}
		if ( $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action(
	'save_post_' . AAF_MEMBER_TYPE,
	function ( $post_id ) {
		if ( ! isset( $_POST['aaf_member_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aaf_member_nonce'] ) ), 'aaf_member_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in = isset( $_POST['aaf_member'] ) && is_array( $_POST['aaf_member'] ) ? wp_unslash( $_POST['aaf_member'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.
		foreach ( aaf_member_fields() as $key => $f ) {
			$raw = isset( $in[ $key ] ) ? (string) $in[ $key ] : '';
			update_post_meta( $post_id, '_aaf_' . $key, aaf_member_sanitize( $key, $raw ) );
		}
	}
);

/**
 * Clean one listing field before it is saved.
 *
 * @param string $key Field key.
 * @param string $raw Submitted value.
 * @return string
 */
function aaf_member_sanitize( $key, $raw ) {
	switch ( $key ) {
		case 'level':
			return array_key_exists( $raw, aaf_member_levels() ) ? $raw : 'professional';
		case 'tier':
			return array_key_exists( $raw, aaf_member_tiers() ) ? $raw : '';
		case 'website':
			return esc_url_raw( trim( $raw ) );
		case 'links':
			$urls = array_filter( array_map( 'esc_url_raw', array_map( 'trim', preg_split( '/\R/', $raw ) ) ) );
			return implode( "\n", $urls );
		case 'address':
		case 'contacts':
			return trim( sanitize_textarea_field( $raw ) );
		default:
			return sanitize_text_field( $raw );
	}
}

/* ---------------------------------------------------------------------------
 * Members list: logo, level and website columns, a level filter, A-Z order
 * ------------------------------------------------------------------------- */

add_filter(
	'manage_' . AAF_MEMBER_TYPE . '_posts_columns',
	function ( $cols ) {
		return array(
			'cb'          => $cols['cb'],
			'aaf_logo'    => '<span class="screen-reader-text">' . esc_html__( 'Logo or photo', 'aaf-heartland' ) . '</span>',
			'title'       => __( 'Name', 'aaf-heartland' ),
			'aaf_level'   => __( 'Level', 'aaf-heartland' ),
			'aaf_website' => __( 'Website', 'aaf-heartland' ),
			'date'        => $cols['date'],
		);
	}
);

add_action(
	'manage_' . AAF_MEMBER_TYPE . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'aaf_logo' === $col ) {
			echo get_the_post_thumbnail( $post_id, array( 40, 40 ), array( 'style' => 'width:40px;height:40px;object-fit:contain;border-radius:6px;background:#fff;border:1px solid #dcdcde' ) );
		} elseif ( 'aaf_level' === $col ) {
			echo esc_html( aaf_member_level_label( $post_id ) );
		} elseif ( 'aaf_website' === $col ) {
			$url = aaf_member_get( $post_id, 'website' );
			if ( $url ) {
				echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( aaf_url_label( $url ) ) . '</a>';
			}
		}
	},
	10,
	2
);

add_action(
	'admin_head-edit.php',
	function () {
		if ( AAF_MEMBER_TYPE === get_current_screen()->post_type ) {
			echo '<style>.column-aaf_logo{width:52px}.column-aaf_level{width:16%}</style>';
		}
	}
);

add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( AAF_MEMBER_TYPE !== $post_type ) {
			return;
		}
		$current = isset( $_GET['aaf_level'] ) ? sanitize_key( $_GET['aaf_level'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<label class="screen-reader-text" for="aaf-level-filter">' . esc_html__( 'Filter by level', 'aaf-heartland' ) . '</label>';
		echo '<select name="aaf_level" id="aaf-level-filter"><option value="">' . esc_html__( 'All levels', 'aaf-heartland' ) . '</option>';
		foreach ( aaf_member_levels() as $slug => $level ) {
			echo '<option value="' . esc_attr( $slug ) . '"' . selected( $current, $slug, false ) . '>' . esc_html( $level['label'] ) . '</option>';
		}
		echo '</select>';
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || AAF_MEMBER_TYPE !== $q->get( 'post_type' ) ) {
			return;
		}
		if ( ! $q->get( 'orderby' ) ) {
			$q->set( 'orderby', 'title' );
			$q->set( 'order', 'ASC' );
		}
		$level = isset( $_GET['aaf_level'] ) ? sanitize_key( $_GET['aaf_level'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( $level && array_key_exists( $level, aaf_member_levels() ) ) {
			$q->set(
				'meta_query',
				array(
					array(
						'key'   => '_aaf_level',
						'value' => $level,
					),
				)
			);
		}
	}
);

/**
 * "Corporate · Bronze", "Professional" or "Student".
 *
 * @param int $post_id Member ID.
 * @return string
 */
function aaf_member_level_label( $post_id ) {
	$levels = aaf_member_levels();
	$tiers  = aaf_member_tiers();
	$level  = aaf_member_get( $post_id, 'level' );
	$level  = isset( $levels[ $level ] ) ? $level : 'professional';
	$tier   = aaf_member_get( $post_id, 'tier' );
	$label  = $levels[ $level ]['label'];
	if ( 'corporate' === $level && isset( $tiers[ $tier ] ) ) {
		$label .= ' · ' . $tiers[ $tier ];
	}
	return $label;
}

/* ---------------------------------------------------------------------------
 * One-time import of the old directory's listings
 * ------------------------------------------------------------------------- */

add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-' . AAF_MEMBER_TYPE !== $screen->id || ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['aaf_imported'] ) ) {
			$added = absint( $_GET['aaf_imported'] );
			$logos = isset( $_GET['aaf_logos'] ) ? absint( $_GET['aaf_logos'] ) : 0;
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sprintf( 'Imported %1$d members (%2$d with a logo or photo). Open any member to edit it.', $added, $logos ) ) . '</p></div>';
			return;
		}
		// phpcs:enable
		$counts = (array) wp_count_posts( AAF_MEMBER_TYPE );
		unset( $counts['auto-draft'] );
		if ( array_sum( $counts ) > 0 ) {
			return;
		}
		$seed = require get_template_directory() . '/inc/directory-seed.php';
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'Bring in the current directory', 'aaf-heartland' ) . '</strong></p>';
		echo '<p>' . esc_html( sprintf( 'Add the %d listings from the old member directory as members here, with their profiles, contacts and logos. You can edit or delete any of them afterwards.', count( $seed ) ) ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:0 0 12px">';
		echo '<input type="hidden" name="action" value="aaf_import_members">';
		wp_nonce_field( 'aaf_import_members' );
		submit_button( sprintf( 'Import %d listings', count( $seed ) ), 'primary', 'submit', false );
		echo '</form></div>';
	}
);

add_action(
	'admin_post_aaf_import_members',
	function () {
		if ( ! current_user_can( 'edit_pages' ) || ! current_user_can( 'upload_files' ) ) {
			wp_die( esc_html__( 'You are not allowed to import members.', 'aaf-heartland' ) );
		}
		check_admin_referer( 'aaf_import_members' );
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- some hosts disable it.
		}
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$added = 0;
		$logos = 0;
		foreach ( require get_template_directory() . '/inc/directory-seed.php' as $m ) {
			$exists = get_posts(
				array(
					'post_type'   => AAF_MEMBER_TYPE,
					'post_status' => 'any',
					'meta_key'    => '_aaf_legacy_id', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'  => (string) $m['legacy_id'], // phpcs:ignore WordPress.DB.SlowDBQuery
					'fields'      => 'ids',
					'numberposts' => 1,
				)
			);
			if ( $exists ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => AAF_MEMBER_TYPE,
					'post_status'  => 'publish',
					'post_title'   => $m['name'],
					'post_name'    => sanitize_title( $m['name'] ),
					'post_content' => $m['profile'],
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				continue;
			}
			foreach ( array_keys( aaf_member_fields() ) as $key ) {
				update_post_meta( $id, '_aaf_' . $key, isset( $m[ $key ] ) ? $m[ $key ] : '' );
			}
			update_post_meta( $id, '_aaf_legacy_id', (string) $m['legacy_id'] );
			update_post_meta( $id, '_aaf_legacy_slug', $m['legacy_slug'] );
			if ( $m['image'] ) {
				$att = aaf_member_find_image( $m['image'], $id, $m['name'] );
				if ( $att ) {
					set_post_thumbnail( $id, $att );
					++$logos;
				}
			}
			++$added;
		}
		wp_safe_redirect(
			add_query_arg(
				array(
					'post_type'    => AAF_MEMBER_TYPE,
					'aaf_imported' => $added,
					'aaf_logos'    => $logos,
				),
				admin_url( 'edit.php' )
			)
		);
		exit;
	}
);

/**
 * Find a logo that is already in the Media Library (the old listings' images live there),
 * or download it into the library if it isn't.
 *
 * @param string $url     Image address from the old directory.
 * @param int    $post_id Member it belongs to.
 * @param string $desc    Image description.
 * @return int Attachment ID, or 0.
 */
function aaf_member_find_image( $url, $post_id, $desc ) {
	$candidates = array( $url, preg_replace( '/-\d+x\d+(?=\.[a-z0-9]+$)/i', '', $url ) );
	// On a staging copy the same files live under this site's own uploads address.
	$uploads = wp_get_upload_dir();
	foreach ( $candidates as $c ) {
		$pos = strpos( $c, '/wp-content/uploads/' );
		if ( false !== $pos ) {
			$candidates[] = trailingslashit( $uploads['baseurl'] ) . substr( $c, $pos + strlen( '/wp-content/uploads/' ) );
		}
	}
	foreach ( array_unique( $candidates ) as $c ) {
		$id = attachment_url_to_postid( $c );
		if ( $id ) {
			return (int) $id;
		}
	}
	$id = media_sideload_image( $url, $post_id, $desc, 'id' );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/* ---------------------------------------------------------------------------
 * Old addresses: /business-directory/... goes to the new directory page
 * (only once the Business Directory plugin is switched off and those pages 404).
 * ------------------------------------------------------------------------- */

add_action(
	'template_redirect',
	function () {
		if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		// Only matched against a pattern below, never printed.
		$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( ! preg_match( '#/business-directory(?:/(\d+))?#', $path, $m ) ) {
			return;
		}
		$target = aaf_directory_url();
		if ( ! $target ) {
			return;
		}
		if ( ! empty( $m[1] ) ) {
			$found = get_posts(
				array(
					'post_type'   => AAF_MEMBER_TYPE,
					'meta_key'    => '_aaf_legacy_id', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'  => $m[1], // phpcs:ignore WordPress.DB.SlowDBQuery
					'numberposts' => 1,
				)
			);
			if ( $found ) {
				$target .= '#member-' . $found[0]->post_name;
			}
		}
		wp_safe_redirect( $target, 301 );
		exit;
	}
);

/* ---------------------------------------------------------------------------
 * Data for the Member Directory page
 * ------------------------------------------------------------------------- */

/**
 * Every published member, ready to display, grouped in directory order:
 * Corporate (Gold, Silver, Bronze), Professional, Student; A to Z within each.
 *
 * @return array level slug => list of members
 */
function aaf_directory_members() {
	$levels = aaf_member_levels();
	$tiers  = aaf_member_tiers();
	$groups = array_fill_keys( array_keys( $levels ), array() );

	$posts = get_posts(
		array(
			'post_type'        => AAF_MEMBER_TYPE,
			'post_status'      => 'publish',
			'numberposts'      => -1,
			'orderby'          => 'title',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);

	foreach ( $posts as $p ) {
		$level = aaf_member_get( $p->ID, 'level' );
		$level = isset( $levels[ $level ] ) ? $level : 'professional';
		$tier  = 'corporate' === $level ? aaf_member_get( $p->ID, 'tier' ) : '';
		$name  = get_the_title( $p );
		$image = '';
		$thumb = get_post_thumbnail_id( $p );
		if ( $thumb ) {
			$image = wp_get_attachment_image(
				$thumb,
				'medium',
				false,
				array(
					'alt'      => '',
					'sizes'    => '72px',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		}
		$groups[ $level ][] = array(
			'anchor'   => 'member-' . $p->post_name,
			'name'     => $name,
			'org'      => aaf_member_get( $p->ID, 'org' ),
			'level'    => $level,
			'tier'     => isset( $tiers[ $tier ] ) ? $tier : '',
			'website'  => aaf_member_get( $p->ID, 'website' ),
			'phone'    => aaf_member_get( $p->ID, 'phone' ),
			'address'  => array_values( array_filter( array_map( 'trim', preg_split( '/\R/', aaf_member_get( $p->ID, 'address' ) ) ) ) ),
			'contacts' => aaf_parse_contacts( aaf_member_get( $p->ID, 'contacts' ), $name ),
			'links'    => array_values( array_filter( array_map( 'trim', preg_split( '/\R/', aaf_member_get( $p->ID, 'links' ) ) ) ) ),
			'profile'  => wpautop( wptexturize( wp_kses_post( $p->post_content ) ) ),
			'image'    => $image,
		);
	}

	$tier_rank = array_flip( array_keys( $tiers ) );
	foreach ( $groups as $slug => $list ) {
		usort(
			$list,
			function ( $a, $b ) use ( $tier_rank ) {
				$ta = isset( $tier_rank[ $a['tier'] ] ) ? $tier_rank[ $a['tier'] ] : 9;
				$tb = isset( $tier_rank[ $b['tier'] ] ) ? $tier_rank[ $b['tier'] ] : 9;
				return $ta === $tb ? strnatcasecmp( $a['name'], $b['name'] ) : $ta - $tb;
			}
		);
		$groups[ $slug ] = $list;
	}
	return $groups;
}

/**
 * Parse the Contacts field: one person per line, "Name - email".
 *
 * @param string $text   Field value.
 * @param string $member Member name; a contact with the same name shows as just the email.
 * @return array list of array( name, email )
 */
function aaf_parse_contacts( $text, $member = '' ) {
	$out = array();
	foreach ( preg_split( '/\R/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$email = '';
		if ( preg_match( '/[\w.+-]+@[\w-]+(?:\.[\w-]+)+/', $line, $m ) ) {
			$email = sanitize_email( $m[0] );
			$line  = trim( str_replace( $m[0], '', $line ), " \t-–—:,<>()" );
		}
		if ( 0 === strcasecmp( $line, $member ) ) {
			$line = '';
		}
		$out[] = array(
			'name'  => $line,
			'email' => $email,
		);
	}
	return $out;
}

/**
 * Short label for a link: "LinkedIn", "Instagram"... or the bare domain.
 *
 * @param string $url Link.
 * @return string
 */
function aaf_url_label( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$host = preg_replace( '/^www\./', '', $host );
	$known = array(
		'linkedin.com'  => 'LinkedIn',
		'instagram.com' => 'Instagram',
		'facebook.com'  => 'Facebook',
		'twitter.com'   => 'X',
		'x.com'         => 'X',
		'behance.net'   => 'Behance',
		'dribbble.com'  => 'Dribbble',
		'youtube.com'   => 'YouTube',
		'vimeo.com'     => 'Vimeo',
		'tiktok.com'    => 'TikTok',
	);
	foreach ( $known as $domain => $label ) {
		if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
			return $label;
		}
	}
	return $host;
}

/**
 * Small inline icon for a link label.
 *
 * @param string $label From aaf_url_label().
 * @return string SVG markup.
 */
function aaf_link_icon( $label ) {
	$paths = array(
		'LinkedIn'  => '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4V21H3zM9.5 9.75h3.8v1.6h.06c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1V21h-4v-5c0-1.2-.02-2.73-1.66-2.73-1.67 0-1.92 1.3-1.92 2.64V21h-4z"/>',
		'X'         => '<path d="M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.47 21H2.4l7.17-8.2L2 3h6.33l4.37 5.78zm-1.08 16.2h1.7L7.4 4.73H5.58z"/>',
		'Facebook'  => '<path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v9h4v-9H17l.5-4h-4V8.9c0-.6.4-.9.5-.9z"/>',
		'Instagram' => '<path d="M12 7.2A4.8 4.8 0 1 0 12 16.8 4.8 4.8 0 0 0 12 7.2zm0 7.9a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2zM17 5.8a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2zM12 3c-2.4 0-2.7 0-3.7.06C5.3 3.2 3.2 5.3 3.06 8.3 3 9.3 3 9.6 3 12s0 2.7.06 3.7c.14 3 2.24 5.1 5.24 5.24 1 .05 1.3.06 3.7.06s2.7 0 3.7-.06c3-.14 5.1-2.24 5.24-5.24.05-1 .06-1.3.06-3.7s0-2.7-.06-3.7C20.8 5.3 18.7 3.2 15.7 3.06 14.7 3 14.4 3 12 3z"/>',
	);
	$d = isset( $paths[ $label ] ) ? $paths[ $label ] : '<path d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
	return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $d . '</svg>';
}

/**
 * Up to two initials, for members without a logo or photo.
 *
 * @param string $name Member name.
 * @return string
 */
function aaf_initials( $name ) {
	$words = preg_split( '/\s+/', trim( preg_replace( '/\(.*?\)|[^\p{L}\p{N}\s]/u', ' ', $name ) ) );
	$out   = '';
	foreach ( array_slice( array_filter( $words ), 0, 2 ) as $w ) {
		$out .= function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $w, 0, 1 ) ) : strtoupper( substr( $w, 0, 1 ) );
	}
	return $out;
}
