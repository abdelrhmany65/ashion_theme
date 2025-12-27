

<section class="contact spad">
    <div class="container">
        <div class="row">
            <!-- left column: address + form -->
            <div class="col-lg-6 col-md-6">
                <div class="contact__content">
                    <div class="contact__address">
                        <h5><?php esc_html_e( 'Contact info', 'ec-ashion' ); ?></h5>
                        <ul>
                            <li>
                                <h6><i class="fa fa-map-marker"></i> <?php esc_html_e( 'Address', 'ec-ashion' ); ?></h6>
                                <p><?php echo esc_html( get_option( 'ec_company_address', '160 Pennsylvania Ave NW, Washington, Castle, PA 16101-5161' ) ); ?></p>
                            </li>
                            <li>
                                <h6><i class="fa fa-phone"></i> <?php esc_html_e( 'Phone', 'ec-ashion' ); ?></h6>
                                <p><span><?php echo esc_html( get_option( 'ec_company_phone_1', '125-711-811' ) ); ?></span><span><?php echo esc_html( get_option( 'ec_company_phone_2', '125-668-886' ) ); ?></span></p>
                            </li>
                            <li>
                                <h6><i class="fa fa-headphones"></i> <?php esc_html_e( 'Support', 'ec-ashion' ); ?></h6>
                                <p><?php echo esc_html( get_option( 'ec_company_email', 'support.photography@gmail.com' ) ); ?></p>
                            </li>
                        </ul>
                    </div>

                    <div class="contact__form">
                        <h5><?php esc_html_e( 'SEND MESSAGE', 'ec-ashion' ); ?></h5>

                        <?php
                        // عرض Bootstrap alert حسب حالة الإرسال
                        if ( isset( $_GET['contact_status'] ) && $_GET['contact_status'] === 'success' ) {
                            echo '<div class="alert alert-success" role="alert">' . esc_html__( 'Your message was sent successfully.', 'ec-ashion' ) . '</div>';
                        } elseif ( isset( $_GET['contact_status'] ) && $_GET['contact_status'] === 'db_error' ) {
                            echo '<div class="alert alert-danger" role="alert">' . esc_html__( 'There was an error saving your message. Please try again later.', 'ec-ashion' ) . '</div>';
                        } elseif ( isset( $_GET['contact_status'] ) && $_GET['contact_status'] === 'nonce_failed' ) {
                            echo '<div class="alert alert-danger" role="alert">' . esc_html__( 'Security check failed. Please refresh and try again.', 'ec-ashion' ) . '</div>';
                        } elseif ( isset( $_GET['ec_error'] ) ) {
                            $codes = explode( ',', sanitize_text_field( wp_unslash( $_GET['ec_error'] ) ) );
                            $msg = array();
                            if ( in_array( 'empty_name', $codes, true ) ) $msg[] = esc_html__( 'Please enter your name.', 'ec-ashion' );
                            if ( in_array( 'invalid_email', $codes, true ) ) $msg[] = esc_html__( 'Please provide a valid email.', 'ec-ashion' );
                            if ( in_array( 'empty_message', $codes, true ) ) $msg[] = esc_html__( 'Please enter a message.', 'ec-ashion' );
                            if ( ! empty( $msg ) ) {
                                echo '<div class="alert alert-danger" role="alert">' . esc_html( implode( ' ', $msg ) ) . '</div>';
                            }
                        }
                        ?>

                        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" id="ec-contact-form">
                            <?php wp_nonce_field( 'ec_contact_action', 'ec_contact_nonce' ); ?>
                            <input type="hidden" name="action" value="custom_contact_submit">

                            <input type="text" name="ec_name" placeholder="<?php esc_attr_e( 'Name', 'ec-ashion' ); ?>">
                            <input type="text" name="ec_email" placeholder="<?php esc_attr_e( 'Email', 'ec-ashion' ); ?>">
                            <input type="text" name="ec_website" placeholder="<?php esc_attr_e( 'Website', 'ec-ashion' ); ?>">
                            <textarea name="ec_message" placeholder="<?php esc_attr_e( 'Message', 'ec-ashion' ); ?>"></textarea>
                            <button type="submit" class="site-btn"><?php esc_html_e( 'Send Message', 'ec-ashion' ); ?></button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- right column: map -->
            <div class="col-lg-6 col-md-6">
                <div class="contact__map">
                    <iframe src="<?php echo esc_url( get_option( 'ec_contact_map_embed', "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d99999.10838058441!2d31.340866256910296!3d30.05961134304527!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14583fa60b21beeb%3A0x79dfb296e8423bba!2z2KfZhNmC2KfZh9ix2KnYjCDZhdit2KfZgdi42Kkg2KfZhNmC2KfZh9ix2KnigKw!5e1!3m2!1sar!2seg!4v1766435922344!5m2!1sar!2seg" ) ); ?>" height="780" style="border:0" allowfullscreen=""></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php

