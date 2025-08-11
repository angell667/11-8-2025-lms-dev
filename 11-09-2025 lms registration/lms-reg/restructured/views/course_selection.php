<?php
/**
 * Course Selection View
 * 
 * This view displays the course selection form and preview.
 */

// Set page title
$page_title = "Course Selection";

// Include header
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 fade-in">
    <?php if (!empty($preview_courses)): ?>
        <!-- Preview Selected Courses -->
        <div class="row mb-4">
            <div class="col-md-10 mx-auto">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Preview Selected Courses</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Course Title</th>
                                        <th>Credit Hours</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($preview_courses as $course): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($course['course_code']) ?></td>
                                            <td><?= htmlspecialchars($course['course_title']) ?></td>
                                            <td><?= htmlspecialchars($course['credit_hours']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <form action="<?= BASE_URL ?>submit_course.php" method="POST">
                            <?php foreach ($preview_courses as $course): ?>
                                <input type="hidden" name="selected_courses[]" value="<?= htmlspecialchars($course['course_code'] . '|' . $course['course_title'] . '|' . $course['credit_hours']) ?>">
                            <?php endforeach; ?>
                            
                            <div class="d-flex justify-content-between mt-3">
                                <a href="<?= BASE_URL ?>course_selection.php" class="btn btn-secondary">Back to Selection</a>
                                <button type="submit" name="register" class="btn btn-primary">Confirm & Register</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Course Selection Form -->
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Select Courses</h4>
                        <div>
                            <span class="badge bg-info"><?= htmlspecialchars($batch) ?></span>
                            <span class="badge bg-secondary"><?= htmlspecialchars($program) ?></span>
                            <span class="badge bg-dark">Semester <?= htmlspecialchars($semester) ?></span>
                            <?php if (!empty($course_type) && $course_type !== 'regular'): ?>
                                <span class="badge bg-warning text-dark"><?= ucfirst(htmlspecialchars($course_type)) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger">
                                <?= $_SESSION['error']; ?>
                                <?php unset($_SESSION['error']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (empty($courses)): ?>
                            <div class="alert alert-warning">
                                No courses found for the selected criteria.
                            </div>
                            <div class="d-grid gap-2">
                                <a href="<?= BASE_URL ?>index.php" class="btn btn-primary">Back to Home</a>
                            </div>
                        <?php else: ?>
                            <form action="<?= BASE_URL ?>course_selection.php" method="POST">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th width="50">Select</th>
                                                <th>Course Code</th>
                                                <th>Course Title</th>
                                                <th>Credit Hours</th>
                                                <?php if (in_array(strtolower($course_type), ['repeat', 'improve', 'summer', 'repeat/improve/summer'])): ?>
                                                    <th>Semester</th>
                                                <?php endif; ?>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($courses as $course): ?>
                                                <?php 
                                                $isEnrolled = in_array($course['course_code'], $enrolled_courses);
                                                $rowClass = $isEnrolled ? 'table-success' : '';
                                                ?>
                                                <tr class="<?= $rowClass ?>">
                                                    <td>
                                                        <input type="checkbox" name="selected_courses[]" value="<?= htmlspecialchars($course['course_code'] . '|' . $course['course_title'] . '|' . $course['credit_hours']) ?>" class="form-check-input course-checkbox" <?= $isEnrolled ? 'disabled' : '' ?>>
                                                    </td>
                                                    <td><?= htmlspecialchars($course['course_code']) ?></td>
                                                    <td><?= htmlspecialchars($course['course_title']) ?></td>
                                                    <td><?= htmlspecialchars($course['credit_hours']) ?></td>
                                                    <?php if (in_array(strtolower($course_type), ['repeat', 'improve', 'summer', 'repeat/improve/summer'])): ?>
                                                        <td><?= htmlspecialchars($course['semester']) ?></td>
                                                    <?php endif; ?>
                                                    <td>
                                                        <?php if ($isEnrolled): ?>
                                                            <span class="badge bg-success">Already Enrolled</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Available</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-3">
                                    <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">Back to Home</a>
                                    <button type="submit" name="preview" class="btn btn-primary">Preview Selected Courses</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once __DIR__ . '/../includes/footer.php';
?>