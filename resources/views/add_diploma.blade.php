@extends('layout')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center">
                <div class="icon-circle bg-primary bg-gradient text-white me-3">
                    <i class="fas fa-plus-circle fa-2x"></i>
                </div>
                <div>
                    <h2 class="mb-0 fw-bold">Add New Diploma</h2>
                    <p class="text-muted mb-0">Create a new blockchain-secured diploma certificate</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent border-0 pt-4 pb-0">
                    <!-- Progress Steps -->
                    <div class="progress-steps">
                        <div class="row g-0">
                            <div class="col-4">
                                <div class="step-item active">
                                    <div class="step-number">1</div>
                                    <div class="step-text">Student Info</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="step-item">
                                    <div class="step-number">2</div>
                                    <div class="step-text">Degree Details</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="step-item">
                                    <div class="step-number">3</div>
                                    <div class="step-text">Verification</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="/add" id="diplomaForm">
                        @csrf

                        <!-- Student Information Section -->
                        <div class="form-section mb-4">
                            <h5 class="section-title mb-3">
                                <i class="fas fa-user-graduate text-primary me-2"></i>
                                Student Information
                            </h5>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="student_name" class="form-label fw-semibold">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-user text-primary"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control form-control-lg border-start-0 ps-0 @error('student_name') is-invalid @enderror" 
                                               id="student_name" 
                                               name="student_name" 
                                               placeholder="Nguyen Van A" 
                                               value="{{ old('student_name') }}"
                                               required>
                                    </div>
                                    @error('student_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="student_id" class="form-label fw-semibold">
                                        Student ID <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-id-card text-primary"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control border-start-0 ps-0 @error('student_id') is-invalid @enderror" 
                                               id="student_id" 
                                               name="student_id" 
                                               placeholder="20210001" 
                                               value="{{ old('student_id') }}"
                                               required>
                                    </div>
                                    @error('student_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Degree Information Section -->
                        <div class="form-section mb-4">
                            <h5 class="section-title mb-3">
                                <i class="fas fa-graduation-cap text-primary me-2"></i>
                                Degree Information
                            </h5>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="degree" class="form-label fw-semibold">
                                        Degree Type <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-certificate text-primary"></i>
                                        </span>
                                        <select class="form-select border-start-0 ps-0 @error('degree') is-invalid @enderror" 
                                                id="degree" 
                                                name="degree" 
                                                required>
                                            <option value="" selected disabled>-- Select Degree Type --</option>
                                            <option value="Bachelor" {{ old('degree') == 'Bachelor' ? 'selected' : '' }}>Bachelor's Degree</option>
                                            <option value="Master" {{ old('degree') == 'Master' ? 'selected' : '' }}>Master's Degree</option>
                                            <option value="PhD" {{ old('degree') == 'PhD' ? 'selected' : '' }}>PhD</option>
                                            <option value="Associate" {{ old('degree') == 'Associate' ? 'selected' : '' }}>Associate Degree</option>
                                            <option value="Diploma" {{ old('degree') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                                            <option value="Certificate" {{ old('degree') == 'Certificate' ? 'selected' : '' }}>Certificate</option>
                                        </select>
                                    </div>
                                    @error('degree')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="issue_date" class="form-label fw-semibold">
                                        Issue Date <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-calendar-alt text-primary"></i>
                                        </span>
                                        <input type="date" 
                                               class="form-control border-start-0 ps-0 @error('issue_date') is-invalid @enderror" 
                                               id="issue_date" 
                                               name="issue_date" 
                                               value="{{ old('issue_date') }}"
                                               required>
                                    </div>
                                    @error('issue_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Options -->
                        <div class="form-section mb-4">
                            <h5 class="section-title mb-3">
                                <i class="fas fa-cog text-primary me-2"></i>
                                Additional Options
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="sendEmail" name="send_email">
                                        <label class="form-check-label" for="sendEmail">
                                            <i class="fas fa-envelope me-1 text-muted"></i>
                                            Send notification email to student
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="printCopy" name="print_copy">
                                        <label class="form-check-label" for="printCopy">
                                            <i class="fas fa-print me-1 text-muted"></i>
                                            Generate printable copy
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="/" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to List
                            </a>
                            <div>
                                <button type="reset" class="btn btn-light me-2" id="resetBtn">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save me-1"></i>Add to Blockchain
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Card Footer with Blockchain Info -->
                <div class="card-footer bg-light border-0 py-3">
                    <div class="d-flex align-items-center text-muted">
                        <i class="fas fa-link me-2 text-primary"></i>
                        <small class="flex-grow-1">This diploma will be permanently stored on the blockchain network</small>
                        <span class="badge bg-success">
                            <i class="fas fa-lock me-1"></i>Secured
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-primary text-white mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="fas fa-shield-alt me-2"></i>Blockchain Benefits
                    </h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Tamper-proof certificates</li>
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Instant verification</li>
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Globally accessible</li>
                        <li><i class="fas fa-check-circle me-2"></i>Permanent record</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Quick Tips
                    </h5>
                    <p class="small text-muted mb-2">
                        <i class="fas fa-dot-circle me-2 text-primary" style="font-size: 8px;"></i>
                        Double-check student information before submitting
                    </p>
                    <p class="small text-muted mb-2">
                        <i class="fas fa-dot-circle me-2 text-primary" style="font-size: 8px;"></i>
                        The issue date cannot be in the future
                    </p>
                    <p class="small text-muted mb-0">
                        <i class="fas fa-dot-circle me-2 text-primary" style="font-size: 8px;"></i>
                        All fields marked with * are required
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* Progress Steps */
    .progress-steps {
        padding: 10px 0 20px;
    }

    .step-item {
        text-align: center;
        position: relative;
    }

    .step-item.active .step-number {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
    }

    .step-item.active .step-text {
        color: #667eea;
        font-weight: 600;
    }

    .step-number {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .step-text {
        font-size: 0.85rem;
        color: #6c757d;
    }

    /* Section Title */
    .section-title {
        color: #333;
        font-size: 1.1rem;
        border-left: 4px solid #667eea;
        padding-left: 15px;
        margin-left: -15px;
    }

    /* Form Controls */
    .form-control, .form-select {
        border: 2px solid #e9ecef;
        padding: 0.6rem 0.75rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.1);
    }

    .input-group-text {
        border: 2px solid #e9ecef;
        border-right: none;
        background: white;
    }

    .input-group .form-control {
        border-left: none;
    }

    .input-group .form-control:focus {
        border-left: none;
    }

    /* Buttons */
    .btn {
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        position: relative;
        overflow: hidden;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-primary::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-primary:active::after {
        width: 300px;
        height: 300px;
    }

    .btn-light {
        background: #f8f9fa;
        border: 2px solid #e9ecef;
    }

    .btn-light:hover {
        background: #e9ecef;
        border-color: #dee2e6;
    }

    /* Validation Styles */
    .is-invalid {
        border-color: #dc3545 !important;
    }

    .invalid-feedback {
        font-size: 0.85rem;
        margin-top: 5px;
    }

    /* Checkbox Styles */
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }

    /* Card Styles */
    .card {
        border-radius: 15px;
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .icon-circle {
            width: 45px;
            height: 45px;
        }
        
        .icon-circle i {
            font-size: 1.2rem;
        }
        
        h2 {
            font-size: 1.5rem;
        }
        
        .step-text {
            font-size: 0.7rem;
        }
    }

    /* Loading State for Submit Button */
    .btn-primary.loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .btn-primary.loading i {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Form validation before submit
    $('#diplomaForm').on('submit', function(e) {
        var isValid = true;
        
        // Check required fields
        $(this).find('[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.is-invalid').first().offset().top - 100
            }, 500);
        } else {
            // Add loading state to submit button
            $('#submitBtn').addClass('loading').html('<i class="fas fa-spinner fa-spin me-1"></i>Processing...');
        }
    });

    // Reset button confirmation
    $('#resetBtn').on('click', function(e) {
        if ($('#diplomaForm').find('input, select').serialize() !== '') {
            if (!confirm('Are you sure you want to reset all fields?')) {
                e.preventDefault();
            }
        }
    });

    // Real-time validation
    $('.form-control, .form-select').on('input change', function() {
        if ($(this).val()) {
            $(this).removeClass('is-invalid');
        }
    });

    // Prevent future dates in issue_date
    var today = new Date().toISOString().split('T')[0];
    $('#issue_date').attr('max', today);

    // Auto-format student name (capitalize first letter of each word)
    $('#student_name').on('blur', function() {
        var name = $(this).val();
        if (name) {
            name = name.toLowerCase().replace(/\b\w/g, function(l) {
                return l.toUpperCase();
            });
            $(this).val(name);
        }
    });

    // Student ID validation (alphanumeric)
    $('#student_id').on('input', function() {
        this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
    });

    // Progress steps animation
    $('.form-control, .form-select').on('focus', function() {
        var section = $(this).closest('.form-section').index();
        $('.step-item').removeClass('active');
        $('.step-item').eq(section).addClass('active');
    });
});
</script>
@endpush