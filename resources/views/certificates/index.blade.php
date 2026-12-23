@extends('layouts.app')

@section('title', 'Certificates')

@section('content')
    <x-page-header title="Donation Certificates" icon="bi-patch-check-fill">
        <a href="{{ route('certificates.verify.form') }}" target="_blank" rel="noopener" class="btn btn-outline-brand"><i class="bi bi-qr-code-scan me-1"></i> Public verification page</a>
        @if ($missing > 0)
            <form method="POST" action="{{ route('certificates.generate') }}">
                @csrf
                <button type="submit" class="btn btn-brand"><i class="bi bi-magic me-1"></i> Generate {{ $missing }} missing</button>
            </form>
        @endif
    </x-page-header>

    <div class="alert alert-info small"><i class="bi bi-info-circle me-1"></i>A certificate is created automatically as soon as a donation is marked <strong>Cleared by Medical Staff</strong>. One donation can never have two certificates. If the donation is later deferred or deleted, its certificate is revoked.</div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="card stat-card shadow-sm"><div class="card-body"><div class="stat-value">{{ $stats['total'] }}</div><div class="text-muted small">Total generated</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card stat-card dark shadow-sm"><div class="card-body"><div class="stat-value">{{ $stats['valid'] }}</div><div class="text-muted small">Valid</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card stat-card slate shadow-sm"><div class="card-body"><div class="stat-value">{{ $stats['revoked'] }}</div><div class="text-muted small">Revoked</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card stat-card shadow-sm"><div class="card-body"><div class="stat-value">{{ $stats['downloads'] }}</div><div class="text-muted small">PDF downloads</div></div></div></div>
    </div>

    <div class="card shadow-sm mb-3"><div class="card-body">
        <form method="GET" action="{{ route('certificates.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Certificate number, donor or camp"></div>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                <select id="status" name="status" class="form-select" data-auto-submit>
                    <option value="">All</option>
                    <option value="valid" @selected(request('status') === 'valid')>Valid</option>
                    <option value="revoked" @selected(request('status') === 'revoked')>Revoked</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                <a href="{{ route('certificates.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div></div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Certificate no.</th><th>Donor</th><th>Group</th><th>Donation</th><th>Camp</th><th>Status</th><th>Downloads</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($certificates as $c)
                    <tr>
                        <td><code>{{ $c->certificate_number }}</code></td>
                        <td class="fw-semibold">{{ $c->donor_name }}</td>
                        <td><span class="badge badge-blood">{{ $c->blood_group }}</span></td>
                        <td>{{ $c->donation_date->format('d M Y') }}</td>
                        <td>{{ $c->camp_name }}</td>
                        <td><span class="badge text-bg-{{ $c->status_badge }}">{{ ucfirst($c->status) }}</span>
                            @if (! $c->is_valid && $c->revoke_note)<div class="small text-muted">{{ $c->revoke_note }}</div>@endif</td>
                        <td>{{ $c->download_count }}</td>
                        <td class="text-end actions">
                            <a href="{{ route('certificates.show', $c) }}" class="btn btn-sm btn-outline-secondary" title="View / print"><i class="bi bi-eye"></i></a>
                            @if ($c->is_valid)
                                <a href="{{ route('certificates.download', $c) }}" class="btn btn-sm btn-outline-primary" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                            @endif
                            @can('revoke-certificates')
                                @if ($c->is_valid)
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Revoke" data-bs-toggle="modal" data-bs-target="#revokeModal"
                                            data-action="{{ route('certificates.revoke', $c) }}" data-number="{{ $c->certificate_number }}"><i class="bi bi-slash-circle"></i></button>
                                @else
                                    <form method="POST" action="{{ route('certificates.restore', $c) }}" class="d-inline" onsubmit="return confirm('Restore this certificate?');">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Restore"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    </form>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="8" icon="bi-patch-question" message="No certificates yet. They appear when a donation is cleared by medical staff." />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($certificates->hasPages())<div class="card-footer">{{ $certificates->links() }}</div>@endif
    </div>

    @can('revoke-certificates')
    <div class="modal fade" id="revokeModal" tabindex="-1" aria-labelledby="revokeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="" id="revokeForm" class="modal-content">
                @csrf @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="revokeModalLabel"><i class="bi bi-slash-circle me-2"></i>Revoke certificate</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Revoke <strong id="revokeNumber"></strong>? The public verification page will show it as revoked and the donor can no longer open it.</p>
                    <label for="reason" class="form-label fw-semibold">Reason <span class="text-danger">*</span></label>
                    <input type="text" id="reason" name="reason" class="form-control" minlength="5" maxlength="255" required placeholder="e.g. Issued by mistake">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-slash-circle me-1"></i>Revoke</button>
                </div>
            </form>
        </div>
    </div>
    @endcan
@endsection

@push('scripts')
<script>
    document.getElementById('revokeModal')?.addEventListener('show.bs.modal', function (event) {
        var b = event.relatedTarget; if (!b) return;
        document.getElementById('revokeForm').setAttribute('action', b.dataset.action);
        document.getElementById('revokeNumber').textContent = b.dataset.number;
        document.getElementById('reason').value = '';
    });
</script>
@endpush
