<?php
/**
 * Board of directors.
 *
 * Adds a "Board" screen to WordPress where each board member is one entry:
 *   - Title          their full name
 *   - Photo          the featured image (a square headshot works best)
 *   - Board details  board role, job title and company, short bio, link and link text
 *   - Board order    where they sit on the About page, lowest number first
 * The About page (page-templates/template-about.php) shows every published entry in that
 * order. Drafts are hidden, so unpublishing someone takes them off the page.
 *
 * Until the first entry is published, the About page shows the board that shipped with
 * the theme (inc/board-seed.php), and the Board screen offers to import that board so
 * it can be edited here.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AAF_BOARD_TYPE', 'aaf_board' );

/**
 * The details kept for each board member (besides name and photo).
 *
 * @return array key => array( label, type, help )
 */
function aaf_board_fields() {
	return array(
		'role'       => array( __( 'Board role', 'aaf-heartland' ), 'role', __( 'Shown above the name: President, Vice President, Treasurer, Secretary, Board member and so on.', 'aaf-heartland' ) ),
		'org'        => array( __( 'Job title and company', 'aaf-heartland' ), 'text', __( 'For example: Owner, Modern Day Marketing', 'aaf-heartland' ) ),
		'bio'        => array( __( 'Short bio', 'aaf-heartland' ), 'textarea', __( 'Two or three sentences.', 'aaf-heartland' ) ),
		'link'       => array( __( 'Link', 'aaf-heartland' ), 'url', __( 'Their LinkedIn profile or company website. Leave empty for no link.', 'aaf-heartland' ) ),
		'link_label' => array( __( 'Link text', 'aaf-heartland' ), 'text', __( 'Leave empty to show "LinkedIn" for a LinkedIn link, or the website\'s address for anything else.', 'aaf-heartland' ) ),
	);
}

/**
 * Board roles offered as suggestions (any other wording can be typed in).
 *
 * @return string[]
 */
function aaf_board_roles() {
	return array( 'President', 'Vice President', 'Treasurer', 'Secretary', 'Past President', 'Board member' );
}

/**
 * One saved detail for a board member.
 *
 * @param int    $post_id Board member.
 * @param string $key     Field key from aaf_board_fields().
 * @return string
 */
function aaf_board_get( $post_id, $key ) {
	return (string) get_post_meta( $post_id, '_aaf_board_' . $key, true );
}

/* ---------------------------------------------------------------------------
 * The Board screen
 * ------------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		register_post_type(
			AAF_BOARD_TYPE,
			array(
				'labels'              => array(
					'name'                  => __( 'Board', 'aaf-heartland' ),
					'singular_name'         => __( 'Board member', 'aaf-heartland' ),
					'menu_name'             => __( 'Board', 'aaf-heartland' ),
					'all_items'             => __( 'All board members', 'aaf-heartland' ),
					'add_new'               => __( 'Add board member', 'aaf-heartland' ),
					'add_new_item'          => __( 'Add board member', 'aaf-heartland' ),
					'edit_item'             => __( 'Edit board member', 'aaf-heartland' ),
					'new_item'              => __( 'New board member', 'aaf-heartland' ),
					'search_items'          => __( 'Search the board', 'aaf-heartland' ),
					'not_found'             => __( 'No board members yet.', 'aaf-heartland' ),
					'not_found_in_trash'    => __( 'No board members in the trash.', 'aaf-heartland' ),
					'featured_image'        => __( 'Photo', 'aaf-heartland' ),
					'set_featured_image'    => __( 'Set photo', 'aaf-heartland' ),
					'remove_featured_image' => __( 'Remove photo', 'aaf-heartland' ),
					'use_featured_image'    => __( 'Use as photo', 'aaf-heartland' ),
					'attributes'            => __( 'Board order', 'aaf-heartland' ),
					'item_updated'          => __( 'Board member updated.', 'aaf-heartland' ),
					'item_published'        => __( 'Board member published.', 'aaf-heartland' ),
				),
				'description'         => __( 'The board shown on the About page.', 'aaf-heartland' ),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => true,
				'show_in_rest'        => false, // Simple classic edit screen.
				'menu_position'       => 22,
				'menu_icon'           => 'dashicons-businessperson',
				'capability_type'     => 'page', // Anyone who can edit pages can edit the board.
				'map_meta_cap'        => true,
				'supports'            => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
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
		return AAF_BOARD_TYPE === $post->post_type ? __( 'Full name', 'aaf-heartland' ) : $text;
	},
	10,
	2
);

add_action(
	'edit_form_after_title',
	function ( $post ) {
		if ( AAF_BOARD_TYPE !== $post->post_type ) {
			return;
		}
		echo '<p class="description" style="margin:12px 0 4px">' . esc_html__( 'Fill in Board details below. The headshot goes in Photo on the right, and Board order (also on the right) sets where they appear on the About page: lowest number first.', 'aaf-heartland' ) . '</p>';
	}
);

add_action(
	'add_meta_boxes_' . AAF_BOARD_TYPE,
	function () {
		add_meta_box( 'aaf_board_details', __( 'Board details', 'aaf-heartland' ), 'aaf_board_details_box', AAF_BOARD_TYPE, 'normal', 'high' );
	}
);

/**
 * Render the "Board details" box.
 *
 * @param WP_Post $post Board member.
 */
