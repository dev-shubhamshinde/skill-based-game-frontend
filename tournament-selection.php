<?php
include 'partials/_header.php';
?>
<style>
    #preloader {
        display: none !important;
    }
</style>
<main class="main">
    <!-- Services Section -->
    <section id="services" class="services section">

        <!-- Section Title -->
        <div class="container section-title mb-0" data-aos="fade-up">
            <h2>Tournaments Selection</h2>
            <p>
                Choose from exciting tournaments and compete live where skill, speed, and accuracy set you apart.
            </p>
        </div><!-- End Section Title -->

        <div class="container">
            <?php
            if (isset($_GET['registration']) && $_GET['registration'] === 'true') {
                echo '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Registration Successful!</strong> You are successfully registered for the tournament.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
            } elseif (isset($_GET['Notified']) && $_GET['Notified'] === 'true') {
                echo '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Notified Successful!</strong> You are Notified for the upcoming tournament.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
            }
            ?>
        </div>

        <div class="container d-flex justify-content-center mt-0" data-aos="fade-down">
            <div class="row row-cols-1 row-cols-md-4 g-4">
                <div class="col">
                    <div class="card h-100 border border-light rounded-3 border-opacity-25"
                        style="background-color: #131429;">
                        <img src="assets/img/games/tournament-banner-1.png" height="300px" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title fw-bold text-white">Brain Battle Tournament</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold d-flex align-items-center text-light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-rupee" viewBox="0 0 16 16">
                                        <path d="M4 3.06h2.726c1.22 0 2.12.575 2.325 1.724H4v1.051h5.051C8.855 7.001 8 7.558 6.788 7.558H4v1.317L8.437 14h2.11L6.095 8.884h.855c2.316-.018 3.465-1.476 3.688-3.049H12V4.784h-1.345c-.08-.778-.357-1.335-.793-1.732H12V2H4z" />
                                    </svg>
                                    <small>80</small>
                                </span>

                                <span class="d-flex align-items-center text-light gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5" />
                                    </svg>
                                    <small>30 / 100</small>
                                </span>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#registerNowModal">Join Now</button>
                            </div>
                        </div>
                        <div class="card-footer border-top border-light border-opacity-25 text-center">
                            <small class="text-secondary d-inline-flex align-items-center gap-2">

                                <span class="d-inline-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-broadcast" viewBox="0 0 16 16">
                                        <path d="M3.05 3.05a7 7 0 0 0 0 9.9.5.5 0 0 1-.707.707 8 8 0 0 1 0-11.314.5.5 0 0 1 .707.707m2.122 2.122a4 4 0 0 0 0 5.656.5.5 0 1 1-.708.708 5 5 0 0 1 0-7.072.5.5 0 0 1 .708.708m5.656-.708a.5.5 0 0 1 .708 0 5 5 0 0 1 0 7.072.5.5 0 1 1-.708-.708 4 4 0 0 0 0-5.656.5.5 0 0 1 0-.708m2.122-2.12a.5.5 0 0 1 .707 0 8 8 0 0 1 0 11.313.5.5 0 0 1-.707-.707 7 7 0 0 0 0-9.9.5.5 0 0 1 0-.707zM10 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0" />
                                    </svg>
                                    <span>Live</span>
                                </span>
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 border border-light rounded-3 border-opacity-25"
                        style="background-color: #131429;">
                        <img src="assets/img/games/tournament-banner-3.png" height="300px" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title fw-bold text-white">Clash of Mind Tournament</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold d-flex align-items-center text-light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-rupee" viewBox="0 0 16 16">
                                        <path d="M4 3.06h2.726c1.22 0 2.12.575 2.325 1.724H4v1.051h5.051C8.855 7.001 8 7.558 6.788 7.558H4v1.317L8.437 14h2.11L6.095 8.884h.855c2.316-.018 3.465-1.476 3.688-3.049H12V4.784h-1.345c-.08-.778-.357-1.335-.793-1.732H12V2H4z" />
                                    </svg>
                                    <small>80</small>
                                </span>

                                <span class="d-flex align-items-center text-light gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5" />
                                    </svg>
                                    <small>30 / 100</small>
                                </span>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#joinNowModal">Register Now</button>
                            </div>
                        </div>
                        <div class="card-footer border-top border-light border-opacity-25 text-center">
                            <small class="text-secondary d-inline-flex align-items-center gap-2">

                                <span class="d-inline-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        fill="currentColor" class="bi bi-calendar"
                                        viewBox="0 0 16 16">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                                    </svg>
                                    <span>09 January 2026</span>
                                </span>

                                <span>|</span>

                                <span class="d-inline-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        fill="currentColor" class="bi bi-clock"
                                        viewBox="0 0 16 16">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                                    </svg>
                                    <span>07:00:00 PM</span>
                                </span>

                            </small>
                        </div>


                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 border border-light rounded-3 border-opacity-25"
                        style="background-color: #131429;">
                        <img src="assets/img/games/tournament-banner-2.png" height="300px" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title fw-bold text-white">The 60-Sec Tournament</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold d-flex align-items-center text-light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-rupee" viewBox="0 0 16 16">
                                        <path d="M4 3.06h2.726c1.22 0 2.12.575 2.325 1.724H4v1.051h5.051C8.855 7.001 8 7.558 6.788 7.558H4v1.317L8.437 14h2.11L6.095 8.884h.855c2.316-.018 3.465-1.476 3.688-3.049H12V4.784h-1.345c-.08-.778-.357-1.335-.793-1.732H12V2H4z" />
                                    </svg>
                                    <small>80</small>
                                </span>

                                <span class="d-flex align-items-center text-light gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5" />
                                    </svg>
                                    <small>70 / 100</small>
                                </span>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#notifyModal">Notify Me</button>
                            </div>
                        </div>
                        <div class="card-footer border-top border-light border-opacity-25 text-center">
                            <small class="text-secondary d-inline-flex align-items-center gap-2">

                                <span class="d-inline-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        fill="currentColor" class="bi bi-calendar"
                                        viewBox="0 0 16 16">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                                    </svg>
                                    <span>12 January 2026</span>
                                </span>

                                <span>|</span>

                                <span class="d-inline-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        fill="currentColor" class="bi bi-clock"
                                        viewBox="0 0 16 16">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                                    </svg>
                                    <span>07:00:00 PM</span>
                                </span>

                            </small>
                        </div>


                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 border border-light rounded-3 border-opacity-25"
                        style="background-color: #131429;">
                        <img src="assets/img/games/tournament-banner-2.png" height="300px" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title fw-bold text-white">The Big Quiz Tournament</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold d-flex align-items-center text-light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-rupee" viewBox="0 0 16 16">
                                        <path d="M4 3.06h2.726c1.22 0 2.12.575 2.325 1.724H4v1.051h5.051C8.855 7.001 8 7.558 6.788 7.558H4v1.317L8.437 14h2.11L6.095 8.884h.855c2.316-.018 3.465-1.476 3.688-3.049H12V4.784h-1.345c-.08-.778-.357-1.335-.793-1.732H12V2H4z" />
                                    </svg>
                                    <small>80</small>
                                </span>

                                <span class="d-flex align-items-center text-light gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5" />
                                    </svg>
                                    <small>70 / 100</small>
                                </span>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-warning btn-sm">Upcoming</button>
                            </div>
                        </div>
                        <div class="card-footer border-top border-light border-opacity-25 text-center">
                            <small class="text-secondary d-inline-flex align-items-center gap-2">

                                <span class="d-inline-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        fill="currentColor" class="bi bi-calendar"
                                        viewBox="0 0 16 16">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                                    </svg>
                                    <span>29 January 2026</span>
                                </span>

                                <span>|</span>

                                <span class="d-inline-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        fill="currentColor" class="bi bi-clock"
                                        viewBox="0 0 16 16">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                                    </svg>
                                    <span>07:00:00 PM</span>
                                </span>

                            </small>
                        </div>


                    </div>
                </div>

            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="registerNowModal" tabindex="-1"
            aria-labelledby="exampleModalLabel"
            aria-hidden="true"
            data-bs-theme="dark">

            <div class="modal-dialog">
                <form action="tournament-selection.php" method="get">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">
                                ⚠️ Confirm Room Entry
                            </h1>
                            <button type="button"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <p class="fw-bold mb-1 text-light">
                                Do you really want to join this room?
                            </p>
                            <p class="mb-0">
                                Your room amount will be deducted from your wallet.
                                Please proceed to enter.
                            </p>
                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                class="btn btn-outline-light"
                                data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit"
                                class="btn btn-success">
                                Yes, Join Room
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- Join now Modal -->
        <div class="modal fade" id="joinNowModal" tabindex="-1"
            aria-labelledby="exampleModalLabel"
            aria-hidden="true"
            data-bs-theme="dark">

            <div class="modal-dialog">
                <form action="tournament-selection.php" method="get">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">🏆 Tournament Registration</h1>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p class="fw-bold mb-1 text-light">
                                Register to participate in this tournament
                            </p>
                            <p class="mb-0">
                                Please confirm your registration by providing your email address.
                                The entry fee will be deducted from your wallet after successful registration.
                            </p>
                            <input type="hidden" name="registration" value="true">

                            <div class="mb-3 mt-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address
                                </label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="Enter your email address"
                                    required>
                                <small class="text-muted">
                                    We’ll use this email for tournament updates and results.
                                </small>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-success">
                                Register Now
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="modal fade" id="notifyModal" tabindex="-1"
            aria-labelledby="exampleModalLabel"
            aria-hidden="true"
            data-bs-theme="dark">

            <div class="modal-dialog">
                <form action="tournament-selection.php" method="get">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">🔔 Tournament Notification</h1>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p class="fw-bold mb-1 text-light">
                                Get notified about this tournament
                            </p>
                            <p class="mb-0">
                                Enable notifications to receive updates about
                                tournament start time, results, and important announcements.
                                You’ll be notified before the tournament begins.
                            </p>
                            <input type="hidden" name="Notified" value="true">
                            <div class="mb-3 mt-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address
                                </label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="Enter your email address"
                                    required>
                                <small class="text-muted">
                                    We’ll use this email for tournament updates and results.
                                </small>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-success">
                                Notify Now
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <br>
        <br>
        <br>
    </section><!-- /Services Section -->
</main>

<?php
include 'partials/_footer.php';
?>