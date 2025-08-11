<?php
/**
 * Edit Courses View
 * 
 * This view allows editing of enrolled courses.
 */

// Set page title
$page_title = "Edit Enrolled Courses";

// Include header
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 fade-in">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit Enrolled Courses</h4>
                    <div>
                        <span class="badge bg-info"><?= htmlspecialchars($batch) ?></span>
                        <span class="badge bg-secondary"><?= htmlspecialchars($program) ?></span>
                        <span class="badge bg-dark">Semester <?= htmlspecialchars($semester) ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($courses)): ?>
                        <div class="alert alert-warning">
                            No courses found for the selected criteria.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Check or uncheck courses to add or remove them from your enrollment.
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">Select</th>
                                        <th>Course Code</th>
                                        <th>Course Title</th>
                                        <th>Credit Hours</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($courses as $course): ?>
                                        <?php 
                                        $isEnrolled = in_array($course['course_code'], $enrolled_courses);
                                        $rowClass = $isEnrolled ? 'table-success' : '';
                                        ?>
                                        <tr class="<?= $rowClass ?> course-row">
                                            <td>
                                                <input type="checkbox" 
                                                    class="form-check-input course-checkbox ajax-course-checkbox" 
                                                    <?= $isEnrolled ? 'checked' : '' ?>
                                                    data-course-code="<?= htmlspecialchars($course['course_code']) ?>"
                                                    data-course-title="<?= htmlspecialchars($course['course_title']) ?>"
                                                    data-credit-hours="<?= htmlspecialchars($course['credit_hours']) ?>"
                                                    data-semester="<?= htmlspecialchars($semester) ?>"
                                                    data-batch="<?= htmlspecialchars($batch) ?>"
                                                    data-program="<?= htmlspecialchars($program) ?>"
                                                    data-year="<?= htmlspecialchars($year_code) ?>">
                                            </td>
                                            <td><?= htmlspecialchars($course['course_code']) ?></td>
                                            <td><?= htmlspecialchars($course['course_title']) ?></td>
                                            <td><?= htmlspecialchars($course['credit_hours']) ?></td>
                                            <td class="status-cell">
                                                <?php if ($isEnrolled): ?>
                                                    <span class="badge bg-success">Enrolled</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Not Enrolled</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?= BASE_URL ?>index.php" class="btn btn-primary">Back to Home</a>
                        <a href="<?= BASE_URL ?>view.php" class="btn btn-secondary">View All Enrollments</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="confirmationModalLabel">Course Updated</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Content will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include_once __DIR__ . '/../includes/footer.php';
?>