function aaf_board_details_box( $post ) {
	wp_nonce_field( 'aaf_board_save', 'aaf_board_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( aaf_board_fields() as $key => $f ) {
		list( $label, $type, $help ) = $f;
		$id    = 'aaf-board-' . $key;
		$name  = 'aaf_board[' . $key . ']';
		$value = aaf_board_get( $post->ID, $key );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'textarea' === $type ) {
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="4" class="large-text">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'role' === $type ) {
			echo '<input id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" type="text" value="' . esc_attr( '' === $value ? 'Board member' : $value ) . '" class="regular-text" list="aaf-board-roles">';
			echo '<datalist id="aaf-board-roles">';
			foreach ( aaf_board_roles() as $r ) {
				echo '<option value="' . esc_attr( $r ) . '">';
			}
			echo '</datalist>';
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
	'save_post_' . AAF_BOARD_TYPE,
	function ( $post_id ) {
		if ( ! isset( $_POST['aaf_board_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aaf_board_nonce'] ) ), 'aaf_board_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in = isset( $_POST['aaf_board'] ) && is_array( $_POST['aaf_board'] ) ? wp_unslash( $_POST['aaf_board'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.
		foreach ( array_keys( aaf_board_fields() ) as $key ) {
			$raw = isset( $in[ $key ] ) ? (string) $in[ $key ] : '';
			update_post_meta( $post_id, '_aaf_board_' . $key, aaf_board_sanitize( $key, $raw ) );
		}
	}
);

/**
 * Clean one board detail before it is saved.
 *
 * @param string $key Field key.
 * @param string $raw Submitted value.
 * @return string
 */
function aaf_board_sanitize( $key, $raw ) {
	switch ( $key ) {
		case 'link':
			return esc_url_raw( trim( $raw ) );
		case 'bio':
			return trim( sanitize_textarea_field( $raw ) );
		default:
			return sanitize_text_field( $raw );
	}
}

/**
 * A new board member starts at the end of the board (10 after the last one), so
 * "Add board member" never jumps someone to the front by accident.
 */
add_filter(
	'wp_insert_post_data',
	function ( $data ) {
		if ( AAF_BOARD_TYPE !== $data['post_type'] || 'auto-draft' !== $data['post_status'] ) {
			return $data;
		}
		$last               = get_posts(
			array(
				'post_type'   => AAF_BOARD_TYPE,
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'orderby'     => 'menu_order',
				'order'       => 'DESC',
				'numberposts' => 1,
			)
		);
		$data['menu_order'] = $last ? (int) $last[0]->menu_order + 10 : 10;
		return $data;
	}
);

/* ---------------------------------------------------------------------------
 * Board list: photo, role, title and order columns, in About-page order
 * ------------------------------------------------------------------------- */

add_filter(
	'manage_' . AAF_BOARD_TYPE . '_posts_columns',
	function ( $cols ) {
		return array(
			'cb'        => $cols['cb'],
			'aaf_photo' => '<span class="screen-reader-text">' . esc_html__( 'Photo', 'aaf-heartland' ) . '</span>',
			'title'     => __( 'Name', 'aaf-heartland' ),
			'aaf_role'  => __( 'Board role', 'aaf-heartland' ),
			'aaf_org'   => __( 'Job title and company', 'aaf-heartland' ),
			'aaf_order' => __( 'Order', 'aaf-heartland' ),
		);
	}
);

add_action(
	'manage_' . AAF_BOARD_TYPE . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'aaf_photo' === $col ) {
			echo get_the_post_thumbnail( $post_id, array( 44, 44 ), array( 'style' => 'width:44px;height:44px;object-fit:cover;border-radius:6px' ) );
		} elseif ( 'aaf_role' === $col ) {
			echo esc_html( aaf_board_get( $post_id, 'role' ) );
		} elseif ( 'aaf_org' === $col ) {
			echo esc_html( aaf_board_get( $post_id, 'org' ) );
		} elseif ( 'aaf_order' === $col ) {
			echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
		}
	},
	10,
	2
);

