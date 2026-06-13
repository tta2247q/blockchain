@extends('layout')

@section('content')
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-info text-white text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-search fa-3x"></i>
                    </div>
                    <h3 class="mb-0">Search Diploma</h3>
                    <p class="mb-0 mt-2">Verify your diploma on blockchain</p>
                </div>

                <div class="card-body p-5">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="GET" action="/search">
                        <div class="mb-4">
                            <label for="student_id" class="form-label fw-bold">Student ID</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-id-card text-info"></i>
                                </span>
                                <input type="text" 
                                       class="form-control border-start-0 ps-0" 
                                       id="student_id" 
                                       name="student_id" 
                                       placeholder="Enter student ID"
                                       value="{{ old('student_id') }}"
                                       required>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Enter your student ID to search for your diploma
                            </small>
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-info btn-lg">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                        </div>
                    </form>

                    @if (isset($diploma) && $diploma)
                        <div class="mt-5 pt-4 border-top">
                            <h5 class="mb-4">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Diploma Found
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Student Name</small>
                                    <h6 class="mb-0">{{ $diploma->student_name }}</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Student ID</small>
                                    <h6 class="mb-0">{{ $diploma->student_id }}</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Degree</small>
                                    <h6 class="mb-0">{{ $diploma->degree }}</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Issue Date</small>
                                    <h6 class="mb-0">{{ $diploma->issue_date }}</h6>
                                </div>
                            </div>

                            <div class="alert alert-light border mt-4">
                                <small class="text-muted d-block mb-2">Blockchain Hash (Verification)</small>
                                <code class="text-break small">{{ $diploma->hash }}</code>
                            </div>

                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-shield-alt me-2"></i>
                                <strong>Verified!</strong> This diploma is authentic and registered on blockchain.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>

                            <div class="text-center">
                                <a href="/search" class="btn btn-outline-info">
                                    <i class="fas fa-search me-2"></i>Search Another
                                </a>
                            </div>
                        </div>
                    @elseif (isset($diploma) && !$diploma)
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Not Found!</strong> No diploma found with this student ID.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
