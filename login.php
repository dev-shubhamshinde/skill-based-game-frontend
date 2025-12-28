<?php
include 'partials/_header.php';
?>

<main class="main">
    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-5" data-aos-delay="200">
                    <div class="contact-form-card">
                        <div class="form-header">
                            <h3>Login</h3>
                            <p>
                                Secure login to access your skill-based games, wallet, and rewards.
                            </p>
                        </div>

                        <form action="forms/contact.php" method="post" class="php-email-form">
                            <div class="mb-3">
                                <label for="" class="text-secondary ms-2 mb-2"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                                    </svg> Username</label>
                                <input type="email" id="username" class="form-control" name="username"
                                    placeholder="Username" required="">
                            </div>
                            <div class="mb-3">
                                <label for="" class="text-secondary ms-2 mb-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M8 0a4 4 0 0 1 4 4v2.05a2.5 2.5 0 0 1 2 2.45v5a2.5 2.5 0 0 1-2.5 2.5h-7A2.5 2.5 0 0 1 2 13.5v-5a2.5 2.5 0 0 1 2-2.45V4a4 4 0 0 1 4-4M4.5 7A1.5 1.5 0 0 0 3 8.5v5A1.5 1.5 0 0 0 4.5 15h7a1.5 1.5 0 0 0 1.5-1.5v-5A1.5 1.5 0 0 0 11.5 7zM8 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3" />
                                    </svg> Password</label>
                                <input type="password" class="form-control" name="password" placeholder="********"
                                    required="">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                                <div class="form-check ">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                    <label class="form-check-label" for="exampleCheck1">
                                        Keep me logged in
                                    </label>
                                </div>

                                <a href="forgot-password.php" class="text-decoration-none">
                                    Forgot Password?
                                </a>
                            </div>

                            <button type="submit" class="submit-btn">
                                <span>Login</span>
                            </button>
                        </form>
                        <div class="text-center mt-3">
                            Don't have an account?<a href="register.php"> Register</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <br>
        <br>
        <br>
    </section><!-- /Contact Section -->

</main>

<?php
include 'partials/_footer.php';
?>