add_filter(
	'manage_edit-' . AAF_BOARD_TYPE . '_sortable_columns',
	function ( $cols ) {
		$cols['aaf_order'] = 'menu_order';
		return $cols;
	}
);

add_action(
	'admin_head-edit.php',
	function () {
		if ( AAF_BOARD_TYPE === get_current_screen()->post_type ) {
			echo '<style>.column-aaf_photo{width:56px}.column-aaf_role{width:16%}.column-aaf_order{width:70px}</style>';
		}
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || AAF_BOARD_TYPE !== $q->get( 'post_type' ) ) {
			return;
		}
		if ( ! $q->get( 'orderby' ) ) {
			$q->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				)
			);
		}
	}
);

/* ---------------------------------------------------------------------------
 * One-time import of the board that shipped with the theme
 * ------------------------------------------------------------------------- */

/**
 * Is there any board member saved yet (published or not)?
 *
 * @return bool
 */
function aaf_board_has_entries() {
	$counts = (array) wp_count_posts( AAF_BOARD_TYPE );
	unset( $counts['auto-draft'] );
	return array_sum( array_map( 'intval', $counts ) ) > 0;
}

add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-' . AAF_BOARD_TYPE !== $screen->id || ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['aaf_board_imported'] ) ) {
			$added  = absint( $_GET['aaf_board_imported'] );
			$photos = isset( $_GET['aaf_board_photos'] ) ? absint( $_GET['aaf_board_photos'] ) : 0;
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sprintf( 'Imported %1$d board members (%2$d with a photo). The About page now shows the board from this screen: open anyone to edit them.', $added, $photos ) ) . '</p></div>';
			return;
		}
		// phpcs:enable
		if ( aaf_board_has_entries() ) {
			return;
		}
		$seed = require get_template_directory() . '/inc/board-seed.php';
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'Bring in the current board', 'aaf-heartland' ) . '</strong></p>';
		echo '<p>' . esc_html( sprintf( 'The About page is showing the %d board members built into the theme. Import them here, with their photos, roles, bios and links, to edit them, reorder them or add new people.', count( $seed ) ) ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:0 0 12px">';
		echo '<input type="hidden" name="action" value="aaf_import_board">';
		wp_nonce_field( 'aaf_import_board' );
		submit_button( sprintf( 'Import the current board (%d people)', count( $seed ) ), 'primary', 'submit', false );
		echo '</form></div>';
	}
);

