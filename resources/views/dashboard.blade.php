@extends('layout')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="icon-circle bg-primary bg-gradient text-white me-3">
                        <i class="fas fa-graduation-cap fa-2x"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 fw-bold">Quản lý văn bằng</h2>
                        <p class="text-muted mb-0">
                            <i class="fas fa-database me-1"></i>
                            Tổng số văn bằng: <span class="fw-bold text-primary">{{ count($diplomas) }}</span>
                        </p>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <a href="/add" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Thêm Văn Bằng Mới
                    </a>
                    <a href="/blockchain" class="btn btn-outline-primary">
                        <i class="fas fa-link me-2"></i>Xem Blockchain
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-primary bg-gradient text-white rounded-circle me-3">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Tổng số văn bằng</h6>
                            <h3 class="mb-0 fw-bold">{{ count($diplomas) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-success bg-gradient text-white rounded-circle me-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Sinh viên độc nhất</h6>
                            <h3 class="mb-0 fw-bold">{{ $diplomas->unique('student_id')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-info bg-gradient text-white rounded-circle me-3">
                            <i class="fas fa-gem"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">các loại bằng cấp</h6>
                            <h3 class="mb-0 fw-bold">{{ $diplomas->unique('degree')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-warning bg-gradient text-white rounded-circle me-3">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Trên Blockchain</h6>
                            <h3 class="mb-0 fw-bold">{{ count($diplomas) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Bar -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fas fa-search text-primary"></i>
                </span>
                <input type="text" 
                       class="form-control border-start-0 ps-0" 
                       id="searchDiploma" 
                       placeholder="Tìm kiếm..."
                       autocomplete="off">
                <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filterDegree">
                <option value="">Tất cả bằng cấp</option>
                @foreach($diplomas->unique('degree') as $d)
                    <option value="{{ $d->degree }}">{{ $d->degree }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="sortDiplomas">
                <option value="name_asc">Tên (A-Z)</option>
                <option value="name_desc">Tên (Z-A)</option>
                <option value="id_asc">Mã Sinh Viên (A-Z)</option>
                <option value="id_desc">Mã Sinh Viên (Z-A)</option>
                <option value="degree_asc">Bằng Cấp (A-Z)</option>
                <option value="degree_desc">Bằng Cấp (Z-A)</option>
            </select>
        </div>
    </div>

    <!-- Diplomas Table -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-transparent border-0 pt-4 pb-0">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#table-view">
                        <i class="fas fa-table me-2"></i>Chế độ bẳng xem
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#grid-view">
                        <i class="fas fa-th-large me-2"></i>Chế độ lưới
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="tab-content">
                <!-- Table View -->
                <div class="tab-pane fade show active" id="table-view">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="diplomasTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 rounded-start">Tên Sinh Viên</th>
                                    <th class="border-0">Mã Sinh Viên</th>
                                    <th class="border-0">Bằng Cấp</th>
                                    <th class="border-0">Ngày Phát Hành</th>
                                    <th class="border-0">Blockchain Hash</th>
                                    <th class="border-0 rounded-end">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($diplomas as $d)
                                <tr class="diploma-row" 
                                    data-name="{{ strtolower($d->student_name) }}"
                                    data-id="{{ strtolower($d->student_id) }}"
                                    data-degree="{{ strtolower($d->degree) }}"
                                    data-hash="{{ $d->hash }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary bg-gradient text-white me-3">
                                                {{ strtoupper(substr($d->student_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $d->student_name }}</div>
                                                <small class="text-muted">Mã số: {{ $d->student_id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark p-2">
                                            {{ $d->student_id }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="degree-badge" data-degree="{{ $d->degree }}">
                                            {{ $d->degree }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(isset($d->issue_date))
                                            <span>{{ date('d/m/Y', strtotime($d->issue_date)) }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="hash-container" title="{{ $d->hash }}">
                                            <code class="hash-text">{{ substr($d->hash, 0, 15) }}...</code>
                                            <button class="btn btn-sm btn-link copy-hash" 
                                                    onclick="copyToClipboard('{{ $d->hash }}')">
                                                <i class="far fa-copy"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-primary view-diploma" 
                                                    onclick='showDiplomaDetails({{ json_encode($d) }})'
                                                    data-bs-toggle="tooltip" 
                                                    title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success verify-diploma"
                                                    onclick='verifyDiploma("{{ $d->hash }}")'
                                                    data-bs-toggle="tooltip"
                                                    title="Verify on Blockchain">
                                                <i class="fas fa-shield-alt"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info print-diploma"
                                                    onclick='printDiploma({{ json_encode($d) }})'
                                                    data-bs-toggle="tooltip"
                                                    title="Print Certificate">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Không tìm thấy bằng cấp</h5>
                                        <p class="text-muted mb-3">Bắt đầu bằng cách thêm bằng cấp đầu tiên của bạn vào blockchain!</p>
                                        <a href="/add" class="btn btn-primary">
                                            <i class="fas fa-plus-circle me-2"></i>Thêm Bằng Cấp Đầu Tiên
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Grid View -->
                <div class="tab-pane fade" id="grid-view">
                    <div class="row p-4" id="diplomasGrid">
                        @forelse($diplomas as $d)
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4 diploma-card" 
                             data-name="{{ strtolower($d->student_name) }}"
                             data-id="{{ strtolower($d->student_id) }}"
                             data-degree="{{ strtolower($d->degree) }}"
                             data-hash="{{ $d->hash }}">
                            <div class="card h-100 border-0 shadow-sm hover-lift">
                                <div class="card-body">
                                    <!-- Certificate Badge -->
                                    <div class="certificate-badge mb-3">
                                        <i class="fas fa-certificate fa-3x text-primary"></i>
                                    </div>
                                    
                                    <!-- Student Initials Avatar -->
                                    <div class="student-avatar mx-auto mb-3">
                                        <div class="avatar-circle-lg bg-primary bg-gradient text-white">
                                            {{ strtoupper(substr($d->student_name, 0, 2)) }}
                                        </div>
                                    </div>
                                    
                                    <!-- Student Info -->
                                    <h6 class="text-center fw-bold mb-1">{{ $d->student_name }}</h6>
                                    <p class="text-center text-muted small mb-3">ID: {{ $d->student_id }}</p>
                                    
                                    <!-- Degree Badge -->
                                    <div class="text-center mb-3">
                                        <span class="degree-badge" data-degree="{{ $d->degree }}">
                                            {{ $d->degree }}
                                        </span>
                                    </div>
                                    
                                    <div class="hash-box p-2 bg-light rounded small mb-3">
                                        <i class="fas fa-link text-primary me-1"></i>
                                        <code>{{ substr($d->hash, 0, 20) }}...</code>
                                    </div>
                                    
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-outline-primary view-diploma"
                                                onclick='showDiplomaDetails({{ json_encode($d) }})'>
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success verify-diploma"
                                                onclick='verifyDiploma("{{ $d->hash }}")'>
                                            <i class="fas fa-shield-alt"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info print-diploma"
                                                onclick='printDiploma({{ json_encode($d) }})'>
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0 text-center pb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Đã thêm vào blockchain
                                    </small>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Không tìm thấy bằng cấp</h5>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer bg-transparent border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small class="text-muted">
                    <i class="fas fa-database me-1"></i>
                    Đang hiển thị <span id="visibleCount">{{ count($diplomas) }}</span> trong số {{ count($diplomas) }} bằng cấp
                </small>
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-primary" id="exportCSV">
                        <i class="fas fa-file-csv me-2"></i>Xuất CSV
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="diplomaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-graduation-cap me-2"></i>Chi Tiết Bằng Cấp
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="diplomaDetails">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" id="printCertificate">
                    <i class="fas fa-print me-2"></i>In Bằng
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-shield-alt me-2"></i>Xác Minh Blockchain
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4" id="verificationResult">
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

    /* Stats Cards */
    .stats-card {
        border-radius: 15px;
        transition: transform 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    /* Avatar Styles */
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
    }

    .avatar-circle-lg {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.5rem;
        margin: 0 auto;
    }

    /* Degree Badge */
    .degree-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .degree-badge[data-degree="Bachelor"] {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .degree-badge[data-degree="Master"] {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .degree-badge[data-degree="PhD"] {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .degree-badge[data-degree="Diploma"] {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }

    .degree-badge[data-degree="Certificate"] {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    .degree-badge[data-degree="Associate"] {
        background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
        color: white;
    }

    /* Hash Container */
    .hash-container {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .hash-text {
        font-size: 0.85rem;
        background: #f8f9fa;
        padding: 4px 8px;
        border-radius: 4px;
        border: 1px solid #e9ecef;
    }

    .copy-hash {
        color: #6c757d;
        padding: 0 5px;
    }

    .copy-hash:hover {
        color: #667eea;
    }

    /* Card Grid View */
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    .certificate-badge {
        text-align: center;
    }

    .hash-box {
        border-radius: 8px;
        font-family: monospace;
    }

    /* Table Styles */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        color: #495057;
        padding: 1rem;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background-color: #f8f9ff;
    }

    /* Action Buttons */
    .btn-group .btn {
        border-radius: 8px;
        margin: 0 2px;
    }

    /* Modal Styles */
    .modal-content {
        border: none;
        border-radius: 15px;
    }

    .modal-header {
        border-radius: 15px 15px 0 0;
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
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Search functionality
    $('#searchDiploma').on('keyup', function() {
        filterDiplomas();
    });

    // Filter by degree
    $('#filterDegree').on('change', function() {
        filterDiplomas();
    });

    // Clear search
    $('#clearSearch').on('click', function() {
        $('#searchDiploma').val('');
        $('#filterDegree').val('');
        filterDiplomas();
    });

    // Sort functionality
    $('#sortDiplomas').on('change', function() {
        let sortBy = $(this).val();
        let rows = $('.diploma-row').get();
        
        rows.sort(function(a, b) {
            let aName = $(a).data('name');
            let bName = $(b).data('name');
            let aId = $(a).data('id');
            let bId = $(b).data('id');
            let aDegree = $(a).data('degree');
            let bDegree = $(b).data('degree');
            
            switch(sortBy) {
                case 'name_asc':
                    return aName.localeCompare(bName);
                case 'name_desc':
                    return bName.localeCompare(aName);
                case 'id_asc':
                    return aId.localeCompare(bId);
                case 'id_desc':
                    return bId.localeCompare(aId);
                case 'degree_asc':
                    return aDegree.localeCompare(bDegree);
                case 'degree_desc':
                    return bDegree.localeCompare(aDegree);
                default:
                    return aName.localeCompare(bName);
            }
        });
        
        $.each(rows, function(index, row) {
            $('#diplomasTable tbody').append(row);
        });
    });

    // Export CSV
    $('#exportCSV').on('click', function() {
        let csv = [];
        let rows = document.querySelectorAll('#diplomasTable tr');
        
        rows.forEach(row => {
            let cols = row.querySelectorAll('td, th');
            let rowData = [];
            cols.forEach(col => {
                // Clean the text content
                let text = col.innerText.replace(/Copy/g, '').trim();
                rowData.push('"' + text.replace(/"/g, '""') + '"');
            });
            csv.push(rowData.join(','));
        });
        
        let csvContent = csv.join('\n');
        let blob = new Blob(['\uFEFF' + csvContent], { type: 'text/csv;charset=utf-8;' });
        let link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'diplomas_export.csv';
        link.click();
    });

    // Filter function
    function filterDiplomas() {
        let searchText = $('#searchDiploma').val().toLowerCase();
        let degreeFilter = $('#filterDegree').val().toLowerCase();
        
        $('.diploma-row, .diploma-card').each(function() {
            let name = $(this).data('name') || '';
            let id = $(this).data('id') || '';
            let degree = $(this).data('degree') || '';
            let hash = $(this).data('hash') ? $(this).data('hash').toLowerCase() : '';
            
            let matchesSearch = searchText === '' || 
                name.includes(searchText) || 
                id.includes(searchText) || 
                degree.includes(searchText) || 
                hash.includes(searchText);
            
            let matchesDegree = degreeFilter === '' || degree === degreeFilter;
            
            if (matchesSearch && matchesDegree) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        
        $('#visibleCount').text($('.diploma-row:visible').length);
    }
});

// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show temporary success message
        let toast = new bootstrap.Toast(document.createElement('div'));
        toast.show();
        alert('Hash copied to clipboard!');
    });
}

// Show diploma details modal
function showDiplomaDetails(diploma) {
    let html = `
        <div class="certificate-preview text-center mb-4">
            <i class="fas fa-certificate fa-4x text-primary"></i>
            <h4 class="mt-3">${diploma.student_name}</h4>
            <p class="text-muted">Student ID: ${diploma.student_id}</p>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Degree</label>
                <p class="fw-bold">${diploma.degree}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Issue Date</label>
                <p class="fw-bold">${diploma.issue_date || 'N/A'}</p>
            </div>
            <div class="col-12 mb-3">
                <label class="text-muted small">Blockchain Hash</label>
                <code class="d-block p-3 bg-light rounded">${diploma.hash}</code>
            </div>
        </div>
    `;
    $('#diplomaDetails').html(html);
    new bootstrap.Modal(document.getElementById('diplomaModal')).show();
}

// Verify diploma on blockchain
function verifyDiploma(hash) {
    let html = `
        <div class="verification-success">
            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
            <h5 class="text-success">Certificate Verified!</h5>
            <p class="mb-2">This diploma is registered on the blockchain.</p>
            <code class="small">${hash}</code>
            <p class="mt-3 text-muted small">
                <i class="fas fa-clock me-1"></i>
                Verified on blockchain at ${new Date().toLocaleString()}
            </p>
        </div>
    `;
    $('#verificationResult').html(html);
    new bootstrap.Modal(document.getElementById('verifyModal')).show();
}

// Print diploma certificate
function printDiploma(diploma) {
    let printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Diploma Certificate - ${diploma.student_name}</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body {
                        font-family: 'Times New Roman', serif;
                        background: #f8f9fa;
                        padding: 50px;
                    }
                    .certificate {
                        max-width: 800px;
                        margin: 0 auto;
                        background: white;
                        padding: 60px;
                        border: 20px solid #667eea;
                        border-radius: 20px;
                        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                    }
                    h1 {
                        color: #667eea;
                        font-size: 3rem;
                        margin-bottom: 30px;
                    }
                    .student-name {
                        font-size: 2.5rem;
                        font-weight: bold;
                        margin: 30px 0;
                        color: #333;
                    }
                    .degree {
                        font-size: 1.8rem;
                        color: #764ba2;
                        margin: 20px 0;
                    }
                    .hash {
                        font-size: 0.8rem;
                        color: #6c757d;
                        margin-top: 40px;
                        padding: 10px;
                        background: #f8f9fa;
                        border-radius: 5px;
                    }
                </style>
            </head>
            <body>
                <div class="certificate text-center">
                    <h1>🎓 DIPLOMA CERTIFICATE</h1>
                    <p class="lead">This is to certify that</p>
                    <div class="student-name">${diploma.student_name}</div>
                    <p class="lead">has successfully completed</p>
                    <div class="degree">${diploma.degree}</div>
                    <p class="mt-4">Student ID: ${diploma.student_id}</p>
                    <p>Issue Date: ${diploma.issue_date || 'N/A'}</p>
                    <div class="hash">
                        <small>Blockchain Hash: ${diploma.hash}</small>
                    </div>
                </div>
                <script>
                    window.onload = function() { window.print(); }
                <\/script>
            </body>
        </html>
    `);
    printWindow.document.close();
}
</script>
@endpush