@extends('layouts.admin')

@section('title', 'Student ID Card Design & Approval - BHARAT SKILLNOVA')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge">
            <span class="bsn-online-dot"></span> MANAGEMENT APPROVAL WORKFLOW
        </div>
        <h1 class="h3 fw-bold mb-1">Student ID Card Design &amp; Colour Studio</h1>
        <p class="text-muted small mb-0">Customize Student ID Card colours &amp; layout in Draft mode. Final design goes live only after Management approval.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-sliders me-1"></i> System Settings
        </a>
        @if($student && $student->id)
            <a href="{{ route('admin.students.id-card', $student->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-id-card me-1"></i> Open Live Student ID Card
            </a>
        @endif
    </div>
</div>

<!-- Approval Status Alert Banner -->
@if($approvalStatus === 'pending_approval')
    <div class="alert alert-warning border-0 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="fw-bold"><i class="fa-solid fa-clock me-2"></i>Draft Changes Pending Management Approval</div>
            <div class="small">
                Draft updated by <strong>{{ $draftUpdatedBy ?? 'Admin' }}</strong> ({{ $draftUpdatedAt ?? 'Recently' }}).
                <strong>Live Student ID Cards are still using the previously approved design</strong> until Management clicks <em>Approve &amp; Publish Live</em>.
            </div>
        </div>
        @if(auth()->user()?->isSuperAdmin())
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('admin.id-card-design.revert') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-dark">Revert Draft</button>
                </form>
                <form method="POST" action="{{ route('admin.id-card-design.approve') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success fw-bold" style="background:#0F9D58;border-color:#0F9D58;">
                        <i class="fa-solid fa-check-double me-1"></i> Approve &amp; Publish Live
                    </button>
                </form>
            </div>
        @else
            <span class="badge bg-dark text-white px-3 py-2">Awaiting Super Admin Approval</span>
        @endif
    </div>
