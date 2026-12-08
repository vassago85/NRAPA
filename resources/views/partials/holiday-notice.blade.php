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
    :root { --holiday-notice-height: 44px; }
    @media (max-width: 640px) { :root { --holiday-notice-height: 72px; } }

    /* Shift fixed/sticky headers and the member sidebar down so they don't sit
       underneath the sticky banner. The inline `top: var(--holiday-notice-height, 0px)`
       on hero headers covers the absolute-positioned landings; these selectors
       cover the Tailwind-class fixed headers and the dashboard sidebar. */
    body > header.fixed.top-0,
    body > header.sticky.top-0,
    body > div aside.fixed.inset-y-0 {
        top: var(--holiday-notice-height, 0px) !important;
    }
</style>
<div id="{{ $noticeKey }}" data-holiday-notice="{{ $noticeKey }}" style="position: sticky; top: 0; z-index: 100; background: linear-gradient(90deg, #083A7A 0%, #0B4EA2 60%, #1366c9 100%); color: #fff; font-family: Inter, system-ui, sans-serif; box-shadow: 0 2px 10px rgba(0,0,0,0.28); border-bottom: 1px solid rgba(255,255,255,0.12);">
    <div style="max-width: 80rem; margin: 0 auto; padding: 10px {{ $noticeDismissable ? '44px' : '20px' }} 10px 20px; display: flex; align-items: center; gap: 12px; min-height: 44px; position: relative;">
        <svg aria-hidden="true" focusable="false" style="width: 18px; height: 18px; flex-shrink: 0; color: rgba(255,255,255,0.9);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
        <p style="margin: 0; font-size: 13px; line-height: 1.5; font-weight: 500; letter-spacing: 0.01em;">{{ $noticeMessage }}</p>
        @if($noticeDismissable)
        <button type="button" data-holiday-dismiss aria-label="Dismiss festive season notice" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: transparent; border: 0; color: rgba(255,255,255,0.85); cursor: pointer; padding: 6px; border-radius: 6px; line-height: 0;">
            <svg aria-hidden="true" focusable="false" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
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
