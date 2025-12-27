<?php
// inc/contact-functions.php
defined( 'ABSPATH' ) || exit;

global $ec_contact_table;
$ec_contact_table = $GLOBALS['wpdb']->prefix . 'contact_messages';

/**
 * Create table on theme setup (run once)
 */
function ec_contact_create_table() {
    global $wpdb, $ec_contact_table;
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$ec_contact_table} (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(191) NOT NULL,
        email VARCHAR(191) NOT NULL,
        website VARCHAR(191) NULL,
        message TEXT NOT NULL,
        ip VARCHAR(100) NULL,
        user_agent TEXT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
add_action( 'after_setup_theme', 'ec_contact_create_table' );

/**
 * Enqueue front assets (bootstrap alerts rely on theme bootstrap; we add small script for validation)
 */
function ec_contact_enqueue_scripts() {
    if ( is_page_template( 'page-templates/template-contact.php' ) ) {
        // إذا أردت، يمكنك تسجيل ملف CSS/JS خارجي هنا
        wp_enqueue_script( 'ec-contact-js', get_template_directory_uri() . '/inc/js/contact.js', array( 'jquery' ), '1.0', true );
        wp_localize_script( 'ec-contact-js', 'ecContact', array(
            'ajax_url' => admin_url( 'admin-post.php' ),
        ) );
    }
}
add_action( 'wp_enqueue_scripts', 'ec_contact_enqueue_scripts' );

/**
 * Handle form submission (public and logged-in)
 */
function ec_handle_contact_form() {
    if ( ! isset( $_POST['ec_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ec_contact_nonce'] ) ), 'ec_contact_action' ) ) {
        wp_safe_redirect( wp_get_referer() ? wp_get_referer() . '?contact_status=nonce_failed' : home_url() );
        exit;
    }

    // Basic sanitization
    $name    = isset( $_POST['ec_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ec_name'] ) ) : '';
    $email   = isset( $_POST['ec_email'] ) ? sanitize_email( wp_unslash( $_POST['ec_email'] ) ) : '';
    $website = isset( $_POST['ec_website'] ) ? esc_url_raw( wp_unslash( $_POST['ec_website'] ) ) : '';
    $message = isset( $_POST['ec_message'] ) ? wp_kses_post( wp_unslash( $_POST['ec_message'] ) ) : '';

    $errors = array();

    if ( empty( $name ) ) {
        $errors[] = 'empty_name';
    }
    if ( empty( $email ) || ! is_email( $email ) ) {
        $errors[] = 'invalid_email';
    }
    if ( empty( $message ) ) {
        $errors[] = 'empty_message';
    }

    $referer = wp_get_referer() ? wp_get_referer() : home_url();

    if ( ! empty( $errors ) ) {
        // return error codes in query (you can map them to messages in template)
        $qs = 'contact_status=error&ec_error=' . implode( ',', $errors );
        wp_safe_redirect( add_query_arg( wp_parse_url( $referer, PHP_URL_QUERY ) ? wp_parse_url( $referer, PHP_URL_QUERY ) . '&' . $qs : $referer . '?' . $qs, $referer ) );
        exit;
    }

    global $wpdb, $ec_contact_table;
    $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
    $ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? wp_kses_post( $_SERVER['HTTP_USER_AGENT'] ) : '';

    $inserted = $wpdb->insert(
        $ec_contact_table,
        array(
            'name'       => $name,
            'email'      => $email,
            'website'    => $website,
            'message'    => $message,
            'ip'         => $ip,
            'user_agent' => $ua,
            'created_at' => current_time( 'mysql' ),
        ),
        array( '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
    );

    if ( $inserted ) {
        // optional: send admin email notification
        $admin_email = get_option( 'admin_email' );
        wp_mail( $admin_email, 'New contact message', "Name: $name\nEmail: $email\nMessage:\n$message" );

        wp_safe_redirect( add_query_arg( 'contact_status', 'success', $referer ) );
        exit;
    } else {
        wp_safe_redirect( add_query_arg( 'contact_status', 'db_error', $referer ) );
        exit;
    }
}
add_action( 'admin_post_nopriv_custom_contact_submit', 'ec_handle_contact_form' );
add_action( 'admin_post_custom_contact_submit', 'ec_handle_contact_form' );

/**
 * Admin menu: Contact Messages
 */
function ec_contact_admin_menu() {
    add_menu_page(
        __( 'Contact Messages', 'ec-ashion' ),
        __( 'Contact Messages', 'ec-ashion' ),
        'manage_options',
        'ec-contact-messages',
        'ec_contact_admin_page',
        'dashicons-email',
        58
    );
}
add_action( 'admin_menu', 'ec_contact_admin_menu' );

/**
 * Admin page output (simple table with delete)
 */
function ec_contact_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    global $wpdb, $ec_contact_table;

    // handle delete action
    if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['id'] ) ) {
        $id = absint( $_GET['id'] );
        if ( check_admin_referer( 'ec_contact_delete_' . $id ) ) {
            $wpdb->delete( $ec_contact_table, array( 'id' => $id ), array( '%d' ) );
            echo '<div class="updated"><p>' . esc_html__( 'Message deleted.', 'ec-ashion' ) . '</p></div>';
        } else {
            echo '<div class="error"><p>' . esc_html__( 'Security check failed.', 'ec-ashion' ) . '</p></div>';
        }
    }

    $items = $wpdb->get_results( "SELECT * FROM {$ec_contact_table} ORDER BY created_at DESC" );

    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Contact Messages', 'ec-ashion' ); ?></h1>
        <table class="widefat fixed striped">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'ID', 'ec-ashion' ); ?></th>
                    <th><?php esc_html_e( 'Name', 'ec-ashion' ); ?></th>
                    <th><?php esc_html_e( 'Email', 'ec-ashion' ); ?></th>
                    <th><?php esc_html_e( 'Message', 'ec-ashion' ); ?></th>
                    <th><?php esc_html_e( 'IP', 'ec-ashion' ); ?></th>
                    <th><?php esc_html_e( 'Date', 'ec-ashion' ); ?></th>
                    <th><?php esc_html_e( 'Actions', 'ec-ashion' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ( $items ) : ?>
                    <?php foreach ( $items as $row ) : ?>
                        <tr>
                            <td><?php echo esc_html( $row->id ); ?></td>
                            <td><?php echo esc_html( $row->name ); ?></td>
                            <td><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
                            <td><?php echo esc_html( wp_trim_words( $row->message, 30 ) ); ?></td>
                            <td><?php echo esc_html( $row->ip ); ?></td>
                            <td><?php echo esc_html( $row->created_at ); ?></td>
                            <td>
                                <?php
                                $delete_url = wp_nonce_url( add_query_arg( array( 'page' => 'ec-contact-messages', 'action' => 'delete', 'id' => $row->id ), admin_url( 'admin.php' ) ), 'ec_contact_delete_' . $row->id );
                                echo '<a class="button" href="' . esc_url( $delete_url ) . '">' . esc_html__( 'Delete', 'ec-ashion' ) . '</a>';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="7"><?php esc_html_e( 'No messages yet.', 'ec-ashion' ); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}
