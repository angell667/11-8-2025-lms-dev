/**
 * Main JavaScript file for LMS Course Registration System
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Show enrollment exists modal if needed
    const enrollmentExistsModal = document.getElementById('enrollmentExistsModal');
    if (enrollmentExistsModal && enrollmentExistsModal.dataset.show === 'true') {
        new bootstrap.Modal(enrollmentExistsModal).show();
    }
    
    // Handle course type toggle
    setupCourseTypeToggle();
    
    // Handle year code computation
    setupYearCodeComputation();
    
    // Handle course selection
    setupCourseSelection();
    
    // Handle filter groups in view page
    setupFilterGroups();
});

/**
 * Setup course type toggle functionality
 */
function setupCourseTypeToggle() {
    const courseTypeSelect = document.getElementById('course_type');
    if (!courseTypeSelect) return;
    
    courseTypeSelect.addEventListener('change', function() {
        toggleCourseTypeFields();
    });
    
    // Initial toggle
    toggleCourseTypeFields();
}

/**
 * Toggle fields based on course type selection
 */
function toggleCourseTypeFields() {
    const courseTypeSelect = document.getElementById('course_type');
    if (!courseTypeSelect) return;
    
    const currentSemesterGroup = document.getElementById('current_semester_group');
    const specialCsnGroup = document.getElementById('special_csn_group');
    
    const isSpecialType = ['repeat', 'improve', 'summer', 'repeat/improve/summer'].includes(
        courseTypeSelect.value.toLowerCase()
    );
    
    if (currentSemesterGroup) {
        currentSemesterGroup.style.display = isSpecialType ? 'block' : 'none';
    }
    
    if (specialCsnGroup) {
        specialCsnGroup.style.display = isSpecialType ? 'block' : 'none';
    }
}

/**
 * Setup year code computation functionality
 */
function setupYearCodeComputation() {
    const semesterSelect = document.getElementById('semester');
    const termSelect = document.getElementById('term');
    const yearCodeInput = document.getElementById('year_code');
    
    if (!semesterSelect || !termSelect || !yearCodeInput) return;
    
    const updateYearCode = function() {
        const semester = semesterSelect.value;
        const term = termSelect.value;
        
        if (semester && term) {
            yearCodeInput.value = computeYearShort(semester, term);
        }
    };
    
    semesterSelect.addEventListener('change', updateYearCode);
    termSelect.addEventListener('change', updateYearCode);
    
    // Initial computation
    updateYearCode();
}

/**
 * Compute short year code based on semester and term
 * 
 * @param {string} semester - Semester value
 * @param {string} term - Term value
 * @return {string} - Computed year code
 */
function computeYearShort(semester, term) {
    // Get current year's last two digits
    const currentYear = new Date().getFullYear().toString().substr(-2);
    const nextYear = (parseInt(currentYear) + 1).toString().padStart(2, '0');
    
    // Fall = F + currentYear, Spring = S + nextYear
    if (term.toLowerCase() === 'fall') {
        return 'F' + currentYear;
    } else if (term.toLowerCase() === 'spring') {
        return 'S' + nextYear;
    } else {
        return term.charAt(0).toUpperCase() + currentYear; // Default
    }
}

/**
 * Setup course selection functionality
 */
function setupCourseSelection() {
    const courseCheckboxes = document.querySelectorAll('.course-checkbox');
    if (courseCheckboxes.length === 0) return;
    
    courseCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const row = this.closest('tr');
            if (this.checked) {
                row.classList.add('selected');
            } else {
                row.classList.remove('selected');
            }
        });
    });
    
    // Handle AJAX course toggle if on edit page
    setupAjaxCourseToggle();
}

/**
 * Setup AJAX course toggle functionality for edit page
 */
function setupAjaxCourseToggle() {
    const ajaxCourseCheckboxes = document.querySelectorAll('.ajax-course-checkbox');
    if (ajaxCourseCheckboxes.length === 0) return;
    
    ajaxCourseCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const courseCode = this.dataset.courseCode;
            const courseTitle = this.dataset.courseTitle;
            const creditHours = this.dataset.creditHours;
            const semester = this.dataset.semester;
            const batch = this.dataset.batch;
            const program = this.dataset.program;
            const year = this.dataset.year;
            const checked = this.checked;
            
            // Show loading indicator
            const row = this.closest('tr');
            const statusCell = row.querySelector('.status-cell');
            if (statusCell) {
                statusCell.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
            }
            
            // Send AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'controllers/CourseController.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (statusCell) {
                                statusCell.innerHTML = response.message;
                                
                                // Show confirmation modal
                                const confirmationModal = document.getElementById('confirmationModal');
                                if (confirmationModal) {
                                    const modalBody = confirmationModal.querySelector('.modal-body');
                                    if (modalBody) {
                                        modalBody.innerHTML = response.message;
                                    }
                                    new bootstrap.Modal(confirmationModal).show();
                                }
                            }
                        } catch (e) {
                            console.error('Error parsing JSON response:', e);
                            if (statusCell) {
                                statusCell.innerHTML = '❌ Error processing response';
                            }
                        }
                    } else {
                        console.error('AJAX request failed with status:', xhr.status);
                        if (statusCell) {
                            statusCell.innerHTML = '❌ Request failed';
                        }
                    }
                }
            };
            
            const data = [
                'action=toggleCourse',
                'course_code=' + encodeURIComponent(courseCode),
                'course_title=' + encodeURIComponent(courseTitle),
                'credit_hours=' + encodeURIComponent(creditHours),
                'semester=' + encodeURIComponent(semester),
                'batch=' + encodeURIComponent(batch),
                'program=' + encodeURIComponent(program),
                'year=' + encodeURIComponent(year),
                'checked=' + (checked ? '1' : '0')
            ].join('&');
            
            xhr.send(data);
        });
    });
}

