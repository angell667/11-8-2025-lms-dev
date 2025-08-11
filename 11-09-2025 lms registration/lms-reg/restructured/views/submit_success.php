<?php
/**
 * Submit Success View
 * 
 * This view displays a success message after course registration.
 */

// Set page title
$page_title = "Registration Successful";

// Include header
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-5 fade-in">
    <div class="row">
        <div class="col-md-6 mx-auto text-center">
            <div class="card">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    </div>
                    <h2 class="card-title mb-3">Registration Successful!</h2>
                    <p class="card-text mb-4">Your courses have been registered successfully.</p>
                    <div class="d-grid gap-2 col-md-8 mx-auto">
                        <a href="<?= BASE_URL ?>index.php" class="btn btn-primary">Back to Home</a>
                        <a href="<?= BASE_URL ?>view.php" class="btn btn-outline-secondary">View Enrolled Courses</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Redirect to home page after 3 seconds
    setTimeout(function() {
        window.location.href = '<?= BASE_URL ?>index.php';
    }, 3000);
</script>

<?php
// Include footer
include_once __DIR__ . '/../includes/footer.php';
?>