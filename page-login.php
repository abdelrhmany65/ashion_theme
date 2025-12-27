<?php
/* Template Name: Custom Login */
get_header();

if ( is_user_logged_in() ) {
    wp_redirect( home_url() );
    exit;
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">Login</h3>

                    <?php  
                        if ( isset($_GET['login']) ) {

                            switch ($_GET['login']) {

                                case 'empty':
                                    echo '<div class="alert alert-warning">
                                        Please fill in all fields.
                                    </div>';
                                    break;

                                case 'failed':
                                    echo '<div class="alert alert-danger">
                                        Invalid username or password.
                                    </div>';
                                    break;

                                case 'blocked':
                                    echo '<div class="alert alert-danger">
                                        Too many login attempts. Try again later.
                                    </div>';
                                    break;
                            }
                        }

                        wp_login_form( [
                            'redirect'       => home_url(),
                            'label_username' => 'Username or Email',
                            'label_password' => 'Password',
                            'remember'       => true,
                            'form_id'        => 'custom-login-form'
                        ] );

                        
                    ?>

                    <p class="text-center mt-3 mb-0">
                        Don’t have an account?
                        <a href="<?php echo esc_url(site_url('/register')); ?>">Register</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

<?php get_footer(); ?>
