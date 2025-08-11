<?php
/**
 * Home View
 * 
 * This view displays the main registration form.
 */

// Set page title
$page_title = "Course Registration";

// Include header
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 fade-in">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Course Registration Form</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error']; ?>
                            <?php unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= BASE_URL ?>index.php" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="batch" class="form-label">Batch</label>
                                <select name="batch" id="batch" class="form-select" required>
                                    <option value="">Select Batch</option>
                                    <?php foreach ($batches as $batch): ?>
                                        <option value="<?= htmlspecialchars($batch['batch_name']) ?>">
                                            <?= htmlspecialchars($batch['batch_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="program" class="form-label">Program</label>
                                <select name="program" id="program" class="form-select" required>
                                    <option value="">Select Program</option>
                                    <?php foreach ($programs as $program): ?>
                                        <option value="<?= htmlspecialchars($program['program_name']) ?>">
                                            <?= htmlspecialchars($program['program_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="semester" class="form-label">Semester</label>
                                <select name="semester" id="semester" class="form-select" required>
                                    <option value="">Select Semester</option>
                                    <?php foreach ($semesters as $semester): ?>
                                        <option value="<?= htmlspecialchars($semester['semester_id']) ?>">
                                            <?= htmlspecialchars($semester['semester_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="term" class="form-label">Term</label>
                                <select name="term" id="term" class="form-select" required>
                                    <option value="">Select Term</option>
                                    <?php foreach ($terms as $term): ?>
                                        <option value="<?= htmlspecialchars($term['term_name']) ?>">
                                            <?= htmlspecialchars($term['term_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="year_code" class="form-label">Year Code</label>
                                <input type="text" name="year_code" id="year_code" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="course_type" class="form-label">Course Type</label>
                                <select name="course_type" id="course_type" class="form-select">
                                    <option value="regular">Regular</option>
                                    <option value="repeat">Repeat</option>
                                    <option value="improve">Improve</option>
                                    <option value="summer">Summer</option>
                                    <option value="repeat/improve/summer">Repeat/Improve/Summer</option>
                                </select>
                            </div>
                        </div>
                        
                        <div id="current_semester_group" class="row mb-3" style="display: none;">
                            <div class="col-md-12">
                                <label for="current_semester" class="form-label">Current Semester</label>
                                <select name="current_semester" id="current_semester" class="form-select">
                                    <option value="">Select Current Semester</option>
                                    <?php foreach ($semesters as $semester): ?>
                                        <option value="<?= htmlspecialchars($semester['semester_id']) ?>">
                                            <?= htmlspecialchars($semester['semester_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted">For repeat/improve/summer courses, select the current semester.</small>
                            </div>
                        </div>
                        
                        <div id="special_csn_group" class="row mb-3" style="display: none;">
                            <div class="col-md-12">
                                <label for="special_csn" class="form-label">Special CSN (Optional)</label>
                                <input type="text" name="special_csn" id="special_csn" class="form-control">
                                <small class="form-text text-muted">Leave blank for auto-generation.</small>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary">Continue to Course Selection</button>
                            <a href="<?= BASE_URL ?>view.php" class="btn btn-outline-secondary">View Enrolled Courses</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enrollment Exists Modal -->
<div class="modal fade" id="enrollmentExistsModal" tabindex="-1" aria-labelledby="enrollmentExistsModalLabel" aria-hidden="true" data-show="<?= isset($_SESSION['show_enrollment_modal']) && $_SESSION['show_enrollment_modal'] ? 'true' : 'false' ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="enrollmentExistsModalLabel">Enrollment Already Exists</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>An enrollment already exists for the selected batch, program, and semester.</p>
                <p>You can:</p>
                <ul>
                    <li>Edit the existing enrollment</li>
                    <li>View all enrollments</li>
                    <li>Select a different batch, program, or semester</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="<?= BASE_URL ?>edit.php" class="btn btn-primary">Edit Enrollment</a>
                <a href="<?= BASE_URL ?>view.php" class="btn btn-info">View Enrollments</a>
            </div>
        </div>
    </div>
</div>

<?php
// Clear the modal flag
if (isset($_SESSION['show_enrollment_modal'])) {
    unset($_SESSION['show_enrollment_modal']);
}

// Include footer
include_once __DIR__ . '/../includes/footer.php';
?>