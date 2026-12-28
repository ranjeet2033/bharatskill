@extends('layouts.admin')

@section('title', 'Study PDF Library - Admin ERP')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h3 fw-bold text-dark mb-1">
                <i class="fa-solid fa-file-pdf text-danger me-2"></i>Study Notes / PDF Library
            </h2>
            <p class="text-muted small mb-0">Add Google Drive PDF links or upload PDF files directly (view-only inside Study Portal, no download), choose Guest View or Paid/Registered access, and approve Faculty submissions.</p>
        </div>
        <button type="button" class="btn btn-primary fw-bold px-4" data-bs-toggle="modal" data-bs-target="#addPdfModal">
            <i class="fa-solid fa-plus me-1"></i> Add Study PDF
        </button>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-primary h-100">
                <div class="small text-muted fw-semibold">TOTAL PDFs</div>
                <div class="h4 fw-bold mb-0">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-success h-100">
                <div class="small text-muted fw-semibold">ACTIVE &amp; LIVE</div>
                <div class="h4 fw-bold mb-0 text-success">{{ $stats['active'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-warning h-100">
                <div class="small text-muted fw-semibold">PENDING APPROVAL</div>
                <div class="h4 fw-bold mb-0 text-warning">{{ $stats['pending'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-secondary h-100">
                <div class="small text-muted fw-semibold">HIDDEN (OFF)</div>
                <div class="h4 fw-bold mb-0 text-secondary">{{ $stats['hidden'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-info h-100">
                <div class="small text-muted fw-semibold">PDF SALES</div>
                <div class="h4 fw-bold mb-0 text-info">{{ $stats['purchases'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-success h-100">
                <div class="small text-muted fw-semibold">REVENUE</div>
                <div class="h5 fw-bold mb-0 text-success">₹{{ number_format($stats['revenue'] ?? 0, 0) }}</div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.study-pdfs.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Search Title / Subject / Chapter</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search PDFs...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Course</label>
                    <select name="course_id" class="form-select form-select-sm">
                        <option value="">All Courses</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>{{ $c->course_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Approval Status</label>
                    <select name="approval_status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="approved" {{ request('approval_status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ request('approval_status') === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                        <option value="rejected" {{ request('approval_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1 fw-bold">Filter</button>
                    <a href="{{ route('admin.study-pdfs.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Title</th>
                        <th>Course</th>
                        <th>Source</th>
                        <th>Subject / Chapter</th>
                        <th>Price (₹)</th>
                        <th>Guest Access</th>
                        <th>Approval</th>
                        <th>Visibility</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pdfs as $pdf)
                        @php $srcType = $pdf->sourceType(); @endphp
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold text-dark">{{ $pdf->title }}</div>
                                <div class="text-muted" style="font-size:0.7rem;">By {{ $pdf->creator?->name ?? 'Admin' }}</div>
                            </td>
                            <td>{{ $pdf->course?->course_name ?? 'All Courses' }}</td>
                            <td>
                                @if($srcType === 'both')
                                    <span class="badge bg-primary-subtle text-primary">Drive + PDF</span>
                                @elseif($srcType === 'drive')
                                    <span class="badge bg-success-subtle text-success"><i class="fa-brands fa-google-drive me-1"></i>Drive Link</span>
                                @elseif($srcType === 'upload')
                                    <span class="badge bg-danger-subtle text-danger"><i class="fa-solid fa-file-pdf me-1"></i>Uploaded</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Missing</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $pdf->subject_name ?: '—' }}</div>
                                <div class="text-muted" style="font-size:0.72rem;">{{ $pdf->chapter_name ?: '' }}</div>
                            </td>
                            <td>
                                @if((float) $pdf->price > 0)
                                    <span class="badge bg-warning text-dark fw-bold">₹{{ number_format((float) $pdf->price, 2) }}</span>
                                @else
                                    <span class="badge bg-success-subtle text-success">FREE</span>
                                @endif
                            </td>
                            <td>
                                @if((float) $pdf->price > 0)
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle" title="Paid PDFs cannot be viewed by guests">PAID ONLY</span>
                                @else
                                    <form method="POST" action="{{ route('admin.study-pdfs.toggle-guest', $pdf) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm py-0 px-2 {{ $pdf->is_guest_allowed ? 'btn-info text-white' : 'btn-outline-secondary' }}">
                                            {{ $pdf->is_guest_allowed ? 'GUEST ON' : 'REG ONLY' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td>
                                @if($pdf->approval_status === 'approved')
                                    <span class="badge bg-success-subtle text-success">Approved</span>
                                @elseif($pdf->approval_status === 'pending')
                                    <span class="badge bg-warning-subtle text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Rejected</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.study-pdfs.toggle', $pdf) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm py-0 px-2 {{ $pdf->is_active ? 'btn-success' : 'btn-outline-secondary' }}">
                                        {{ $pdf->is_active ? 'ON' : 'OFF' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    @if($pdf->approval_status === 'pending')
                                        <form method="POST" action="{{ route('admin.study-pdfs.approve', $pdf) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-success py-0 px-2" title="Approve"><i class="fa-solid fa-check"></i></button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.study-pdfs.reject', $pdf) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger py-0 px-2" title="Reject"><i class="fa-solid fa-xmark"></i></button>
                                        </form>
                                    @endif
                                    @if($pdf->preview_url || $pdf->hasUploadedFile())
                                        <a href="{{ route('admin.study-pdfs.preview', $pdf) }}" target="_blank" class="btn btn-sm btn-outline-info py-0 px-2" title="Preview in Viewer"><i class="fa-solid fa-eye"></i></a>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editPdfModal{{ $pdf->id }}" title="Edit"><i class="fa-solid fa-pen"></i></button>
                                    <form method="POST" action="{{ route('admin.study-pdfs.destroy', $pdf) }}" onsubmit="return confirm('Delete this PDF?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger py-0 px-2" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editPdfModal{{ $pdf->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form method="POST" action="{{ route('admin.study-pdfs.update', $pdf) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Edit Study PDF</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">PDF Title *</label>
                                                <input type="text" name="title" class="form-control form-control-sm" value="{{ $pdf->title }}" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">Course</label>
                                                <select name="course_id" class="form-select form-select-sm">
                                                    <option value="">All Courses</option>
                                                    @foreach($courses as $c)
                                                        <option value="{{ $c->id }}" {{ $pdf->course_id == $c->id ? 'selected' : '' }}>{{ $c->course_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-6">
                                                    <label class="form-label small fw-bold">Subject</label>
                                                    <input type="text" name="subject_name" class="form-control form-control-sm" value="{{ $pdf->subject_name }}">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-bold">Chapter</label>
                                                    <input type="text" name="chapter_name" class="form-control form-control-sm" value="{{ $pdf->chapter_name }}">
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">Separate PDF Price (₹) — Optional</label>
                                                <input type="number" step="0.01" min="0" name="price" class="form-control form-control-sm pdf-price-input" data-guest-target="editGuestAllowed{{ $pdf->id }}" data-guest-note="editGuestNote{{ $pdf->id }}" value="{{ $pdf->price ?? 0 }}" placeholder="0 = Free / Guest Option">
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">Google Drive PDF Link (Option 1)</label>
                                                <input type="text" name="drive_url" class="form-control form-control-sm" value="{{ $pdf->drive_url }}" placeholder="https://drive.google.com/file/d/XXXX/view">
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">Or Upload / Replace PDF File (Option 2)</label>
                                                <input type="file" name="pdf_file" class="form-control form-control-sm" accept="application/pdf">
                                                @if($pdf->file_path)
                                                    <div class="d-flex justify-content-between align-items-center form-text small text-success mt-1">
                                                        <span><i class="fa-solid fa-check me-1"></i>Uploaded PDF attached (private storage)</span>
                                                        <label class="text-danger mb-0" style="cursor:pointer;">
                                                            <input type="checkbox" name="remove_file" value="1" class="form-check-input me-1">Remove file
                                                        </label>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-check form-switch mt-2">
                                                <input class="form-check-input" type="checkbox" name="is_guest_allowed" value="1" id="editGuestAllowed{{ $pdf->id }}" {{ $pdf->is_guest_allowed && (float) $pdf->price <= 0 ? 'checked' : '' }} {{ (float) $pdf->price > 0 ? 'disabled' : '' }}>
                                                <label class="form-check-label small fw-semibold" for="editGuestAllowed{{ $pdf->id }}">Allow Guest View? (Yes = Guest login par bhi dikhega)</label>
                                                <div class="form-text small text-warning {{ (float) $pdf->price > 0 ? '' : 'd-none' }}" id="editGuestNote{{ $pdf->id }}">Paid PDFs (₹ &gt; 0) are restricted to paying students. Set price to 0 to allow Guests.</div>
                                            </div>
                                            <div class="form-check form-switch mt-2">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $pdf->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold">Show PDF to Students (ON)</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-sm btn-primary fw-bold">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">No Study PDFs added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $pdfs->links() }}</div>
    </div>

    <!-- Recent Paid PDF Purchases -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mt-4">
        <div class="card-header bg-white py-3 px-4 border-bottom fw-bold text-dark">
            <i class="fa-solid fa-receipt text-success me-2"></i>Recent Paid PDF Purchases ({{ isset($purchases) ? $purchases->count() : 0 }})
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Student</th>
                        <th>PDF Title</th>
                        <th>Amount</th>
                        <th>Payment ID</th>
                        <th class="pe-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases ?? [] as $pur)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold">{{ $pur->student?->full_name ?? 'Student' }}</div>
                                <div class="text-muted font-monospace" style="font-size:0.7rem;">{{ $pur->student?->registration_no }}</div>
                            </td>
                            <td>{{ $pur->studyPdf?->title ?? 'Deleted PDF' }}</td>
                            <td class="fw-bold text-success">₹{{ number_format((float) $pur->amount_paid, 2) }}</td>
                            <td class="font-monospace text-muted">{{ $pur->payment_id ?? '—' }}</td>
                            <td class="pe-3 text-muted">{{ $pur->paid_at?->format('d M Y, h:i A') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No paid PDF purchases yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add PDF Modal -->
<div class="modal fade" id="addPdfModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="{{ route('admin.study-pdfs.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="fa-solid fa-plus-circle text-primary me-1"></i>Add Study PDF (Drive Link / Upload PDF)</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-bold">PDF Title *</label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="e.g. MS Word Complete Notes" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Course</label>
                        <select name="course_id" class="form-select form-select-sm">
                            <option value="">All Courses</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->course_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Subject</label>
                            <input type="text" name="subject_name" class="form-control form-control-sm" placeholder="e.g. MS Office">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Chapter</label>
                            <input type="text" name="chapter_name" class="form-control form-control-sm" placeholder="e.g. Chapter 1">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Access Price (₹) — Optional</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control form-control-sm pdf-price-input" data-guest-target="addGuestAllowed" data-guest-note="addGuestNote" value="0" placeholder="0 = Free / Guest Option">
                        <div class="form-text small">Leave <strong>0</strong> for Free (Registered or Guest View), or enter amount (e.g. 99) for Paid PDF.</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Google Drive PDF Link (Option 1)</label>
                        <input type="text" name="drive_url" class="form-control form-control-sm" placeholder="https://drive.google.com/file/d/XXXX/view?usp=sharing">
                        <div class="form-text small">Automatically converted to <code>/preview</code> embedded viewer mode.</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Or Upload PDF File Directly (Option 2)</label>
                        <input type="file" name="pdf_file" class="form-control form-control-sm" accept="application/pdf">
                        <div class="form-text small">PDF max 20MB — stored privately &amp; viewed inline inside Study Portal (no download).</div>
                    </div>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_guest_allowed" value="1" id="addGuestAllowed">
                        <label class="form-check-label small fw-semibold" for="addGuestAllowed">Allow Guest View? (Yes = Guest login par bhi dikhega)</label>
                        <div class="form-text small text-warning d-none" id="addGuestNote">Paid PDFs (₹ &gt; 0) are restricted to paying students. Set price to 0 to allow Guests.</div>
                    </div>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                        <label class="form-check-label small fw-semibold">Show PDF to Students (ON)</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold">Add Study PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('input', function (e) {
    if (!e.target.classList.contains('pdf-price-input')) return;
    const price = parseFloat(e.target.value || '0');
    const toggle = document.getElementById(e.target.dataset.guestTarget);
    const note = document.getElementById(e.target.dataset.guestNote);
    if (!toggle) return;
    if (price > 0) {
        toggle.checked = false;
        toggle.disabled = true;
        if (note) note.classList.remove('d-none');
    } else {
        toggle.disabled = false;
        if (note) note.classList.add('d-none');
    }
});
</script>
@endpush
