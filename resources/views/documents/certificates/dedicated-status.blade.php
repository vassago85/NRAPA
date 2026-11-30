@extends('documents.layouts.nrapa-official')

@php
    $qrCodeUrl = \App\Helpers\DocumentDataHelper::getQrCodeUrl($certificate, 200);
    $verifyUrl = $certificate->getVerificationUrl();
    $signatory = \App\Helpers\DocumentDataHelper::getSignatoryInfo($certificate);
    $signatureHtml = \App\Helpers\DocumentDataHelper::getSignatureImageHtml($certificate->signatory_signature_path);

    $certTypeSlug = $certificate->certificateType->slug ?? '';
    $isOccasional = str_contains($certTypeSlug, 'occasional');
    $isBoth = str_contains($certTypeSlug, 'both');
    $isHunting = str_contains($certTypeSlug, 'hunter') || str_contains($certTypeSlug, 'hunting');
    $isSport = str_contains($certTypeSlug, 'sport');

    if (!$isOccasional && !$isBoth && !$isHunting && !$isSport) {
        $approvedApps = $certificate->user->dedicatedStatusApplications()
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->get();
        $isHunting = $approvedApps->contains('dedicated_type', 'hunter');
        $isSport = $approvedApps->contains('dedicated_type', 'sport') || $approvedApps->contains('dedicated_type', 'sport_shooter');
        $isBoth = $isHunting && $isSport;
    }

    $isDedicated = $isBoth || $isHunting || $isSport;
    $sectionNumber = ($isDedicated && !$isOccasional) ? 16 : 15;

    if ($isOccasional) {
        $dedicatedTitle = $isHunting ? 'Occasional Hunter' : ($isSport ? 'Occasional Sports Person (Sport Shooter)' : 'Occasional Member');
    } elseif ($isBoth) {
        $dedicatedTitle = 'Dedicated Hunter & Sports Person (Sport Shooter)';
    } elseif ($isHunting) {
        $dedicatedTitle = 'Dedicated Hunter';
    } elseif ($isSport) {
        $dedicatedTitle = 'Dedicated Sports Person (Sport Shooter)';
    } else {
        $dedicatedTitle = 'Dedicated Member';
    }

    $membership = $certificate->membership;

    $activityCheck = \App\Models\EndorsementRequest::checkActivityRequirements($certificate->user);
    $missingDocs = \App\Models\EndorsementRequest::getMissingRequiredDocuments($certificate->user);
    $hasValidDocs = count($missingDocs) === 0;
    $hasValidActivities = $activityCheck['met'];

    $title = $dedicatedTitle . ' Certificate — NRAPA';
@endphp

@section('document-banner')
<div class="doc-banner">
    <div class="doc-banner-title">{{ $dedicatedTitle }} Certificate</div>
    <div class="doc-banner-subtitle">Firearms Control Act (Act 60 of 2000) — Section {{ $sectionNumber }}</div>
</div>
@endsection

@section('content')
    {{-- Info grid: Member + Compliance details --}}
    <table class="layout-table">
        <tr>
            <td class="half">
                <div class="card">
                    <div class="card-title">Member Details</div>
                    <table class="kv-table">
                        <tr><td class="kv-label">Full Name</td><td class="kv-value">{{ $certificate->user->getIdName() }}</td></tr>
                        <tr><td class="kv-label">ID / Passport</td><td class="kv-value">{{ $certificate->user->getIdNumber() ?? 'N/A' }}</td></tr>
                        <tr><td class="kv-label">Member No.</td><td class="kv-value">{{ $membership->membership_number ?? 'N/A' }}</td></tr>
                        <tr><td class="kv-label">Membership Type</td><td class="kv-value">{{ $membership->type->name ?? 'N/A' }}</td></tr>
                        <tr><td class="kv-label">Joined On</td><td class="kv-value">{{ $certificate->user->joinedOn()?->format('d F Y') ?? 'N/A' }}</td></tr>
                        <tr><td class="kv-label">Membership Expires On</td><td class="kv-value">
                            @if($membership?->type?->isLifetime())
                                Lifetime
                            @else
                                {{ $membership?->expires_at?->format('d F Y') ?? 'N/A' }}
                            @endif
                        </td></tr>
                    </table>
                </div>
            </td>
            <td class="half">
                <div class="card">
                    <div class="card-title">Compliance Status</div>
                    <table class="kv-table">
                        <tr>
                            <td class="kv-label">Documents</td>
                            <td class="kv-value">
                                @if ($hasValidDocs)
                                    <span style="color:#1f6b3a;">&#10003; Valid</span>
                                @else
                                    <span style="color:#c0392b;">&#10007; Missing</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="kv-label">Activities</td>
                            <td class="kv-value">
                                @if ($hasValidActivities)
                                    <span style="color:#1f6b3a;">&#10003; Required activities are up to date</span>
                                @else
                                    <span style="color:#c0392b;">&#10007; Required activities not on record</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="kv-label">{{ $isOccasional ? 'Occasional Status' : 'Dedicated Status' }}</td>
                            <td class="kv-value" style="color:#1f6b3a;">&#10003; {{ $dedicatedTitle }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Section</td>
                            <td class="kv-value">Section {{ $sectionNumber }} — Firearms Control Act</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Date Issued</td>
                            <td class="kv-value">{{ $certificate->issued_at?->format('d F Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Valid Until</td>
                            <td class="kv-value">{{ $certificate->valid_until ? $certificate->valid_until->format('d F Y') : 'Lifetime' }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    {{-- Declaration --}}
    <div class="letter-body">
        @if ($isOccasional)
            I, <b>{{ $signatory['name'] }}</b>, {{ $signatory['title'] }} of NRAPA, confirm that the above member holds active membership and is recognised as an <b>{{ $dedicatedTitle }}</b> under Section {{ $sectionNumber }} of the Firearms Control Act (Act 60 of 2000).
        @else
            I, <b>{{ $signatory['name'] }}</b>, {{ $signatory['title'] }} of NRAPA, declare that the above member is a <b>{{ $dedicatedTitle }} in good standing</b>.
            Dedicated Status has been awarded in accordance with Section {{ $sectionNumber }} of the Firearms Control Act (Act 60 of 2000).
            This certificate confirms that at the time of issue, the member's documents are valid and activity requirements are up to date.
        @endif
    </div>

    {{-- Bottom: Signatory + Commissioner of Oaths --}}
    <table class="layout-table">
        <tr>
            <td class="half">
                <div class="card signatory-card">
                    <div class="card-title">Authorised Signatory</div>
                    <div class="sig-box">{!! $signatureHtml !!}</div>
                    <div class="sig-name">{{ $signatory['name'] }}</div>
                    <div class="sig-title">{{ $signatory['title'] }}</div>
                    <div class="sig-date">Issued {{ $certificate->issued_at->format('d F Y') }}</div>
                </div>
            </td>
            <td class="half">
                @include('documents.partials.commissioner-oaths-inline')
            </td>
        </tr>
    </table>

    {{-- Verification strip (full width, horizontal) --}}
    @include('documents.partials.verify-strip', [
        'qrCodeUrl' => $qrCodeUrl,
        'verifyUrl' => $verifyUrl,
        'verifyStripTitle' => 'Verify Certificate',
        'verifyStripBlurb' => 'Scan the QR code or visit the link below to confirm this certificate.',
    ])
@endsection
