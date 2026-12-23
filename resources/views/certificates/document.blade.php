{{-- The certificate itself. Used by the print page and by the PDF. Needs: $certificate, $orgName, $tagline, $signatory, $logo, $qrMatrix --}}
<div class="cert">
  <div class="cert-inner">
    <table class="cert-head" style="width:100%">
        <tr>
            <td style="width:30mm; text-align:left;">@if ($logo)<img class="cert-logo" src="{{ $logo }}" alt="Logo">@endif</td>
            <td style="text-align:center;">
                <div class="cert-org">{{ $orgName }}</div>
                <div class="cert-tagline">{{ $tagline }}</div>
            </td>
            <td style="width:30mm;"></td>
        </tr>
    </table>

    <div class="cert-title">Certificate</div>
    <div class="cert-subtitle">of Voluntary Blood Donation</div>

    <div class="cert-line">This certificate is proudly presented to</div>
    <div class="cert-name">{{ $certificate->donor_name }}</div>

    <div class="cert-text">
        in sincere appreciation of the selfless gift of blood made on
        <strong>{{ $certificate->donation_date->format('d F Y') }}</strong> at <strong>{{ $certificate->camp_name }}</strong>.
        Your voluntary donation can help save the lives of patients in need. Thank you for being a hero.
    </div>

    <table class="cert-facts">
        <tr>
            <td><div class="k">Blood group</div><div class="v">{{ $certificate->blood_group }}</div></td>
            <td><div class="k">Donation date</div><div class="v">{{ $certificate->donation_date->format('d M Y') }}</div></td>
            <td><div class="k">Units donated</div><div class="v">{{ $certificate->units }}</div></td>
            <td><div class="k">Certificate no.</div><div class="v" style="font-size:10pt;">{{ $certificate->certificate_number }}</div></td>
        </tr>
    </table>

    @unless ($certificate->is_valid)
        <div class="cert-revoked">THIS CERTIFICATE HAS BEEN REVOKED</div>
    @endunless

    <table class="cert-foot">
        <tr>
            <td style="width:70mm; text-align:left;">
                <div class="cert-small">Issued on {{ $certificate->issued_at->format('d F Y') }}</div>
                <div class="cert-small">Verify at:<br>{{ $certificate->verify_url }}</div>
            </td>
            <td style="text-align:center;">
                <div class="cert-sign-line">{{ $signatory }}</div>
                <div class="cert-small">Authorised signatory</div>
            </td>
            <td style="width:70mm; text-align:center;">
                @if ($qrMatrix)
                    @php
                        $__n = count($qrMatrix) + 4; // 2 modules of quiet zone on each side
                        $__cell = max(2, (int) floor(100 / $__n));
                    @endphp
                    <table class="cert-qr">
                        @for ($__y = -2; $__y < count($qrMatrix) + 2; $__y++)
                            <tr>
                                @for ($__x = -2; $__x < count($qrMatrix) + 2; $__x++)
                                    @php($__dark = $__y >= 0 && $__x >= 0 && $__y < count($qrMatrix) && $__x < count($qrMatrix) && $qrMatrix[$__y][$__x])
                                    <td style="width:{{ $__cell }}px;height:{{ $__cell }}px;background:{{ $__dark ? '#000000' : '#ffffff' }};"></td>
                                @endfor
                            </tr>
                        @endfor
                    </table>
                    <div class="cert-valid-note">Scan to verify</div>
                @endif
            </td>
        </tr>
    </table>
  </div>
</div>
