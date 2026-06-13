@extends('layout')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="icon-circle bg-primary bg-gradient text-white me-3">
                        <i class="fas fa-link fa-2x"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 fw-bold">Blockchain Explorer</h2>
                        <p class="text-muted mb-0">
                            <i class="fas fa-cube me-1"></i>
                            Total Blocks: <span class="fw-bold text-primary">{{ count($blocks) }}</span>
                        </p>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="d-flex gap-3">
                    <div class="stats-card bg-light rounded-3 p-3">
                        <small class="text-muted d-block">Latest Block</small>
                        <span class="h5 mb-0 fw-bold">#{{ $blocks->isNotEmpty() ? $blocks->last()->block_index : 0 }}</span>
                    </div>
                    <div class="stats-card bg-light rounded-3 p-3">
                        <small class="text-muted d-block">Genesis Block</small>
                        <span class="h5 mb-0 fw-bold">#{{ $blocks->isNotEmpty() ? $blocks->first()->block_index : 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Bar -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fas fa-search text-primary"></i>
                </span>
                <input type="text" 
                       class="form-control border-start-0 ps-0" 
                       id="searchBlock" 
                       placeholder="Search by index, data, or hash..."
                       autocomplete="off">
                <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="col-md-4">
            <select class="form-select" id="sortBlocks">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
                <option value="index_asc">Index (Ascending)</option>
                <option value="index_desc">Index (Descending)</option>
            </select>
        </div>
    </div>

    <!-- Blockchain Visualization -->
    @if($blocks->isNotEmpty())
    <div class="blockchain-viz mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">
                <i class="fas fa-link text-primary me-2"></i>
                Blockchain Structure
            </h5>
            @php
                $isValid = true;
                for($i = 1; $i < count($blocks); $i++) {
                    if($blocks[$i]->previous_hash !== $blocks[$i-1]->hash) {
                        $isValid = false;
                        break;
                    }
                }
            @endphp
            <span class="badge {{ $isValid ? 'bg-success' : 'bg-danger' }}">
                <i class="fas {{ $isValid ? 'fa-check-circle' : 'fa-exclamation-triangle' }} me-1"></i>
                Chain {{ $isValid ? 'Valid' : 'Invalid' }}
            </span>
        </div>
        <div class="chain-container" id="chainVisualization">
            @foreach($blocks as $index => $b)
            <div class="chain-block {{ $b->block_index == 0 ? 'genesis' : '' }}">
                <div class="block-index">Block #{{ $b->block_index }}</div>
                <div class="fw-bold small">
                    @php
                        $data = json_decode($b->data, true);
                        echo $data['student_name'] ?? 'N/A';
                    @endphp
                </div>
                <div class="block-hash small">{{ substr($b->hash, 0, 15) }}...</div>
                @if($index > 0)
                <div class="text-end mt-2">
                    <small>prev: {{ substr($b->previous_hash, 0, 10) }}...</small>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Blocks Table -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-transparent border-0 pt-4 pb-0">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#blocks-table">
                        <i class="fas fa-table me-2"></i>Table View
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#blocks-cards">
                        <i class="fas fa-id-card me-2"></i>Card View
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#blocks-json">
                        <i class="fas fa-code me-2"></i>JSON View
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="tab-content">
                <!-- Table View -->
                <div class="tab-pane fade show active" id="blocks-table">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="blocksTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 rounded-start">Index</th>
                                    <th class="border-0">Data</th>
                                    <th class="border-0">Previous Hash</th>
                                    <th class="border-0 rounded-end">Hash</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blocks as $b)
                                <tr class="block-row" 
                                    data-index="{{ $b->block_index }}"
                                    data-data="{{ $b->data }}"
                                    data-previous="{{ $b->previous_hash }}"
                                    data-hash="{{ $b->hash }}">
                                    <td>
                                        <span class="badge bg-primary bg-gradient rounded-pill px-3 py-2">
                                            #{{ $b->block_index }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $data = json_decode($b->data, true);
                                        @endphp
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-diploma text-primary me-2"></i>
                                            <div>
                                                <div class="fw-bold">{{ $data['student_name'] ?? 'N/A' }}</div>
                                                <small class="text-muted">
                                                    {{ $data['degree'] ?? 'Unknown' }} • 
                                                    {{ $data['student_id'] ?? 'No ID' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="hash-container" title="{{ $b->previous_hash }}">
                                            <code class="hash-text">{{ substr($b->previous_hash, 0, 20) }}...</code>
                                            <button class="btn btn-sm btn-link copy-hash" 
                                                    onclick="copyToClipboard('{{ $b->previous_hash }}')">
                                                <i class="far fa-copy"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="hash-container" title="{{ $b->hash }}">
                                            <code class="hash-text">{{ substr($b->hash, 0, 20) }}...</code>
                                            <button class="btn btn-sm btn-link copy-hash" 
                                                    onclick="copyToClipboard('{{ $b->hash }}')">
                                                <i class="far fa-copy"></i>
                                            </button>
                                            @if($b->block_index > 0 && isset($blocks[$b->block_index - 1]) && $b->previous_hash === $blocks[$b->block_index - 1]->hash)
                                                <span class="badge bg-success ms-2">Valid</span>
                                            @elseif($b->block_index == 0)
                                                <span class="badge bg-info ms-2">Genesis</span>
                                            @else
                                                <span class="badge bg-danger ms-2">Invalid</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="fas fa-cubes fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No blocks found</h5>
                                        <p class="text-muted mb-3">The blockchain is empty. Add your first diploma!</p>
                                        <a href="/add" class="btn btn-primary">
                                            <i class="fas fa-plus-circle me-2"></i>Add First Block
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Card View -->
                <div class="tab-pane fade" id="blocks-cards">
                    <div class="row p-4" id="cardsContainer">
                        @forelse($blocks as $b)
                        @php
                            $data = json_decode($b->data, true);
                        @endphp
                        <div class="col-xl-4 col-lg-6 mb-4 block-card" 
                             data-index="{{ $b->block_index }}"
                             data-data="{{ $b->data }}"
                             data-previous="{{ $b->previous_hash }}"
                             data-hash="{{ $b->hash }}">
                            <div class="card h-100 border-0 shadow-sm hover-lift">
                                <div class="card-header bg-transparent border-0 pt-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-primary bg-gradient rounded-pill px-3 py-2">
                                            Block #{{ $b->block_index }}
                                        </span>
                                        @if($b->block_index == 0)
                                            <span class="badge bg-warning text-dark">Genesis Block</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Student Information</small>
                                        <h6 class="mb-1">{{ $data['student_name'] ?? 'N/A' }}</h6>
                                        <small class="text-muted">ID: {{ $data['student_id'] ?? 'N/A' }}</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Degree</small>
                                        <span class="badge bg-info">{{ $data['degree'] ?? 'Unknown' }}</span>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Issue Date</small>
                                        <span>{{ $data['issue_date'] ?? 'N/A' }}</span>
                                    </div>

                                    <div class="hash-box p-2 bg-light rounded">
                                        <small class="text-muted d-block">Hash:</small>
                                        <code class="small">{{ substr($b->hash, 0, 30) }}...</code>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0 pb-3">
                                    <button class="btn btn-sm btn-outline-primary w-100" 
                                            onclick='showBlockDetails({{ json_encode([
                                                "index" => $b->block_index,
                                                "data" => $data,
                                                "previous" => $b->previous_hash,
                                                "hash" => $b->hash
                                            ]) }})'>
                                        <i class="fas fa-search me-2"></i>View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-cubes fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No blocks found</h5>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- JSON View -->
                <div class="tab-pane fade" id="blocks-json">
                    <div class="p-4">
                        <pre class="bg-dark text-light p-4 rounded-3" style="max-height: 500px; overflow-y: auto;"><code>@json($blocks, JSON_PRETTY_PRINT)</code></pre>
                        <button class="btn btn-outline-secondary mt-3" onclick="copyJson()">
                            <i class="far fa-copy me-2"></i>Copy JSON
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Footer with Pagination -->
        @if($blocks->isNotEmpty())
        <div class="card-footer bg-transparent border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small class="text-muted">
                    <i class="fas fa-database me-1"></i>
                    Showing <span id="visibleCount">{{ count($blocks) }}</span> of {{ count($blocks) }} blocks
                </small>
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-primary" id="exportCSV">
                        <i class="fas fa-file-csv me-2"></i>Export CSV
                    </button>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Block Details Modal -->
