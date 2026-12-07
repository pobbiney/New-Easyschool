@php
    $pageName = "teacher-portal";
    $subpageName = "teacher-attendance";
    $attendancePillClass = fn (?string $status) => 'ac-pill-' . ($status ?: 'slate');
    $selectedDate = \Carbon\Carbon::parse($date);
    $prevDate = $selectedDate->copy()->subDay()->toDateString();
    $nextDate = $selectedDate->copy()->addDay()->toDateString();
    $saveLabel = $alreadyMarked ? 'Update Attendance' : 'Save Attendance';
@endphp
@extends('layouts.app')

@section('css')
@include('partials._academic-ui-styles')
<style>
    .attendance-select-present { border-color: rgba(34,197,94,.35) !important; }
    .attendance-select-absent  { border-color: rgba(239,68,68,.35) !important; }
    .attendance-select-late    { border-color: rgba(245,158,11,.35) !important; }
    .attendance-select-excused { border-color: rgba(99,102,241,.35) !important; }
    .attendance-select-holiday { border-color: rgba(14,165,233,.45) !important; background: rgba(14,165,233,.04); }

    .attendance-edit-banner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid rgba(14, 165, 233, 0.25);
        background: rgba(14, 165, 233, 0.08);
        color: #0369a1;
        margin-bottom: 16px;
    }

    .attendance-edit-banner.is-holiday {
        border-color: rgba(14, 165, 233, 0.35);
        background: rgba(14, 165, 233, 0.12);
    }

    .attendance-bulk-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
</style>
@endsection

