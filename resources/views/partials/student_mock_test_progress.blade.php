@php
    $p = $progress ?? [];
    $completedPct = (int) ($p['completion_percentage'] ?? 0);
    $remainingPct = (int) ($p['remaining_percentage'] ?? (100 - $completedPct));
    $targetPct = (int) ($p['mandatory_target'] ?? 90);
    $totalTests = (int) ($p['total_tests'] ?? 0);
    $completedTests = (int) ($p['completed_tests'] ?? 0);
    $remainingTests = (int) ($p['remaining_tests'] ?? 0);
    $isMet = (bool) ($p['is_mandatory_met'] ?? false);
    $avgScore = (float) ($p['average_score'] ?? 0);
    $bestScore = (float) ($p['best_score'] ?? 0);
    $passedTests = (int) ($p['passed_tests'] ?? 0);
    $totalAttempts = (int) ($p['total_attempts'] ?? 0);
    $barColor = $isMet ? '#0F9D58' : ($completedPct >= 50 ? '#FF8A00' : '#0B3D91');
    $circumference = 2 * 3.14159 * 40;
    $dashOffset = $circumference * (1 - ($completedPct / 100));
@endphp

<div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-chart-line me-2" style="color: #0B3D91;"></i>Mock Test Completion &amp; Score Progress
        </h6>
        @if($totalTests === 0)
            <span class="badge bg-secondary-subtle text-secondary px-3 py-1">
                <i class="fa-solid fa-circle-info me-1"></i> No Course Mock Tests Assigned Yet
            </span>
        @elseif($isMet)
            <span class="badge bg-success-subtle text-success px-3 py-1 fw-bold">
                <i class="fa-solid fa-circle-check me-1"></i> Mandatory 90% Target Met
            </span>
        @else
            <span class="badge bg-warning-subtle text-dark px-3 py-1 fw-bold">
                <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> Mandatory Target: {{ $targetPct }}% ({{ max(0, $targetPct - $completedPct) }}% more needed)
            </span>
        @endif
    </div>

    <div class="card-body p-4">
        <div class="row align-items-center g-4">
            <!-- SVG Donut Progress Graph (out of 100%) -->
            <div class="col-md-3 text-center">
                <div class="position-relative d-inline-flex align-items-center justify-content-center" style="width: 112px; height: 112px;">
                    <svg width="112" height="112" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#e2e8f0" stroke-width="11"/>
                        <circle cx="50" cy="50" r="40" fill="none"
                                stroke="{{ $barColor }}"
                                stroke-width="11"
                                stroke-linecap="round"
                                stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                                stroke-dashoffset="{{ number_format($dashOffset, 2, '.', '') }}"
                                transform="rotate(-90 50 50)"/>
                    </svg>
                    <div class="position-absolute text-center">
                        <div class="fw-bold fs-4 lh-1" style="color: #0B3D91;">{{ $completedPct }}%</div>
                        <div class="text-muted" style="font-size: 0.65rem; font-weight: 600;">COMPLETED</div>
                    </div>
                </div>
            </div>

            <!-- Bar Graph out of 100% + Completion Breakdown -->
            <div class="col-md-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                    <div class="fw-bold text-dark small">
                        <span style="color: {{ $barColor }};">{{ $completedPct }}% Completed</span>
                        <span class="text-muted mx-1">&bull;</span>
                        <span class="text-secondary">{{ $remainingPct }}% Remaining</span>
                        <span class="text-muted mx-1">&bull;</span>
                        <span style="color: #0B3D91;">Mandatory Target: {{ $targetPct }}%</span>
                    </div>
                    <div class="small fw-semibold text-muted">
                        {{ $completedTests }} of {{ $totalTests }} Tests Completed ({{ $remainingTests }} Remaining)
                    </div>
                </div>

                <!-- 100% Progress Bar with 90% Mandatory Target Marker -->
                <div class="position-relative mb-3" style="padding-top: 4px; padding-bottom: 18px;">
                    <div class="progress rounded-pill bg-light border" style="height: 20px;">
                        <div class="progress-bar fw-bold small" role="progressbar"
                             style="width: {{ $completedPct }}%; background-color: {{ $barColor }};"
                             aria-valuenow="{{ $completedPct }}" aria-valuemin="0" aria-valuemax="100">
                            @if($completedPct >= 12) {{ $completedPct }}% @endif
                        </div>
                    </div>
                    <!-- 90% Target Line -->
                    <div class="position-absolute top-0 bottom-0" style="left: {{ $targetPct }}%; width: 2px; background-color: #0B3D91; z-index: 2;">
                        <span class="badge position-absolute translate-middle-x text-nowrap" style="bottom: -2px; background-color: #0B3D91; font-size: 0.62rem;">
                            Target {{ $targetPct }}%
                        </span>
                    </div>
                </div>

                <!-- Score & Attempt KPIs -->
                <div class="row g-2 text-center">
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-2 bg-light border">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700;">AVG SCORE</div>
                            <div class="fw-bold fs-6" style="color: #0B3D91;">{{ number_format($avgScore, 1) }}%</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-2 bg-light border">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700;">BEST SCORE</div>
                            <div class="fw-bold fs-6" style="color: #0F9D58;">{{ number_format($bestScore, 1) }}%</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-2 bg-light border">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700;">TESTS PASSED</div>
                            <div class="fw-bold fs-6 text-dark">{{ $passedTests }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-2 bg-light border">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700;">TOTAL ATTEMPTS</div>
                            <div class="fw-bold fs-6 text-dark">{{ $totalAttempts }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
