@once
<style>
    .terminal-report {
        --tr-navy: #000080;
        --tr-ink: #000;
        border: 2px solid #000;
        font-family: "Times New Roman", Times, serif;
        color: var(--tr-ink);
        font-size: 13px;
        line-height: 1.35;
        background: #fff;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
        width: 210mm;
        max-width: 100%;
        min-height: 297mm;
    }

    .terminal-report__header {
        display: grid;
        grid-template-columns: 95px 1fr 95px;
        gap: 12px;
        align-items: start;
        padding: 18px 16px 10px;
        flex: 0 0 auto;
    }

    .terminal-report__photo,
    .terminal-report__logo {
        width: 95px;
        height: 95px;
        border: 1px solid #000;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #fff;
        flex-shrink: 0;
    }

    .terminal-report__photo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
    }

    .terminal-report__logo img {
        display: block;
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        padding: 4px;
    }

    .terminal-report__school {
        text-align: center;
    }

    .terminal-report__school-name {
        margin: 0 0 6px;
        font-size: 17px;
        font-weight: 700;
        letter-spacing: 0.4px;
        color: var(--tr-navy);
        text-transform: uppercase;
        line-height: 1.2;
    }

    .terminal-report__school-meta {
        margin: 0;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .terminal-report__banner {
        background: var(--tr-navy);
        color: #fff;
        text-align: center;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        padding: 7px 12px;
    }

    .terminal-report__info {
        padding: 10px 16px 8px;
    }

    .terminal-report__info-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 24px;
        margin-bottom: 8px;
    }

    .terminal-report__field {
        display: flex;
        align-items: baseline;
        gap: 6px;
        min-width: 0;
    }

    .terminal-report__label {
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
        font-size: 12px;
    }

    .terminal-report__value {
        flex: 1;
        border-bottom: 1px solid #000;
        min-height: 18px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0 4px 1px;
    }

    .terminal-report__banner,
    .terminal-report__info {
        flex: 0 0 auto;
    }

    .terminal-report__table-wrap {
        padding: 0 16px 10px;
        flex: 1 1 auto;
        display: flex;
        min-height: 0;
    }

    .terminal-report__table {
        width: 100%;
        height: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .terminal-report__table th,
    .terminal-report__table td {
        border: 1px solid #000;
        text-align: center;
        vertical-align: middle;
        padding: 5px 4px;
    }

    .terminal-report__table th {
        background: var(--tr-navy);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .terminal-report__table td {
        font-weight: 700;
        font-size: 12px;
        height: 26px;
    }

    .terminal-report__table td.subject-name {
        text-align: left;
        padding-left: 8px;
        text-transform: uppercase;
        font-size: 11px;
    }

    .terminal-report__development-table th:first-child {
        width: 44%;
        text-align: left;
        padding-left: 8px;
    }

    .terminal-report__development-table th:not(:first-child) {
        width: 14%;
    }

    .terminal-report__development-table td.rating-cell {
        padding: 4px;
        text-align: center;
    }

    .terminal-report__development-table td.course-name {
        padding-left: 8px;
        text-align: left;
        text-transform: uppercase;
        font-size: 11px;
    }

    .terminal-report__development-category td {
        height: 25px;
        padding: 5px 8px;
        color: var(--tr-navy);
        background: #eeeeee;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
        text-transform: uppercase;
    }

    .terminal-report__rating {
        width: 16px;
        height: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid #000;
        border-radius: 1px;
        background: #fff;
    }

    .terminal-report__rating::after {
        content: '\2713';
        color: var(--tr-navy);
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 900;
        line-height: 1;
        opacity: 0;
    }

    .terminal-report__rating.is-selected::after { opacity: 1; }

    .terminal-report__footer {
        padding: 6px 16px 16px;
        flex: 0 0 auto;
        margin-top: auto;
    }

    .terminal-report__footer-row {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .terminal-report__footer-row--split {
        justify-content: space-between;
    }

    .terminal-report__footer-row .terminal-report__value {
        min-width: 120px;
    }

    .terminal-report__footer-row .terminal-report__value--wide {
        flex: 1;
        min-width: 200px;
    }

    .terminal-report__grading {
        margin-top: 56px;
    }

    .terminal-report__grading-title {
        margin: 0 0 6px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 2px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .terminal-report__grading-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .terminal-report__grading-table th,
    .terminal-report__grading-table td {
        border: 1px solid #000;
        text-align: left;
        vertical-align: middle;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 700;
        height: 24px;
    }

    .terminal-report__grading-table th {
        background: #fff;
        color: #000;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .terminal-report__grading-table th:nth-child(1),
    .terminal-report__grading-table td:nth-child(1) {
        width: 22%;
    }

    .terminal-report__grading-table th:nth-child(2),
    .terminal-report__grading-table td:nth-child(2) {
        width: 28%;
    }

    .terminal-report__signatures {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 32px;
        margin-top: 28px;
        padding: 0 8px 4px;
    }

    .terminal-report__sign-block {
        width: 38%;
        text-align: center;
    }

    .terminal-report__sign-line {
        display: block;
        width: 100%;
        min-height: 78px;
        border-bottom: 1.5px solid #000;
        margin-bottom: 6px;
    }

    .terminal-report__sign-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 6mm;
        }

        .terminal-report {
            border-width: 2px;
            width: 100%;
            height: 285mm;
            min-height: 285mm;
            zoom: var(--terminal-report-print-scale, 1);
            break-inside: avoid;
            page-break-inside: avoid;
            break-after: page;
            page-break-after: always;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .terminal-report:last-child {
            break-after: auto;
            page-break-after: auto;
        }

        .print-sheet .report-card-page + .report-card-page {
            margin-top: 0;
        }

        .terminal-report__header {
            grid-template-columns: 95px 1fr 95px;
            gap: 12px;
            padding: 16px 16px 10px;
        }

        .terminal-report__photo,
        .terminal-report__logo {
            width: 95px;
            height: 95px;
        }

        .terminal-report__table-wrap {
            padding: 0 16px 8px;
        }

        .terminal-report__table td {
            height: auto;
        }

        .terminal-report__footer {
            padding: 8px 16px 14px;
        }

        .terminal-report__grading {
            margin-top: 28px;
        }

        .terminal-report__signatures {
            margin-top: 24px;
        }

        .terminal-report__sign-line {
            min-height: 72px;
        }

        .terminal-report__banner,
        .terminal-report__table th,
        .terminal-report__development-category td,
        .terminal-report__rating {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .terminal-report--preschool {
            height: 285mm;
            min-height: 285mm;
            max-height: 285mm;
            overflow: hidden;
        }

        .terminal-report--preschool .terminal-report__header {
            grid-template-columns: 70px 1fr 70px;
            gap: 8px;
            padding: 8px 12px 4px;
        }

        .terminal-report--preschool .terminal-report__photo,
        .terminal-report--preschool .terminal-report__logo {
            width: 70px;
            height: 70px;
        }

        .terminal-report--preschool .terminal-report__school-name {
            margin-bottom: 3px;
            font-size: 15px;
        }

        .terminal-report--preschool .terminal-report__school-meta {
            font-size: 10px;
            line-height: 1.2;
        }

        .terminal-report--preschool .terminal-report__banner {
            font-size: 12px;
            padding: 4px 10px;
        }

        .terminal-report--preschool .terminal-report__info {
            padding: 6px 12px 4px;
        }

        .terminal-report--preschool .terminal-report__info-row {
            gap: 4px 16px;
            margin-bottom: 4px;
        }

        .terminal-report--preschool .terminal-report__label,
        .terminal-report--preschool .terminal-report__value {
            font-size: 10px;
        }

        .terminal-report--preschool .terminal-report__value {
            min-height: 14px;
        }

        .terminal-report--preschool .terminal-report__table-wrap {
            padding: 0 12px 4px;
            flex: 1 1 auto;
        }

        .terminal-report--preschool .terminal-report__table {
            height: 100%;
        }

        .terminal-report--preschool .terminal-report__table th,
        .terminal-report--preschool .terminal-report__table td {
            padding: 1px 3px;
            font-size: 9px;
            line-height: 1.15;
            height: auto;
        }

        .terminal-report--preschool .terminal-report__development-table td.course-name,
        .terminal-report--preschool .terminal-report__development-category td {
            font-size: 9px;
            height: auto;
            padding: 2px 6px;
        }

        .terminal-report--preschool .terminal-report__rating {
            width: 11px;
            height: 11px;
        }

        .terminal-report--preschool .terminal-report__rating::after {
            font-size: 10px;
        }

        .terminal-report--preschool .terminal-report__footer {
            padding: 4px 12px 8px;
        }

        .terminal-report--preschool .terminal-report__footer-row {
            margin-bottom: 4px;
            gap: 6px;
        }

        .terminal-report--preschool .terminal-report__grading {
            margin-top: 8px;
        }

        .terminal-report--preschool .terminal-report__grading-title {
            margin-bottom: 3px;
            font-size: 11px;
        }

        .terminal-report--preschool .terminal-report__grading-table th,
        .terminal-report--preschool .terminal-report__grading-table td {
            padding: 2px 6px;
            font-size: 10px;
            height: auto;
        }

        .terminal-report--preschool .terminal-report__signatures {
            margin-top: 8px;
            padding-bottom: 0;
        }

        .terminal-report--preschool .terminal-report__sign-line {
            min-height: 40px;
        }

        .terminal-report--preschool .terminal-report__sign-label {
            font-size: 10px;
        }
    }

    body.terminal-report-print-fit .terminal-report--preschool {
        height: auto;
        min-height: 0;
        max-height: none;
        overflow: visible;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__header {
        grid-template-columns: 70px 1fr 70px;
        gap: 8px;
        padding: 8px 12px 4px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__photo,
    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__logo {
        width: 70px;
        height: 70px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__school-name {
        margin-bottom: 3px;
        font-size: 15px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__school-meta {
        font-size: 10px;
        line-height: 1.2;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__banner {
        font-size: 12px;
        padding: 4px 10px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__info {
        padding: 6px 12px 4px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__info-row {
        gap: 4px 16px;
        margin-bottom: 4px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__label,
    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__value {
        font-size: 10px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__value {
        min-height: 14px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__table-wrap {
        padding: 0 12px 4px;
        flex: 1 1 auto;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__table {
        height: 100%;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__table th,
    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__table td {
        padding: 1px 3px;
        font-size: 9px;
        line-height: 1.15;
        height: auto;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__development-table td.course-name,
    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__development-category td {
        font-size: 9px;
        height: auto;
        padding: 2px 6px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__rating {
        width: 11px;
        height: 11px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__rating::after {
        font-size: 10px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__footer {
        padding: 4px 12px 8px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__footer-row {
        margin-bottom: 4px;
        gap: 6px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__grading {
        margin-top: 8px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__grading-title {
        margin-bottom: 3px;
        font-size: 11px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__grading-table th,
    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__grading-table td {
        padding: 2px 6px;
        font-size: 10px;
        height: auto;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__signatures {
        margin-top: 8px;
        padding-bottom: 0;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__sign-line {
        min-height: 40px;
    }

    body.terminal-report-print-fit .terminal-report--preschool .terminal-report__sign-label {
        font-size: 10px;
    }
</style>
@endonce

@php
    use App\Support\MediaUrl;

    $subjectRows = collect($report['subject_grades']);
    $attendancePresent = $report['attendance']['present'] ?? 0;
    $attendanceTotal = $report['attendance']['total_days'] ?? 0;
    $studentPhotoUrl = MediaUrl::resolve($report['student']->picture ?? null);
    $schoolLogoUrl = $school?->logoUrl() ?: asset(\App\Models\SchoolSetting::dummyLogoPath());
    $gradingSchemes = collect($gradingSchemes ?? \App\Models\GradingScheme::query()->orderByDesc('min_percentage')->get());
    $formatGradeBound = function ($value): string {
        $number = (float) $value;

        return fmod($number, 1.0) === 0.0
            ? (string) (int) $number
            : rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');
    };
@endphp

<div class="terminal-report report-card-page{{ !empty($report['is_preschool']) ? ' terminal-report--preschool' : '' }}" @if(!empty($withPageBreak)) style="page-break-after: always;" @endif>
    <div class="terminal-report__header">
        <div class="terminal-report__photo">
            @if($studentPhotoUrl)
                <img src="{{ $studentPhotoUrl }}" alt="{{ $report['student']->full_name }}">
            @endif
        </div>

        <div class="terminal-report__school">
            <h1 class="terminal-report__school-name">{{ $school->name ?? 'EasySchool' }}</h1>
            @if(!empty($school->address))
                <p class="terminal-report__school-meta">{{ strtoupper($school->address) }}</p>
            @endif
            @if(!empty($school->phone))
                <p class="terminal-report__school-meta">Contact: {{ $school->phone }}</p>
            @endif
            @if(!empty($school->motto))
                <p class="terminal-report__school-meta">Motto: {{ strtoupper($school->motto) }}</p>
            @endif
        </div>

        <div class="terminal-report__logo">
            <img src="{{ $schoolLogoUrl }}" alt="{{ $school->name ?? 'School logo' }}">
        </div>
    </div>

    <div class="terminal-report__banner">Learner's Terminal Report</div>

    <div class="terminal-report__info">
        <div class="terminal-report__info-row">
            <div class="terminal-report__field">
                <span class="terminal-report__label">Name:</span>
                <span class="terminal-report__value">{{ strtoupper($report['student']->full_name) }}</span>
            </div>
            <div class="terminal-report__field">
                <span class="terminal-report__label">Class:</span>
                <span class="terminal-report__value">{{ strtoupper($report['student']->schoolClass?->name ?? '') }}</span>
            </div>
        </div>

        <div class="terminal-report__info-row">
            <div class="terminal-report__field">
                <span class="terminal-report__label">Number on Roll:</span>
                <span class="terminal-report__value">{{ $report['students_on_roll'] ?? '' }}</span>
            </div>
            <div class="terminal-report__field">
                <span class="terminal-report__label">Position in Class:</span>
                <span class="terminal-report__value">{{ $report['class_position'] ?? '' }}</span>
            </div>
        </div>

        <div class="terminal-report__info-row">
            <div class="terminal-report__field">
                <span class="terminal-report__label">Academic Year:</span>
                <span class="terminal-report__value">{{ strtoupper($period['year_name'] ?? '') }}</span>
            </div>
            <div class="terminal-report__field">
                <span class="terminal-report__label">Term:</span>
                <span class="terminal-report__value">{{ strtoupper($period['term_name'] ?? '') }}</span>
            </div>
        </div>

        <div class="terminal-report__info-row">
            <div class="terminal-report__field">
                <span class="terminal-report__label">Next Term Begins:</span>
                <span class="terminal-report__value">{{ $school?->next_term_start_date?->format('d M Y') }}</span>
            </div>
            <div class="terminal-report__field">
                <span class="terminal-report__label">Vacation Date:</span>
                <span class="terminal-report__value">{{ $school?->current_term_vacation_date?->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    @if($report['is_preschool'] ?? false)
    @php
        $preschoolCourses = $report['preschool_courses'] ?? [];
        $preschoolRatingOptions = $report['preschool_rating_options'] ?? [];
        $preschoolRatings = $report['preschool_ratings'] ?? [];
        $preschoolCategory = null;
    @endphp
    <div class="terminal-report__table-wrap">
        <table class="terminal-report__table terminal-report__development-table">
            <thead>
                <tr>
                    <th>Academic &amp; Developmental Progress</th>
                    @foreach($preschoolRatingOptions as $rating)
                        <th>{{ $rating['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($preschoolCourses as $courseKey => $course)
                    @if($preschoolCategory !== $course['category'])
                        @php $preschoolCategory = $course['category']; @endphp
                        <tr class="terminal-report__development-category">
                            <td>{{ $course['category'] }}</td>
                            <td colspan="{{ count($preschoolRatingOptions) }}" aria-hidden="true"></td>
                        </tr>
                    @endif
                    <tr>
                        <td class="course-name">{{ $course['label'] }}</td>
                        @foreach($preschoolRatingOptions as $ratingKey => $rating)
                            <td class="rating-cell">
                                <span
                                    class="terminal-report__rating {{ ($preschoolRatings[$courseKey] ?? null) === $ratingKey ? 'is-selected' : '' }}"
                                    title="{{ $rating['label'] }}"
                                ></span>
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($preschoolRatingOptions) + 1 }}" style="padding:12px;text-align:center;">
                            No registered preschool courses for this academic period.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @else
    <div class="terminal-report__table-wrap">
        <table class="terminal-report__table">
            <thead>
                <tr>
                    <th style="width:28%;">Subject</th>
                    <th style="width:14%;">Class Score (50%)</th>
                    <th style="width:14%;">Exam Score (50%)</th>
                    <th style="width:14%;">Total Score (100%)</th>
                    <th style="width:12%;">Position</th>
                    <th style="width:18%;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjectRows as $subject)
                <tr>
                    <td class="subject-name">{{ $subject['course_name'] }}</td>
                    <td>{{ $subject['class_score'] !== null ? $subject['class_score'] : '' }}</td>
                    <td>{{ $subject['exam_score'] !== null ? $subject['exam_score'] : '' }}</td>
                    <td>{{ $subject['total_score'] !== null ? $subject['total_score'] : '' }}</td>
                    <td>{{ $subject['position'] ?? '' }}</td>
                    <td>{{ $subject['remark'] ?? '' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding:12px;text-align:center;">
                        No subjects registered for this class in the selected academic period.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    <div class="terminal-report__footer">
        <div class="terminal-report__footer-row terminal-report__footer-row--split">
            <div class="terminal-report__field">
                <span class="terminal-report__label">Attendance:</span>
                <span class="terminal-report__value">
                    @if($attendanceTotal > 0)
                        {{ $attendancePresent }} out of {{ $attendanceTotal }}
                    @endif
                </span>
            </div>
            <div class="terminal-report__field">
                <span class="terminal-report__label">Promoted To:</span>
                <span class="terminal-report__value">{{ strtoupper($report['promotion_label'] ?? '') }}</span>
            </div>
        </div>

        <div class="terminal-report__footer-row">
            <span class="terminal-report__label">Attitude:</span>
            <span class="terminal-report__value terminal-report__value--wide">{{ $report['attitude'] ?? '' }}</span>
        </div>

        <div class="terminal-report__footer-row">
            <span class="terminal-report__label">Conduct:</span>
            <span class="terminal-report__value terminal-report__value--wide">{{ $report['conduct'] ?? '' }}</span>
        </div>

        <div class="terminal-report__footer-row">
            <span class="terminal-report__label">Interest:</span>
            <span class="terminal-report__value terminal-report__value--wide">{{ $report['interest'] ?? '' }}</span>
        </div>

        <div class="terminal-report__footer-row">
            <span class="terminal-report__label">Class Teacher's Remarks:</span>
            <span class="terminal-report__value terminal-report__value--wide">{{ $report['class_teacher_remark'] ?? '' }}</span>
        </div>

        @if($gradingSchemes->isNotEmpty())
        <div class="terminal-report__grading">
            <h2 class="terminal-report__grading-title">GRADING SYSTEM</h2>
            <table class="terminal-report__grading-table">
                <thead>
                    <tr>
                        <th>GRADE</th>
                        <th>SCORE RANGE</th>
                        <th>REMARK</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gradingSchemes as $scheme)
                    <tr>
                        <td>{{ $scheme->letter_grade }}</td>
                        <td>{{ $formatGradeBound($scheme->min_percentage) }} - {{ $formatGradeBound($scheme->max_percentage) }}</td>
                        <td>{{ $scheme->remark ?: '' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="terminal-report__signatures">
            <div class="terminal-report__sign-block">
                <span class="terminal-report__sign-line"></span>
                <span class="terminal-report__sign-label">Class Teacher Signature</span>
            </div>
            <div class="terminal-report__sign-block">
                <span class="terminal-report__sign-line"></span>
                <span class="terminal-report__sign-label">Head Teacher Signature</span>
            </div>
        </div>
    </div>
</div>

@once
<script>
    (function () {
        function fitTerminalReportsToA4() {
            var reports = document.querySelectorAll('.terminal-report');

            if (!reports.length) {
                return;
            }

            var pageRuler = document.createElement('div');
            pageRuler.setAttribute('aria-hidden', 'true');
            pageRuler.style.cssText = 'position:absolute;left:-10000px;top:0;width:1px;height:285mm;visibility:hidden;pointer-events:none;';
            document.body.appendChild(pageRuler);

            // Leave a small buffer for browser print rounding and the report border.
            var printableHeight = pageRuler.getBoundingClientRect().height;
            document.body.classList.add('terminal-report-print-fit');

            reports.forEach(function (report) {
                report.style.setProperty('--terminal-report-print-scale', '1');
                report.style.height = 'auto';
                report.style.minHeight = '0';
                report.style.maxHeight = 'none';

                var reportHeight = report.scrollHeight;
                var scale = reportHeight > printableHeight
                    ? printableHeight / reportHeight
                    : 1;

                if (scale < 1) {
                    report.style.height = 'auto';
                    report.style.minHeight = '0';
                    report.style.maxHeight = 'none';
                } else {
                    report.style.height = printableHeight + 'px';
                    report.style.minHeight = printableHeight + 'px';
                    report.style.maxHeight = printableHeight + 'px';
                }

                report.style.setProperty('--terminal-report-print-scale', scale.toFixed(4));
            });

            pageRuler.remove();
        }

        function resetTerminalReportScale() {
            document.body.classList.remove('terminal-report-print-fit');
            document.querySelectorAll('.terminal-report').forEach(function (report) {
                report.style.removeProperty('--terminal-report-print-scale');
                report.style.removeProperty('height');
                report.style.removeProperty('min-height');
                report.style.removeProperty('max-height');
            });
        }

        window.addEventListener('beforeprint', fitTerminalReportsToA4);
        window.addEventListener('afterprint', resetTerminalReportScale);
    })();
</script>
@endonce
