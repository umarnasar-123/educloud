<div class="row" data-aos="fade-up">
    <div class="col-md-6">
        <!-- Student Information Card -->
        <div class="id-card-container" data-aos="zoom-in">
            <div class="id-card-header">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">badge</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Student ID Card</h3>
                        <p class="card-subtitle-modern">Complete student information for ID card generation</p>
                    </div>
                </div>
            </div>

            <div class="id-card-content">
                @if (session()->has('message'))
                    <div class="alert alert-success" data-aos="fade-down">
                        <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                        {{ session()->get('message') }}
                    </div>
                @endif

                <div class="id-card-preview">
                    <!-- Student Image -->
                    <div class="student-image-container">
                        @php
                            if (isset($student->student_id)) {
                                $student_picture = DB::table('students_pictures')
                                    ->where('student_id', $student->student_id)
                                    ->first();
                                $student_picture = fetchLowercaseResults($student_picture);
                            }
                        @endphp
                        @if (isset($student_picture))
                            <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                 class="student-image" alt="Student Picture">
                        @else
                            <img class="student-image" src="/public/profile_images/dummy.jpg" 
                                 alt="Student Picture Is Missing">
                        @endif
                    </div>

                    <!-- Student Information Grid -->
                    <div class="student-info-grid">
                        <div class="info-item">
                            <div class="info-label">Student ID</div>
                            <div class="info-value highlight">{{ $card_data->student_id }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Student Name</div>
                            <div class="info-value">{{ $card_data->student_name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Father Name</div>
                            <div class="info-value">{{ $card_data->father_name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Project Name</div>
                            <div class="info-value">{{ $card_data->project }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Faculty Name</div>
                            <div class="info-value">{{ $card_data->faculty }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Year</div>
                            <div class="info-value highlight">{{ $card_data->year }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Enrollment No</div>
                            <div class="info-value">{{ $card_data->reg_no }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">CNIC</div>
                            <div class="info-value">
                                {{ $card_data->n1 . $card_data->n2 . $card_data->n3 . $card_data->n4 . $card_data->n5 . $card_data->n6 . $card_data->n7 . $card_data->n8 . $card_data->n9 . $card_data->n10 . $card_data->n11 . $card_data->n12 . $card_data->n13 . $card_data->n14 . $card_data->n15 }}
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Date of Birth</div>
                            <div class="info-value">{{ date('d-M-Y', strtotime($card_data->dob)) }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Blood Group</div>
                            <div class="info-value danger">{{ $card_data->blood_group }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Student Cell</div>
                            <div class="info-value">{{ $card_data->student_cell_no }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Hostel Status</div>
                            <div class="info-value {{ $card_data->hostel_status == 'Active' ? 'success' : 'danger' }}">
                                {{ $card_data->hostel_status }}
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Transport Status</div>
                            <div class="info-value {{ $card_data->transport_status == 'Active' ? 'success' : 'danger' }}">
                                {{ $card_data->transport_status }}
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Program</div>
                            <div class="info-value highlight">{{ $card_data->program_short_name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Program Start</div>
                            <div class="info-value">{{ date('d-M-Y', strtotime($card_data->program_start_date)) }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Program End</div>
                            <div class="info-value">{{ date('d-M-Y', strtotime($card_data->program_end_date)) }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Admission Date</div>
                            <div class="info-value">{{ date('d-M-Y', strtotime($card_data->admission_date)) }}</div>
                        </div>
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <div class="info-label">Address</div>
                            <div class="info-value">{{ $card_data->address }}</div>
                        </div>
                    </div>

                    <!-- Print Card Button -->
                    <div class="card-actions">
                        <a href="{{ url('/studentcenter/std-card-print/' . $card_data->student_id) }}" 
                           target="_blank" id="print_btn" class="btn-print">
                            <i class="material-icons-round">print</i>
                            Print ID Card
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <!-- RFID Management Card -->
        <div class="id-card-container" data-aos="zoom-in" data-aos-delay="200">
            <div class="id-card-header">
                <div class="card-header-content">
                    <div class="card-header-icon">
                        <i class="material-icons-round">credit_card</i>
                    </div>
                    <div>
                        <h3 class="card-title-modern">Card Management</h3>
                        <p class="card-subtitle-modern">Manage RFID and card issuance status</p>
                    </div>
                </div>
            </div>

            <div class="id-card-content">
                <!-- Status Message Area -->
                <div id="statusMessage" style="display: none;" class="alert alert-success" data-aos="fade-down">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                    <span id="messageText">RFID Card Issue Status Duplicate Card Status Has been updated!</span>
                </div>

                <!-- Student Image -->
                <div class="student-image-container">
                    @if (isset($student_picture))
                        <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                             class="student-image" alt="Student Picture">
                    @else
                        <img class="student-image" src="/public/profile_images/dummy.jpg" 
                             alt="Student Picture Is Missing">
                    @endif
                </div>

                <!-- Student ID Display -->
                <div class="info-item mb-4">
                    <div class="info-label">Student ID</div>
                    <div class="info-value highlight">{{ $card_data->student_id }}</div>
                </div>

                <!-- RFID Management Form -->
                <form id="rfidForm" class="rfid-management-form">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $card_data->student_id }}">

                    <!-- RFID Number -->
                    <div class="form-group-modern">
                        <label for="rfid_num" class="form-label-modern">RFID Number</label>
                        @if($card_data->rfid != null)
                            <input type="text" class="form-control-modern" value="{{ $card_data->rfid }}" 
                                   id="rfid_num" name="rfid_num" required>
                        @else
                            <input type="text" class="form-control-modern" id="rfid_num" name="rfid_num" 
                                   placeholder="Enter RFID Number" required>
                        @endif
                    </div>

                    <!-- Issued Status -->
                    <div class="form-group-modern">
                        <label for="issued_status" class="form-label-modern">Issued Status</label>
                        <select class="form-control-modern" id="issued_status" name="issued_card">
                            @if($card_data->card_issued_status == 'Y')
                                <option value="Y" selected>Yes</option>
                                <option value="N">No</option>
                            @else
                                <option value="Y">Yes</option>
                                <option value="N" selected>No</option>
                            @endif
                        </select>
                    </div>

                    <!-- Duplicate Status -->
                    <div class="form-group-modern">
                        <label for="duplicat_card_status" class="form-label-modern">Duplicate Status</label>
                        <select class="form-control-modern" id="duplicat_card_status" name="duplicat_card">
                            @if($card_data->card_dup_status == 'Y')
                                <option value="Y" selected>Yes</option>
                                <option value="N">No</option>
                            @else
                                <option value="Y">Yes</option>
                                <option value="N" selected>No</option>
                            @endif
                        </select>
                    </div>

                    <!-- Update Button -->
                    <div class="card-actions">
                        <button type="button" class="btn-modern rfid" onclick="formTest();" id="updateBtn">
                            <i class="material-icons-round">update</i>
                            Update Card Data
                        </button>
                    </div>
                </form>

                <!-- Status Indicators -->
                <div class="status-indicators mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">Current Issued Status</div>
                                <div class="info-value">
                                    <span class="status-badge {{ $card_data->card_issued_status == 'Y' ? 'status-active' : 'status-inactive' }}">
                                        <i class="material-icons-round" style="font-size: 14px;">
                                            {{ $card_data->card_issued_status == 'Y' ? 'check_circle' : 'cancel' }}
                                        </i>
                                        {{ $card_data->card_issued_status == 'Y' ? 'Issued' : 'Not Issued' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">Duplicate Status</div>
                                <div class="info-value">
                                    <span class="status-badge {{ $card_data->card_dup_status == 'Y' ? 'status-active' : 'status-inactive' }}">
                                        <i class="material-icons-round" style="font-size: 14px;">
                                            {{ $card_data->card_dup_status == 'Y' ? 'content_copy' : 'layers_clear' }}
                                        </i>
                                        {{ $card_data->card_dup_status == 'Y' ? 'Duplicate' : 'Original' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Additional Styles for ID Card Section */
    .rfid-management-form {
        margin-top: 20px;
    }

    .status-indicators {
        border-top: 1px solid #e9ecef;
        padding-top: 20px;
    }

    .status-badge {
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: var(--transition);
    }

    .status-badge:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .status-active {
        background: rgba(76, 201, 240, 0.15);
        color: var(--success);
        border: 1px solid rgba(76, 201, 240, 0.3);
    }

    .status-inactive {
        background: rgba(239, 35, 60, 0.15);
        color: var(--danger);
        border: 1px solid rgba(239, 35, 60, 0.3);
    }

    .status-pending {
        background: rgba(248, 150, 30, 0.15);
        color: var(--warning);
        border: 1px solid rgba(248, 150, 30, 0.3);
    }

    /* Form enhancements */
    .form-group-modern {
        margin-bottom: 20px;
    }

    /* Animation for status updates */
    @keyframes slideInStatus {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .status-update {
        animation: slideInStatus 0.5s ease-out;
    }

    /* Loading state for update button */
    .btn-loading {
        position: relative;
        overflow: hidden;
    }

    .btn-loading::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% {
            left: -100%;
        }
        100% {
            left: 100%;
        }
    }
</style>

<script>
    // Enhanced formTest function with modern UI
    function formTest() {
        const selectedStdId = '{{ $card_data->student_id }}';
        const rfid_num = document.getElementById('rfid_num').value;
        const issued_status = document.getElementById('issued_status').value;
        const duplicat_card_status = document.getElementById('duplicat_card_status').value;
        const updateBtn = document.getElementById('updateBtn');

        // Enhanced confirmation with modern UI
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Confirm Update',
                html: `
                    <div class="text-left">
                        <p><strong>Student ID:</strong> ${selectedStdId}</p>
                        <p><strong>RFID:</strong> ${rfid_num || 'Not set'}</p>
                        <p><strong>Issued Status:</strong> ${issued_status === 'Y' ? 'Yes' : 'No'}</p>
                        <p><strong>Duplicate Status:</strong> ${duplicat_card_status === 'Y' ? 'Yes' : 'No'}</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4361ee',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, update it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    popup: 'animated bounceIn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    performStatusUpdate(selectedStdId, rfid_num, issued_status, duplicat_card_status, updateBtn);
                }
            });
        } else {
            if (confirm("Are you sure to update status?")) {
                performStatusUpdate(selectedStdId, rfid_num, issued_status, duplicat_card_status, updateBtn);
            }
        }
    }

    /**
     * Perform status update via AJAX with enhanced UI
     */
    function performStatusUpdate(studentId, rfidNum, issuedStatus, duplicateStatus, buttonElement) {
        // Show loading state
        const originalHTML = buttonElement.innerHTML;
        buttonElement.innerHTML = '<i class="material-icons-round">hourglass_empty</i> Updating...';
        buttonElement.classList.add('btn-loading');
        buttonElement.disabled = true;

        $.ajax({
            url: '{{ route("student-card-rfid-post") }}',
            type: 'POST',
            data: {
                "_token": "{{ csrf_token() }}",
                search_std_id: studentId,
                rfid_num: rfidNum,
                issued_status: issuedStatus,
                duplicat_card_status: duplicateStatus
            },
            success: function(data) {
                // Remove loading state
                buttonElement.innerHTML = '<i class="material-icons-round">check_circle</i> Updated Successfully';
                buttonElement.classList.remove('btn-loading');
                buttonElement.classList.remove('btn-modern');
                buttonElement.classList.add('btn-print');

                // Show success message
                const statusMessage = document.getElementById('statusMessage');
                const messageText = document.getElementById('messageText');
                messageText.textContent = 'RFID Card Issue Status Duplicate Card Status Has been updated!';
                statusMessage.style.display = 'block';
                statusMessage.classList.add('status-update');

                // Update status indicators
                updateStatusIndicators(issuedStatus, duplicateStatus);

                // Reset button after delay
                setTimeout(() => {
                    buttonElement.innerHTML = originalHTML;
                    buttonElement.classList.remove('btn-print');
                    buttonElement.classList.add('btn-modern');
                    buttonElement.disabled = false;
                    
                    // Hide status message after 5 seconds
                    setTimeout(() => {
                        statusMessage.style.display = 'none';
                        statusMessage.classList.remove('status-update');
                    }, 5000);
                }, 2000);

                // Show success notification
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Card status updated successfully',
                        icon: 'success',
                        confirmButtonColor: '#4361ee',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Update error:', error);
                
                // Reset button state
                buttonElement.innerHTML = originalHTML;
                buttonElement.classList.remove('btn-loading');
                buttonElement.disabled = false;

                // Show error message
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to update card status',
                        icon: 'error',
                        confirmButtonColor: '#ef233c'
                    });
                } else {
                    alert('Error updating status!');
                }
            }
        });
    }

    /**
     * Update status indicators with animation
     */
    function updateStatusIndicators(issuedStatus, duplicateStatus) {
        const issuedBadge = document.querySelector('.status-indicators .col-md-6:first-child .status-badge');
        const duplicateBadge = document.querySelector('.status-indicators .col-md-6:last-child .status-badge');

        // Update issued status
        if (issuedBadge) {
            issuedBadge.className = 'status-badge ' + (issuedStatus === 'Y' ? 'status-active' : 'status-inactive');
            issuedBadge.innerHTML = `
                <i class="material-icons-round" style="font-size: 14px;">
                    ${issuedStatus === 'Y' ? 'check_circle' : 'cancel'}
                </i>
                ${issuedStatus === 'Y' ? 'Issued' : 'Not Issued'}
            `;
            issuedBadge.style.animation = 'bounceIn 0.6s ease-out';
        }

        // Update duplicate status
        if (duplicateBadge) {
            duplicateBadge.className = 'status-badge ' + (duplicateStatus === 'Y' ? 'status-active' : 'status-inactive');
            duplicateBadge.innerHTML = `
                <i class="material-icons-round" style="font-size: 14px;">
                    ${duplicateStatus === 'Y' ? 'content_copy' : 'layers_clear'}
                </i>
                ${duplicateStatus === 'Y' ? 'Duplicate' : 'Original'}
            `;
            duplicateBadge.style.animation = 'bounceIn 0.6s ease-out';
        }

        // Remove animation after completion
        setTimeout(() => {
            if (issuedBadge) issuedBadge.style.animation = '';
            if (duplicateBadge) duplicateBadge.style.animation = '';
        }, 600);
    }

    // Add input animations
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('#rfidForm input, #rfidForm select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Add hover effects to status badges
        const badges = document.querySelectorAll('.status-badge');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>