<div class="modal fade" id="blockModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-cube me-2"></i>Block Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="blockDetails">
                <!-- Content will be populated by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

    .blockchain-viz {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .chain-container {
        display: flex;
        overflow-x: auto;
        padding: 15px 5px;
        gap: 15px;
    }

    .chain-block {
        min-width: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 15px;
        color: white;
        position: relative;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .chain-block::after {
        content: '→';
        position: absolute;
        right: -20px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        font-size: 20px;
        font-weight: bold;
    }

    .chain-block:last-child::after {
        display: none;
    }

    .chain-block.genesis {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .hash-container {
        display: flex;
        align-items: center;
        gap: 5px;
        max-width: 200px;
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

    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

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
        
        .chain-block {
            min-width: 150px;
        }
    }

    .chain-container::-webkit-scrollbar {
        height: 8px;
    }

    .chain-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .chain-container::-webkit-scrollbar-thumb {
        background: #667eea;
        border-radius: 10px;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Search functionality
    $('#searchBlock').on('keyup', function() {
        let searchText = $(this).val().toLowerCase();
        
        $('.block-row, .block-card').each(function() {
            let index = $(this).data('index').toString();
            let data = $(this).data('data') ? JSON.stringify($(this).data('data')).toLowerCase() : '';
            let hash = $(this).data('hash') ? $(this).data('hash').toLowerCase() : '';
            let previous = $(this).data('previous') ? $(this).data('previous').toLowerCase() : '';
            
            if (index.includes(searchText) || 
                data.includes(searchText) || 
                hash.includes(searchText) || 
                previous.includes(searchText)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        
        $('#visibleCount').text($('.block-row:visible').length);
    });

    // Clear search
    $('#clearSearch').on('click', function() {
        $('#searchBlock').val('').trigger('keyup');
    });

    // Sort functionality
    $('#sortBlocks').on('change', function() {
        let sortBy = $(this).val();
        let rows = $('.block-row').get();
        
        rows.sort(function(a, b) {
            let aIndex = parseInt($(a).data('index'));
            let bIndex = parseInt($(b).data('index'));
            
            switch(sortBy) {
                case 'newest':
                    return bIndex - aIndex;
                case 'oldest':
                    return aIndex - bIndex;
                case 'index_asc':
                    return aIndex - bIndex;
                case 'index_desc':
                    return bIndex - aIndex;
                default:
                    return bIndex - aIndex;
            }
        });
        
        $.each(rows, function(index, row) {
            $('#blocksTable tbody').append(row);
        });
    });

    // Export CSV
    $('#exportCSV').on('click', function() {
        let csv = [];
        let rows = document.querySelectorAll('#blocksTable tr');
        
        rows.forEach(row => {
            let cols = row.querySelectorAll('td, th');
            let rowData = [];
            cols.forEach(col => rowData.push('"' + col.innerText.replace(/"/g, '""') + '"'));
            csv.push(rowData.join(','));
        });
        
        let csvContent = csv.join('\n');
        let blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        let link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'blockchain_export.csv';
        link.click();
    });
});

// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard!');
    });
}

// Show block details modal
function showBlockDetails(block) {
    let html = `
        <div class="mb-3">
            <h6 class="fw-bold">Block #${block.index}</h6>
            <hr>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Student Name</label>
                <p class="fw-bold">${block.data.student_name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Student ID</label>
                <p class="fw-bold">${block.data.student_id || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Degree</label>
                <p class="fw-bold">${block.data.degree || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Issue Date</label>
                <p class="fw-bold">${block.data.issue_date || 'N/A'}</p>
            </div>
            <div class="col-12 mb-3">
                <label class="text-muted small">Previous Hash</label>
                <code class="d-block p-2 bg-light rounded">${block.previous}</code>
            </div>
            <div class="col-12 mb-3">
                <label class="text-muted small">Current Hash</label>
                <code class="d-block p-2 bg-light rounded">${block.hash}</code>
            </div>
        </div>
    `;
    $('#blockDetails').html(html);
    new bootstrap.Modal(document.getElementById('blockModal')).show();
}

// Copy JSON
function copyJson() {
    let json = @json($blocks, JSON_PRETTY_PRINT);
    navigator.clipboard.writeText(json).then(function() {
        alert('JSON copied to clipboard!');
    });
}
</script>
@endpush