@section('content')
<div class="dashboard-main-body">
    <div class="page-header breadcrumb d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h1 class="fw-semibold mb-4 h6 text-primary-light">ATTENDANCE</h1>
            <div>
                <a href="{{ route('teacher-attendance') }}" class="text-secondary-light hover-text-primary hover-underline">Attendance</a>
                <span class="text-secondary-light"> / {{ $schoolClass->name }}</span>
            </div>
        </div>
    </div>

    <div class="ac-hero d-flex align-items-start gap-16 mb-24">
        <span class="ac-avatar" style="width:52px;height:52px;font-size:22px;background:rgba(245,158,11,.12);color:#b45309;"><i class="ri-calendar-check-line"></i></span>
        <div>
            <h5 class="fw-semibold mb-6">{{ $schoolClass->name }} — Daily Mark Sheet</h5>
            <span class="ac-pill ac-pill-amber"><i class="ri-calendar-line"></i> {{ $selectedDate->format('l, d M Y') }}</span>
            @if($alreadyMarked)
                <span class="ac-pill ac-pill-sky ms-6"><i class="ri-edit-line"></i> Previously marked — editable</span>
            @elseif(!$isToday)
                <span class="ac-pill ac-pill-slate ms-6"><i class="ri-history-line"></i> Past / future date</span>
            @endif
        </div>
    </div>

    <form method="GET" class="card ac-list-wrapper mb-24">
        <div class="ac-filter-bar d-flex flex-wrap gap-3 align-items-end justify-content-between">
            <div class="d-flex flex-wrap gap-3 align-items-end">
                <div>
                    <label class="form-label text-sm fw-semibold">Select Date</label>
                    <input type="date" name="date" value="{{ $date }}" class="form-control" id="attendanceDateInput">
                </div>
                <button type="submit" class="btn btn-outline-primary-600">Load Date</button>
            </div>
            <div class="d-flex flex-wrap gap-8">
                <a href="{{ route('teacher-class-attendance', ['class' => $schoolClass, 'date' => $prevDate]) }}" class="btn btn-outline-neutral-500 btn-sm">
                    <i class="ri-arrow-left-s-line"></i> Previous day
                </a>
                <a href="{{ route('teacher-class-attendance', ['class' => $schoolClass, 'date' => now()->toDateString()]) }}" class="btn btn-outline-neutral-500 btn-sm">
                    Today
                </a>
                <a href="{{ route('teacher-class-attendance', ['class' => $schoolClass, 'date' => $nextDate]) }}" class="btn btn-outline-neutral-500 btn-sm">
                    Next day <i class="ri-arrow-right-s-line"></i>
                </a>
            </div>
        </div>
    </form>

    @if($alreadyMarked)
        <div class="attendance-edit-banner">
            <div>
                <strong>Editing saved attendance</strong> for {{ $selectedDate->format('d M Y') }}.
                Change any status or notes below, then click <strong>Update Attendance</strong>.
            </div>
            <span class="ac-pill ac-pill-sky">{{ $records->count() }} student{{ $records->count() === 1 ? '' : 's' }} marked</span>
        </div>
    @endif

    <form action="{{ route('teacher-class-attendance-process', $schoolClass) }}" method="POST" id="attendanceForm">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">
        <div class="card ac-list-wrapper">
            <div class="card-header border-bottom bg-base py-16 px-24 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="text-lg fw-semibold mb-4">{{ $alreadyMarked ? 'Edit Attendance' : 'Mark Attendance' }}</h6>
                    <div class="ac-summary-pills">
                        <span class="ac-summary-pill ac-pill-present">P Present</span>
                        <span class="ac-summary-pill ac-pill-absent">A Absent</span>
                        <span class="ac-summary-pill ac-pill-late">L Late</span>
                        <span class="ac-summary-pill ac-pill-excused">E Excused</span>
                        <span class="ac-summary-pill ac-pill-holiday">H Holiday</span>
                    </div>
                    <p class="text-xs text-secondary-light mb-0 mt-8">Holiday days are saved but do not count in attendance totals.</p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-8">
                    <div class="attendance-bulk-actions">
                        <button type="button" class="btn btn-sm btn-outline-success-600" id="markAllPresent">All Present</button>
                        <button type="button" class="btn btn-sm btn-outline-primary-600" id="markAllHoliday">All Holiday</button>
                    </div>
                    <button type="submit" class="btn btn-primary-600">
                        <i class="ri-save-line"></i> {{ $saveLabel }}
                    </button>
                </div>
            </div>
            <div class="card-body p-0 dataTable-wrapper">
                <div class="ac-list-scroll">
                    <table class="table bordered-table mb-0">
                        <thead>
                            <tr><th>#</th><th>Student</th><th>Status</th><th>Notes</th><th>Month Summary</th></tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            @php
                                $record = $records->get($student->id);
                                $summary = $monthSummary->get($student->id, collect());
                                $countableSummary = $summary->filter(fn ($row) => \App\Models\ClassAttendance::isCountableStatus($row->status));
                                $currentStatus = $record?->status ?? 'present';
                                $initials = strtoupper(substr($student->firstname ?? '', 0, 1) . substr($student->surname ?? '', 0, 1));
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <input type="hidden" name="attendance[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                                    <div class="ac-name-cell">
                                        <span class="ac-avatar">@if($student->picture)<img src="{{ asset($student->picture) }}" alt="">@else{{ $initials }}@endif</span>
                                        <span class="fw-semibold">{{ $student->full_name }}</span>
                                    </div>
                                </td>
                                <td style="min-width:150px;">
                                    <select name="attendance[{{ $loop->index }}][status]" class="form-select attendance-status-select attendance-select-{{ $currentStatus }}">
                                        @foreach(\App\Models\ClassAttendance::STATUSES as $status)
                                            <option value="{{ $status }}" @selected($currentStatus === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td style="min-width:160px;"><input type="text" name="attendance[{{ $loop->index }}][notes]" class="form-control" value="{{ $record?->notes }}" placeholder="Optional note"></td>
                                <td>
                                    <div class="ac-summary-pills">
                                        <span class="ac-summary-pill ac-pill-present" title="Present">P {{ $countableSummary->where('status', 'present')->count() }}</span>
                                        <span class="ac-summary-pill ac-pill-absent" title="Absent">A {{ $countableSummary->where('status', 'absent')->count() }}</span>
                                        <span class="ac-summary-pill ac-pill-late" title="Late">L {{ $countableSummary->where('status', 'late')->count() }}</span>
                                        <span class="ac-summary-pill ac-pill-excused" title="Excused">E {{ $countableSummary->where('status', 'excused')->count() }}</span>
                                        <span class="ac-summary-pill ac-pill-holiday" title="Holiday (not counted)">H {{ $summary->where('status', 'holiday')->count() }}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
(function () {
    function paintSelect(select) {
        select.className = 'form-select attendance-status-select attendance-select-' + select.value;
    }

    document.querySelectorAll('.attendance-status-select').forEach(function (select) {
        paintSelect(select);
        select.addEventListener('change', function () {
            paintSelect(this);
        });
    });

    function setAllStatuses(status) {
        document.querySelectorAll('.attendance-status-select').forEach(function (select) {
            select.value = status;
            paintSelect(select);
        });
    }

    var markAllPresent = document.getElementById('markAllPresent');
    var markAllHoliday = document.getElementById('markAllHoliday');

    if (markAllPresent) {
        markAllPresent.addEventListener('click', function () {
            setAllStatuses('present');
        });
    }

    if (markAllHoliday) {
        markAllHoliday.addEventListener('click', function () {
            setAllStatuses('holiday');
        });
    }
})();
</script>
@endsection
