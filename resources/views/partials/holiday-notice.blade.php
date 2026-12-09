@php
    use Illuminate\Support\Carbon;

    // Office closes 18 Dec 2026 and reopens 4 Jan 2027. The notice disappears
    // at the start of 4 Jan so there is nothing stale on the site the morning
    // we walk back in. Leave this file in place and it will stay dormant.
    $noticeEndsAt = Carbon::create(2027, 1, 4, 0, 0, 0, 'Africa/Johannesburg');
    $showNotice = Carbon::now('Africa/Johannesburg')->lessThan($noticeEndsAt);

    $noticeKey = $noticeKey ?? 'nrapa-holiday-notice-2026';
    $noticeMessage = $message ?? "Our offices will close on 18 December 2026 and reopen on 4 January 2027 — enquiries and applications may still be submitted during this period; however, no processing or approvals will take place until our return in January.";
    $noticeDismissable = $dismissable ?? true;
@endphp
@if($showNotice)
<style>
    :root { --holiday-notice-height: 56px; }
    @media (max-width: 640px) { :root { --holiday-notice-height: 88px; } }

    /* Shift fixed/sticky headers and the member sidebar down so they don't sit
       underneath the sticky banner. The inline `top: var(--holiday-notice-height, 0px)`
       on hero headers covers the absolute-positioned landings; these selectors
       cover the Tailwind-class fixed headers and the dashboard sidebar. */
    body > header.fixed.top-0,
    body > header.sticky.top-0,
    body > div aside.fixed.inset-y-0 {
        top: var(--holiday-notice-height, 0px) !important;
    }

    /* Pulsing attention dot on the festive-closure banner. Prefers-reduced-motion
       drops the animation so no one gets a flashing header they didn't opt into. */
    @keyframes holidayNoticePulse {
        0%   { transform: scale(1);   opacity: 1;   box-shadow: 0 0 0 0 rgba(255,255,255,0.75); }
        70%  { transform: scale(1.1); opacity: 0.9; box-shadow: 0 0 0 8px rgba(255,255,255,0); }
        100% { transform: scale(1);   opacity: 1;   box-shadow: 0 0 0 0 rgba(255,255,255,0); }
    }
    .holiday-notice-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 9999px;
        background: #fff;
        flex-shrink: 0;
        animation: holidayNoticePulse 1.8s ease-out infinite;
    }
    @media (prefers-reduced-motion: reduce) {
        .holiday-notice-dot { animation: none; box-shadow: 0 0 0 3px rgba(255,255,255,0.35); }
    }
</style>
<div id="{{ $noticeKey }}" data-holiday-notice="{{ $noticeKey }}" style="position: sticky; top: 0; z-index: 100; background: linear-gradient(90deg, #B45309 0%, #D97706 55%, #F59E0B 100%); color: #fff; font-family: Inter, system-ui, sans-serif; box-shadow: 0 3px 14px rgba(0,0,0,0.32); border-bottom: 1px solid rgba(0,0,0,0.18);">
    <div style="max-width: 80rem; margin: 0 auto; padding: 12px {{ $noticeDismissable ? '48px' : '20px' }} 12px 20px; display: flex; align-items: center; gap: 14px; min-height: 56px; position: relative;">
        <span class="holiday-notice-dot" aria-hidden="true"></span>
        <svg aria-hidden="true" focusable="false" style="width: 22px; height: 22px; flex-shrink: 0; color: #fff;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
        <p style="margin: 0; font-size: 15px; line-height: 1.5; font-weight: 600; letter-spacing: 0.01em; text-shadow: 0 1px 1px rgba(0,0,0,0.15);">{{ $noticeMessage }}</p>
        @if($noticeDismissable)
        <button type="button" data-holiday-dismiss aria-label="Dismiss festive season notice" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.12); border: 0; color: #fff; cursor: pointer; padding: 6px; border-radius: 6px; line-height: 0;">
            <svg aria-hidden="true" focusable="false" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
        @endif
    </div>
</div>
<script>
    (function () {
        var el = document.getElementById(@json($noticeKey));
        if (!el) return;
        var dismissable = @json((bool) $noticeDismissable);

        // Keep the CSS variable in sync with the banner's actual rendered height
        // so longer wording that wraps onto a third line doesn't leave the
        // header peeking out from underneath.
        function syncHeight() {
            if (el.style.display === 'none') return;
            var h = el.offsetHeight;
            if (h > 0) {
                document.documentElement.style.setProperty('--holiday-notice-height', h + 'px');
            }
        }
        if (dismissable) {
            try {
                if (localStorage.getItem(@json($noticeKey)) === 'dismissed') {
                    el.style.display = 'none';
                    document.documentElement.style.setProperty('--holiday-notice-height', '0px');
                    return;
                }
            } catch (e) {}
            var btn = el.querySelector('[data-holiday-dismiss]');
            if (btn) {
                btn.addEventListener('click', function () {
                    el.style.display = 'none';
                    document.documentElement.style.setProperty('--holiday-notice-height', '0px');
                    try { localStorage.setItem(@json($noticeKey), 'dismissed'); } catch (e) {}
                });
            }
        }
        syncHeight();
        window.addEventListener('load', syncHeight);
        window.addEventListener('resize', syncHeight);
    })();
</script>
@endif