add_action(
	'admin_post_aaf_import_board',
	function () {
		if ( ! current_user_can( 'edit_pages' ) || ! current_user_can( 'upload_files' ) ) {
			wp_die( esc_html__( 'You are not allowed to import the board.', 'aaf-heartland' ) );
		}
		check_admin_referer( 'aaf_import_board' );
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$added  = 0;
		$photos = 0;
		foreach ( array_values( require get_template_directory() . '/inc/board-seed.php' ) as $i => $m ) {
			$exists = get_posts(
				array(
					'post_type'   => AAF_BOARD_TYPE,
					'post_status' => 'any',
					'title'       => $m['name'],
					'fields'      => 'ids',
					'numberposts' => 1,
				)
			);
			if ( $exists ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'   => AAF_BOARD_TYPE,
					'post_status' => 'publish',
					'post_title'  => $m['name'],
					'menu_order'  => ( $i + 1 ) * 10, // 10, 20, 30... leaves room to slot someone in between.
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				continue;
			}
			foreach ( array_keys( aaf_board_fields() ) as $key ) {
				update_post_meta( $id, '_aaf_board_' . $key, isset( $m[ $key ] ) ? $m[ $key ] : '' );
			}
			$att = aaf_board_import_photo( $m['photo'], $id, $m['name'] );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
				++$photos;
			}
			++$added;
		}
		wp_safe_redirect(
			add_query_arg(
				array(
					'post_type'          => AAF_BOARD_TYPE,
					'aaf_board_imported' => $added,
					'aaf_board_photos'   => $photos,
				),
				admin_url( 'edit.php' )
			)
		);
		exit;
	}
);

/**
 * Copy a headshot from the theme's folder into the Media Library.
 *
 * @param string $path    Theme-relative image path.
 * @param int    $post_id Board member it belongs to.
 * @param string $name    Their name (used for the image's alt text).
 * @return int Attachment ID, or 0.
 */
function aaf_board_import_photo( $path, $post_id, $name ) {
	$file = get_template_directory() . '/' . ltrim( $path, '/' );
	if ( ! $path || ! is_readable( $file ) ) {
		return 0;
	}
	$tmp = wp_tempnam( basename( $file ) );
	if ( ! $tmp || ! copy( $file, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		$post_id,
		$name
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $name );
	return (int) $id;
}

/* ---------------------------------------------------------------------------
 * Data for the About page
 * ------------------------------------------------------------------------- */

/**
 * The board, ready to display, in order. Each member: name, role, org, bio, link,
 * link_label and photo (an <img> tag, or '' for none).
 *
 * @return array[]
 */
function aaf_board_members() {
	$out   = array();
	$posts = get_posts(
		array(
			'post_type'   => AAF_BOARD_TYPE,
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
	if ( $posts ) {
		foreach ( $posts as $p ) {
			$link  = aaf_board_get( $p->ID, 'link' );
			$label = aaf_board_get( $p->ID, 'link_label' );
			$thumb = get_post_thumbnail_id( $p->ID );
			$out[] = array(
				'name'       => $p->post_title,
				'role'       => aaf_board_get( $p->ID, 'role' ),
				'org'        => aaf_board_get( $p->ID, 'org' ),
				'bio'        => aaf_board_get( $p->ID, 'bio' ),
				'link'       => $link,
				'link_label' => '' !== $label ? $label : ( $link ? aaf_url_label( $link ) : '' ),
				'photo'      => $thumb ? wp_get_attachment_image(
					$thumb,
					'medium_large',
					false,
					array(
						'alt'     => $p->post_title,
						'loading' => 'lazy',
						'sizes'   => '(max-width: 560px) 320px, (max-width: 900px) 45vw, 380px',
					)
				) : '',
			);
		}
		return $out;
	}
	// Nothing published yet: the board that shipped with the theme.
	foreach ( require get_template_directory() . '/inc/board-seed.php' as $m ) {
		$out[] = array(
			'name'       => $m['name'],
			'role'       => $m['role'],
			'org'        => $m['org'],
			'bio'        => $m['bio'],
			'link'       => $m['link'],
			'link_label' => $m['link_label'],
			'photo'      => sprintf(
				'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" loading="lazy">',
				esc_url( aaf_asset( $m['photo'] ) ),
				esc_attr( $m['name'] ),
				(int) $m['width'],
				(int) $m['height']
			),
		);
	}
	return $out;
}
