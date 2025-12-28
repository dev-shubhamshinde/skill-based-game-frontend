<?php
include 'partials/_header.php';
?>
<style>
    .option {
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .option:hover {
        background-color: #f8f9fa;
    }

    .submit-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<main class="main">
    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-10" data-aos="fade-right" data-aos-delay="200">
                    <div class="contact-form-card">
                        <div class="form-header">
                            <h3 class="mb-2">Quiz Game</h3>

                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">Question 4 of 5</h4>
                                <span class="fw-bold text-warning f-6"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clock-fill" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                                    </svg> 02:00</span>
                            </div>
                        </div>

                        <form action="game1-question5.php" method="get" class="php-email-form">

                            <div class="mb-3">
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" readonly>Question is here and options are bellow</textarea>
                            </div>
                            <div class="input-group mb-3 option">
                                <span class="input-group-text bg-dark text-white">A</span>
                                <input type="radio" name="answer" class="form-check-input d-none">
                                <input type="text" class="form-control pe-none" value="Option one here....." readonly>
                            </div>

                            <div class="input-group mb-3 option">
                                <span class="input-group-text bg-dark text-white">B</span>
                                <input type="radio" name="answer" class="form-check-input d-none">
                                <input type="text" class="form-control pe-none" value="Option two goes here....." readonly>
                            </div>

                            <div class="input-group mb-3 option">
                                <span class="input-group-text bg-dark text-white">C</span>
                                <input type="radio" name="answer" class="form-check-input d-none">
                                <input type="text" class="form-control pe-none" value="Option three goes here....." readonly>
                            </div>

                            <div class="input-group mb-3 option">
                                <span class="input-group-text bg-dark text-white">D</span>
                                <input type="radio" name="answer" class="form-check-input d-none">
                                <input type="text" class="form-control pe-none" value="Option four goes here....." readonly>
                            </div>
                            <button type="submit" class="submit-btn" id="nextBtn" disabled>
                                <span>Next Question</span>
                            </button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <br>
        <br>
    </section><!-- /Contact Section -->
    <script>
        const options = document.querySelectorAll('.option');
        const nextBtn = document.getElementById('nextBtn');

        options.forEach(option => {
            option.addEventListener('click', () => {

                // Remove active state from all
                options.forEach(o => o.classList.remove('border-success', 'bg-success-subtle'));

                // Add active state to selected
                option.classList.add('border-success', 'bg-success-subtle');

                // Mark radio as checked
                option.querySelector('input[type="radio"]').checked = true;

                // Enable button
                nextBtn.disabled = false;
            });
        });
    </script>

</main>

<?php
include 'partials/_footer.php';
?>