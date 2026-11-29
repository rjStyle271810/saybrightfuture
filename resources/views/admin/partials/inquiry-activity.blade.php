@php
    $maximum = max(1, $inquiryActivity->max('total'));
    $points = $inquiryActivity->map(fn ($week, $index) => [
        'x' => round(32 + $index * 736 / 7, 2),
        'y' => round(210 - $week['total'] * 178 / $maximum, 2),
    ]);
    $line = $points->map(fn ($point) => $point['x'].','.$point['y'])->implode(' ');
@endphp

<section class="apex-card dashboard-activity mb-4" aria-labelledby="inquiry-activity-title">
    <div class="apex-card-header">
        <div>
            <h2 id="inquiry-activity-title" class="h6 fw-bold mb-1">Inquiry activity</h2>
            <p class="small text-muted mb-0">Website inquiries over the past eight weeks, including this week.</p>
        </div>
    </div>
    <div class="apex-card-body">
        <svg class="dashboard-activity-chart" viewBox="0 0 800 235" role="img" aria-labelledby="inquiry-chart-title inquiry-chart-description">
            <title id="inquiry-chart-title">Weekly inquiry totals</title>
            <desc id="inquiry-chart-description">{{ $inquiryActivity->map(fn ($week) => $week['label'].': '.$week['total'])->implode('; ') }}</desc>
            <defs>
                <linearGradient id="inquiry-area-fill" x2="0" y2="1">
                    <stop stop-color="#5146ec" stop-opacity=".42" />
                    <stop offset="100%" stop-color="#5146ec" stop-opacity=".06" />
                </linearGradient>
            </defs>
            @foreach ([32, 77, 121, 166, 210] as $y)
                <line class="activity-grid" x1="32" x2="768" y1="{{ $y }}" y2="{{ $y }}" />
            @endforeach
            <polygon fill="url(#inquiry-area-fill)" points="32,210 {{ $line }} 768,210" />
            <polyline class="activity-line" points="{{ $line }}" />
            @foreach ($points as $index => $point)
                <circle class="activity-point" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4">
                    <title>{{ $inquiryActivity[$index]['label'] }}: {{ $inquiryActivity[$index]['total'] }}</title>
                </circle>
            @endforeach
        </svg>
        <div class="activity-labels" aria-hidden="true">
            @foreach ($inquiryActivity as $week)
                <div><strong>{{ $week['total'] }}</strong><span>{{ $week['label'] }}</span></div>
            @endforeach
        </div>
    </div>
</section>