@else
    <div class="alert alert-success border-0 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <i class="fa-solid fa-circle-check me-2"></i>
            <strong>Live Design Approved:</strong> Approved by <strong>{{ $approvedBy }}</strong>
            @if($approvedAt) on {{ $approvedAt }} @endif.
        </div>
        <span class="badge bg-success">Published Live</span>
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Draft Editor Controls -->
    <div class="col-lg-4">
        <div class="bsn-card p-4">
            <h2 class="h6 fw-bold mb-3">
                <i class="fa-solid fa-palette text-primary me-2"></i>Draft Design Controls
            </h2>

            <form method="POST" action="{{ route('admin.id-card-design.draft') }}" id="idCardDraftForm">
                @csrf
                <div class="mb-3">
                    <label for="themeSelect" class="form-label small fw-bold">Theme Preset</label>
                    <select name="theme" id="themeSelect" class="form-select form-select-sm">
                        @foreach($presets as $key => $preset)
                            <option value="{{ $key }}"
                                data-primary="{{ $preset['primary'] }}"
                                data-accent="{{ $preset['accent'] }}"
                                data-secondary="{{ $preset['secondary'] }}"
                                data-layout="{{ $preset['layout'] }}"
                                data-header="{{ $preset['header_label'] }}"
                                {{ ($draftConfig['theme'] ?? '') === $key ? 'selected' : '' }}>
                                {{ $preset['label'] }}
                            </option>
                        @endforeach
                        <option value="custom" {{ ($draftConfig['theme'] ?? '') === 'custom' ? 'selected' : '' }}>Custom Brand Colours</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="layoutSelect" class="form-label small fw-bold">Card Layout Style</label>
                    <select name="layout" id="layoutSelect" class="form-select form-select-sm">
                        <option value="modern_tricolour" {{ ($draftConfig['layout'] ?? '') === 'modern_tricolour' ? 'selected' : '' }}>Modern Bharat SkillNova Tricolour</option>
                        <option value="corporate_badge" {{ ($draftConfig['layout'] ?? '') === 'corporate_badge' ? 'selected' : '' }}>Corporate Full-Header Badge</option>
                        <option value="classic_wedge" {{ ($draftConfig['layout'] ?? '') === 'classic_wedge' ? 'selected' : '' }}>Classic Hexagon &amp; Wedge</option>
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label for="primaryColorInput" class="form-label small fw-bold">Primary</label>
                        <input type="color" name="primary" id="primaryColorInput" class="form-control form-control-color w-100" value="{{ $draftConfig['primary'] }}">
                    </div>
                    <div class="col-4">
                        <label for="accentColorInput" class="form-label small fw-bold">Accent</label>
                        <input type="color" name="accent" id="accentColorInput" class="form-control form-control-color w-100" value="{{ $draftConfig['accent'] }}">
                    </div>
                    <div class="col-4">
                        <label for="secondaryColorInput" class="form-label small fw-bold">Secondary</label>
                        <input type="color" name="secondary" id="secondaryColorInput" class="form-control form-control-color w-100" value="{{ $draftConfig['secondary'] }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="headerLabelInput" class="form-label small fw-bold">Authorization Line</label>
                    <input type="text" name="header_label" id="headerLabelInput" class="form-control form-control-sm" value="{{ $draftConfig['header_label'] }}" maxlength="80" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-sm fw-bold">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save as Draft (Do Not Publish)
                    </button>
                </div>
            </form>

            @if(auth()->user()?->isSuperAdmin())
                <hr class="my-3">
                <form method="POST" action="{{ route('admin.id-card-design.approve') }}" class="d-grid">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm fw-bold" style="background:#0F9D58;border-color:#0F9D58;">
                        <i class="fa-solid fa-stamp me-1"></i> Management: Approve &amp; Publish Live
                    </button>
                </form>
                <div class="text-muted mt-2" style="font-size: 11px;">
                    Only Management (Super Admin) can publish the final Student ID Card design to live academies and students.
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Draft vs Live Preview -->
    <div class="col-lg-8">
        <div class="bsn-card p-3 p-md-4">
            <ul class="nav nav-pills mb-3 gap-2" id="idPreviewTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-sm fw-bold" id="draft-tab" data-bs-toggle="pill" data-bs-target="#draft-pane" type="button" role="tab">
                        <i class="fa-solid fa-flask me-1"></i> Draft Preview (Pending Approval)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link btn-sm fw-bold" id="live-tab" data-bs-toggle="pill" data-bs-target="#live-pane" type="button" role="tab">
                        <i class="fa-solid fa-circle-check me-1"></i> Currently Live Published
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="draft-pane" role="tabpanel">
                    <div class="p-3 rounded-3 bg-light border overflow-auto">
                        @include('partials.documents.student_id_card_template', [
                            'student'      => $student,
                            'centre'       => $centre,
                            'admission'    => $admission,
                            'previewMode'  => 'draft',
                            'designConfig' => $draftConfig,
                        ])
                    </div>
                </div>
                <div class="tab-pane fade" id="live-pane" role="tabpanel">
                    <div class="p-3 rounded-3 bg-light border overflow-auto">
                        @include('partials.documents.student_id_card_template', [
                            'student'      => $student,
                            'centre'       => $centre,
                            'admission'    => $admission,
                            'previewMode'  => 'published',
                            'designConfig' => $publishedConfig,
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const themeSelect = document.getElementById('themeSelect');
    const layoutSelect = document.getElementById('layoutSelect');
    const primaryInput = document.getElementById('primaryColorInput');
    const accentInput = document.getElementById('accentColorInput');
    const secondaryInput = document.getElementById('secondaryColorInput');
    const headerInput = document.getElementById('headerLabelInput');

    if (themeSelect) {
        themeSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.primary) {
                primaryInput.value = opt.dataset.primary;
                accentInput.value = opt.dataset.accent;
                secondaryInput.value = opt.dataset.secondary;
                layoutSelect.value = opt.dataset.layout;
                if (opt.dataset.header) headerInput.value = opt.dataset.header;
            }
        });
    }
});
</script>
@endpush
