<?php
/* Template Name: Custom Register */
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
                    <h3 class="text-center mb-4">Create Account</h3>

                    <?php
                    if ( isset($_POST['submit_registration']) ) {

                        if (
                            ! isset($_POST['register_nonce']) ||
                            ! wp_verify_nonce($_POST['register_nonce'], 'register_action')
                        ) {
                            echo '<div class="alert alert-danger">Security check failed.</div>';
                        } else {

                            $username = sanitize_user($_POST['username']);
                            $email    = sanitize_email($_POST['email']);
                            $password = $_POST['password'];

                            $errors = [];

                            if ( empty($username) || empty($email) || empty($password) ) {
                                $errors[] = 'All fields are required.';
                            }

                            if ( username_exists($username) ) {
                                $errors[] = 'Username already exists.';
                            }

                            if ( email_exists($email) ) {
                                $errors[] = 'Email already registered.';
                            }

                            if ( strlen($password) < 8 ) {
                                $errors[] = 'Password must be at least 8 characters.';
                            }

                            if ( empty($errors) ) {
                                $user_id = wp_create_user($username, $password, $email);

                                if ( is_wp_error($user_id) ) {
                                    echo '<div class="alert alert-danger">'.$user_id->get_error_message().'</div>';
                                } else {
                                    echo '<div class="alert alert-success">
                                        Account created successfully.
                                        <a href="'.esc_url(site_url('/login')).'">Login now</a>
                                    </div>';
                                }
                            } else {
                                echo '<div class="alert alert-danger"><ul class="mb-0">';
                                foreach ($errors as $error) {
                                    echo '<li>'.$error.'</li>';
                                }
                                echo '</ul></div>';
                            }
                        }
                    }
                    ?>

                    <form method="post" novalidate>
                        <?php wp_nonce_field('register_action', 'register_nonce'); ?>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" name="submit_registration" class="btn btn-dark w-100">
                            Register
                        </button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        Already have an account?
                        <a href="<?php echo esc_url(site_url('/login')); ?>">Login</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

<?php get_footer(); ?>
