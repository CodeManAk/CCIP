<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Judgment</title>
    <style>
        body { font-family: DejaVu Sans, Georgia, serif; color: #000; }
        .header { text-align: center; margin-bottom: 20px; }
        .court-name { font-weight: bold; font-size: 18px; }
        .case-number { font-size: 14px; margin-top: 6px; }
        .parties { margin: 20px 0; }
        .parties strong { display: inline-block; width: 120px; }
        .title { text-align: center; font-weight: bold; margin: 20px 0; font-size: 16px; }
        .body { text-align:justify; line-height: 1.6; margin-bottom: 30px; }
        .footer { margin-top: 40px; }
        .signature { float: right; text-align: center; }
        .small { font-size: 12px; color: #333; }
        hr.sep { border: none; border-top: 1px solid #000; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        <div class="court-name">Superior Court of Example County</div>
        <div class="case-number">Case No: {{ $case->case_number ?? 'N/A' }}</div>
    </div>

    <div class="parties">
        <div><strong>Petitioner:</strong> {{ optional($case)->petitioner_name ?? ($case->title ?? 'Petitioner') }}</div>
        <div><strong>Respondent:</strong> {{ optional($case)->respondent_name ?? 'Respondent' }}</div>
    </div>

    <div class="title">JUDGMENT</div>

    <div class="body">
        {!! nl2br(e($judgment->title ?? $judgment->summary ?? 'The Court delivers the following judgment.')) !!}
    </div>

    <hr class="sep">

    <div class="footer small">
        Date of Judgment: {{ 
            \Carbon\Carbon::parse($judgment->judgment_date ?? now())->format('F j, Y')
         }}
        <div class="signature">
            <div>__________________________</div>
            <div>{{ $judgment->judge_name ?? 'Hon. Judge' }}</div>
        </div>
    </div>
</body>
</html>