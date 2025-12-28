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
                            <h3>Forget Password?</h3>
                            <p>
                                Don't fret! Just type in your email and we will send you a code to reset your
                                password!
                            </p>
                        </div>

                        <form action="forms/contact.php" method="post" class="php-email-form">

                            <div class="mb-3">
                                <input type="email" id="email" class="form-control" name="email" placeholder="Email"
                                    required="">
                            </div>
                            <button type="submit" class="submit-btn">
                                <span>Forget Password</span>
                            </button>
                        </form>
                        <div class="text-center mt-3">
                            Don't have an account? <a href="register.php"> Register</a>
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