/**
 * Setup filter groups functionality for view page
 */
function setupFilterGroups() {
    // Get filter elements
    const batchFilter = document.getElementById('batch-filter');
    const programFilter = document.getElementById('program-filter');
    const semesterFilter = document.getElementById('semester-filter');
    const yearFilter = document.getElementById('year-filter');
    
    if (!batchFilter) return;
    
    // Setup event listeners
    batchFilter.addEventListener('change', function() {
        updateFilters();
        filterGroups();
    });
    
    if (programFilter) {
        programFilter.addEventListener('change', function() {
            updateFilters();
            filterGroups();
        });
    }
    
    if (semesterFilter) {
        semesterFilter.addEventListener('change', function() {
            updateFilters();
            filterGroups();
        });
    }
    
    if (yearFilter) {
        yearFilter.addEventListener('change', function() {
            filterGroups();
        });
    }
    
    // Initial filter
    updateFilters();
    filterGroups();
}

/**
 * Update filter dropdowns based on selections
 */
function updateFilters() {
    const batchFilter = document.getElementById('batch-filter');
    const programFilter = document.getElementById('program-filter');
    const semesterFilter = document.getElementById('semester-filter');
    const yearFilter = document.getElementById('year-filter');
    
    if (!batchFilter || !programFilter || !semesterFilter || !yearFilter) return;
    
    const selectedBatch = batchFilter.value;
    const selectedProgram = programFilter.value;
    const selectedSemester = semesterFilter.value;
    
    // Enable/disable program filter based on batch selection
    if (selectedBatch === '') {
        programFilter.disabled = true;
        programFilter.value = '';
    } else {
        programFilter.disabled = false;
    }
    
    // Enable/disable semester filter based on program selection
    if (selectedProgram === '') {
        semesterFilter.disabled = true;
        semesterFilter.value = '';
    } else {
        semesterFilter.disabled = false;
    }
    
    // Enable/disable year filter based on semester selection
    if (selectedSemester === '') {
        yearFilter.disabled = true;
        yearFilter.value = '';
    } else {
        yearFilter.disabled = false;
    }
}

/**
 * Filter course groups based on selected filters
 */
function filterGroups() {
    const batchFilter = document.getElementById('batch-filter');
    const programFilter = document.getElementById('program-filter');
    const semesterFilter = document.getElementById('semester-filter');
    const yearFilter = document.getElementById('year-filter');
    
    if (!batchFilter) return;
    
    const selectedBatch = batchFilter.value;
    const selectedProgram = programFilter ? programFilter.value : '';
    const selectedSemester = semesterFilter ? semesterFilter.value : '';
    const selectedYear = yearFilter ? yearFilter.value : '';
    
    // Get all CSN groups
    const csnGroups = document.querySelectorAll('.csn-group');
    
    csnGroups.forEach(group => {
        const groupId = group.id; // Format: F22-bsciet_S3_F25
        let shouldShow = true;
        
        // Check batch filter
        if (selectedBatch !== '' && !groupId.startsWith(selectedBatch + '-')) {
            shouldShow = false;
        }
        
        // Check program filter
        if (shouldShow && selectedProgram !== '') {
            const programPart = groupId.split('-')[1]?.split('_')[0];
            if (programPart !== selectedProgram.toLowerCase()) {
                shouldShow = false;
            }
        }
        
        // Check semester filter
        if (shouldShow && selectedSemester !== '') {
            const semesterPart = groupId.split('_')[1];
            if (semesterPart !== selectedSemester) {
                shouldShow = false;
            }
        }
        
        // Check year filter
        if (shouldShow && selectedYear !== '') {
            const yearPart = groupId.split('_')[2];
            if (yearPart !== selectedYear) {
                shouldShow = false;
            }
        }
        
        // Show or hide the group
        group.style.display = shouldShow ? 'block' : 'none';
    });
    
    // Show message if no groups are visible
    const noResultsMessage = document.getElementById('no-results-message');
    if (noResultsMessage) {
        const visibleGroups = document.querySelectorAll('.csn-group[style="display: block;"]');
        noResultsMessage.style.display = visibleGroups.length === 0 ? 'block' : 'none';
    }
}