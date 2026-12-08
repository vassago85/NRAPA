@php
    $waTopic = $topic ?? 'NRAPA';
    $waText = rawurlencode("Hi, I'd like more info about {$waTopic}.");
    $waHref = 'https://wa.me/27673376674?text='.$waText;
@endphp
<a href="{{ $waHref }}" class="wa-enquire" target="_blank" rel="noopener noreferrer" aria-label="Enquire on WhatsApp about {{ $waTopic }}">
    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path fill="currentColor" d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.33.16 11.89c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.9 11.9 0 0 0 5.76 1.47h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.44-8.44zM12.07 21.3h-.01a9.86 9.86 0 0 1-5.02-1.37l-.36-.21-3.74.98 1-3.65-.24-.37a9.83 9.83 0 0 1-1.5-5.23c.01-5.45 4.44-9.88 9.9-9.88 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.44 9.84-9.91 9.84zm5.42-7.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.18.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.87 1.22 3.07.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.19-.57-.34z"/>
    </svg>
    <span>Enquire</span>
</a>
<style>
    .wa-enquire {
        position: fixed;
        right: 20px;
        bottom: max(20px, env(safe-area-inset-bottom));
        z-index: 80;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px 12px 14px;
        border-radius: 999px;
        background: #25D366;
        color: #fff;
        text-decoration: none;
        font-family: Inter, system-ui, sans-serif;
        font-size: 14px;
        font-weight: 700;
        line-height: 1;
        box-shadow: 0 10px 28px rgba(18, 140, 70, 0.35), 0 2px 8px rgba(0, 0, 0, 0.28);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .wa-enquire:hover,
    .wa-enquire:focus-visible {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(18, 140, 70, 0.45), 0 4px 12px rgba(0, 0, 0, 0.32);
        outline: 2px solid #fff;
        outline-offset: 3px;
    }
    .wa-enquire svg { width: 26px; height: 26px; flex-shrink: 0; display: block; }
    @media print { .wa-enquire { display: none !important; } }
</style>
