<?php
/**
 * View Courses
 * 
 * This view displays all enrolled courses with filtering options.
 */

// Set page title
$page_title = "View Enrolled Courses";

// Include header
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 fade-in">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Enrolled Courses</h4>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-2">
                            <label for="batch-filter" class="form-label">Batch</label>
                            <select id="batch-filter" class="form-select">
                                <option value="">All Batches</option>
                                <?php 
                                if (!empty($filterMap)) {
                                    foreach (array_keys($filterMap) as $batch) {
                                        echo "<option value=\"{$batch}\">{$batch}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="program-filter" class="form-label">Program</label>
                            <select id="program-filter" class="form-select" disabled>
                                <option value="">All Programs</option>
                                <?php 
                                if (!empty($filterMap)) {
                                    $allPrograms = [];
                                    foreach ($filterMap as $batch => $programs) {
                                        foreach (array_keys($programs) as $program) {
                                            if (!in_array($program, $allPrograms)) {
                                                $allPrograms[] = $program;
                                                echo "<option value=\"{$program}\">{$program}</option>";
                                            }
                                        }
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="semester-filter" class="form-label">Semester</label>
                            <select id="semester-filter" class="form-select" disabled>
                                <option value="">All Semesters</option>
                                <?php 
                                if (!empty($filterMap)) {
                                    $allSemesters = [];
                                    foreach ($filterMap as $batch => $programs) {
                                        foreach ($programs as $program => $semesters) {
                                            foreach (array_keys($semesters) as $semester) {
                                                if (!in_array($semester, $allSemesters)) {
                                                    $allSemesters[] = $semester;
                                                    echo "<option value=\"{$semester}\">{$semester}</option>";
                                                }
                                            }
                                        }
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="year-filter" class="form-label">Academic Year</label>
                            <select id="year-filter" class="form-select" disabled>
                                <option value="">All Years</option>
                                <?php 
                                if (!empty($filterMap)) {
                                    $allYears = [];
                                    foreach ($filterMap as $batch => $programs) {
                                        foreach ($programs as $program => $semesters) {
                                            foreach ($semesters as $semester => $years) {
                                                foreach (array_keys($years) as $year) {
                                                    if (!in_array($year, $allYears)) {
                                                        $allYears[] = $year;
                                                        echo "<option value=\"{$year}\">{$year}</option>";
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <!-- No Results Message -->
                    <div id="no-results-message" class="alert alert-info" style="display: none;">
                        No courses match the selected filters.
                    </div>
                    
                    <!-- Course Groups -->
                    <?php if (empty($groupedData)): ?>
                        <div class="alert alert-warning">
                            No enrolled courses found.
                        </div>
                    <?php else: ?>
                        <?php foreach ($groupedData as $csn_suffix => $courses): ?>
                            <?php 
                            // Extract batch, program, semester, and year from CSN suffix
                            $parts = explode('_', $csn_suffix);
                            $batch_program = explode('-', $parts[0]);
                            $batch = $batch_program[0];
                            $program = $batch_program[1];
                            $semester = $parts[1];
                            $year = $parts[2];
                            ?>
                            <div id="<?= $csn_suffix ?>" class="csn-group mb-4">
                                <div class="csn-group-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Batch:</strong> <?= htmlspecialchars($batch) ?> | 
                                            <strong>Program:</strong> <?= htmlspecialchars($program) ?>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <strong>Semester:</strong> <?= htmlspecialchars($semester) ?> | 
                                            <strong>Year:</strong> <?= htmlspecialchars($year) ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Course Code</th>
                                                <th>Course Title</th>
                                                <th>Credit Hours</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($courses as $course): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($course['course_code']) ?></td>
                                                    <td><?= htmlspecialchars($course['course_title']) ?></td>
                                                    <td><?= htmlspecialchars($course['credit_hours']) ?></td>
                                                    <td><?= htmlspecialchars(date('d M Y', strtotime($course['start_date']))) ?></td>
                                                    <td><?= htmlspecialchars(date('d M Y', strtotime($course['end_date']))) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>index.php" class="btn btn-primary">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include_once __DIR__ . '/../includes/footer.php';
?>