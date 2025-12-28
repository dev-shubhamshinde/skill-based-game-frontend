<?php
include 'partials/_header.php';
?>

<main class="main">
    <!-- Services Section -->
    <section id="services" class="services section">

        <!-- Section Title -->
        <div class="container section-title mb-0" data-aos="fade-down">
            <h2>Live Quiz Rooms</h2>
            <p>
                Join real-time quiz battles where skill, speed, and accuracy decide the winner.
            </p>
        </div><!-- End Section Title -->

        <div class="container d-flex justify-content-center mt-0">
            <div class="col-12 col-sm-9">
                <div class="card bg-success-subtle mb-3" data-aos="fade-right">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">₹ 20 Room</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="card-text text-dark mb-0">
                                Each room has 5 questions. Accuracy and speed decide the winner.
                            </p>
                            <a href="#" class="btn btn-success btn-sm ms-3" data-bs-toggle="modal" data-bs-target="#exampleModal">Join Now</a>
                        </div>
                    </div>
                </div>
                <div class="card bg-info-subtle mb-3" data-aos="fade-left">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">₹ 40 Room</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="card-text text-dark mb-0">
                                Each room has 5 questions. Accuracy and speed decide the winner.
                            </p>
                            <a href="#" class="btn btn-info btn-sm ms-3" data-bs-toggle="modal" data-bs-target="#exampleModal">Join Now</a>
                        </div>
                    </div>
                </div>
                <div class="card bg-warning-subtle mb-3" data-aos="fade-right">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">₹ 70 Room</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="card-text text-dark mb-0">
                                Each room has 5 questions. Accuracy and speed decide the winner.
                            </p>
                            <a href="#"
                                class="btn btn-warning btn-sm ms-3 disabled pointer-events-none"
                                aria-disabled="true">
                                Not Available
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card bg-danger-subtle mb-3" data-aos="fade-left">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">₹ 90 Room</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="card-text text-dark mb-0">
                                Each room has 5 questions. Accuracy and speed decide the winner.
                            </p>
                            <a href="#"
                                class="btn btn-danger btn-sm ms-3 disabled pointer-events-none"
                                aria-disabled="true">
                                Not Available
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- Modal -->
        <div class="modal fade"
            id="exampleModal"
            tabindex="-1"
            aria-labelledby="exampleModalLabel"
            aria-hidden="true"
            data-bs-theme="dark">

            <div class="modal-dialog">
                <form action="game1-selection.php" method="get">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">
                                ⚠️ Confirm Room Entry
                            </h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p class="fw-bold mb-1 text-white">
                                Do you really want to join this room?
                            </p>
                            <p class="mb-0">
                                Your room amount will be deducted from your wallet.
                                Please proceed to enter.
                            </p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-success">
                                Yes, Join Room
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