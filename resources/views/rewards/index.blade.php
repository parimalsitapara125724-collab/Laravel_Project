@extends('layouts.app')

@section('title', 'Donor Rewards')

@section('content')
    <x-page-header title="Donor Rewards & Achievements" icon="bi-trophy-fill">
        @can('manage-rewards')
            <form method="POST" action="{{ route('rewards.recalculate') }}" onsubmit="return confirm('Recalculate badges and points for every donor?');">
                @csrf
                <button type="submit" class="btn btn-outline-brand"><i class="bi bi-arrow-repeat me-1"></i> Recalculate all</button>
            </form>
            <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#rewardModal" data-mode="create"><i class="bi bi-plus-lg me-1"></i> New badge</button>
        @endcan
    </x-page-header>

    <div class="alert alert-info small">
        <i class="bi bi-shield-check me-1"></i><strong>Safety rule:</strong> a donation counts towards badges only when the medical staff cleared it
        <em>and</em> at least {{ $gapMale }} days (men) / {{ $gapFemale }} days (women) passed since the previous counted donation.
        Rewards can therefore never encourage donating more often than is considered safe.
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card shadow-sm">
                <div class="card-header">Achievement rules</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Badge</th><th>Needs</th><th>Points</th><th>Earned by</th><th>Status</th>@can('manage-rewards')<th class="text-end">Actions</th>@endcan</tr></thead>
                        <tbody>
                        @forelse ($rewards as $reward)
                            <tr>
                                <td><div class="d-flex align-items-center gap-2">
                                    <span class="award-badge sm tier-{{ $reward->tier }}"><i class="bi {{ $reward->icon }}"></i></span>
                                    <div><div class="fw-semibold">{{ $reward->name }}</div><div class="small text-muted">{{ $reward->description }}</div></div>
                                </div></td>
                                <td>{{ $reward->min_donations }} verified {{ $reward->min_donations === 1 ? 'donation' : 'donations' }}</td>
                                <td>{{ $reward->points }}</td>
                                <td>{{ $reward->achievements_count }} {{ $reward->achievements_count === 1 ? 'donor' : 'donors' }}</td>
                                <td><span class="badge text-bg-{{ $reward->is_active ? 'success' : 'secondary' }}">{{ $reward->is_active ? 'Active' : 'Off' }}</span></td>
                                @can('manage-rewards')
                                <td class="text-end actions">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#rewardModal" data-mode="edit"
                                            data-action="{{ route('rewards.update', $reward) }}"
                                            data-name="{{ $reward->name }}" data-description="{{ $reward->description }}" data-min="{{ $reward->min_donations }}"
                                            data-points="{{ $reward->points }}" data-tier="{{ $reward->tier }}" data-icon="{{ $reward->icon }}" data-active="{{ $reward->is_active ? 1 : 0 }}">
                                        <i class="bi bi-pencil-square"></i></button>
                                    <x-delete-button :action="route('rewards.destroy', $reward)" :name="$reward->name" />
                                </td>
                                @endcan
                            </tr>
                        @empty
                            <x-empty-state :colspan="6" icon="bi-trophy" message="No badges defined yet." />
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header"><i class="bi bi-bar-chart-fill text-danger me-2"></i>Badges earned</div>
                <div class="card-body"><div style="position:relative;height:230px"><canvas id="badgeChart"></canvas></div></div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-list-ol text-danger me-2"></i>Leaderboard <span class="text-muted small fw-normal">(donors who agreed to be listed)</span></div>
                <ul class="list-group list-group-flush">
                    @forelse ($leaderboard as $i => $row)
                        <li class="list-group-item d-flex align-items-center gap-3">
                            <span class="leader-rank {{ $i < 3 ? 'top' : '' }}">{{ $i + 1 }}</span>
                            <div class="flex-fill"><div class="fw-semibold">{{ $row->full_name }}</div><div class="small text-muted">{{ $row->city }}</div></div>
                            <div class="text-end"><div class="fw-semibold">{{ $row->qualified_donations }} donations</div><div class="small text-muted">{{ $row->reward_points }} pts</div></div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">No verified donations yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-stars text-danger me-2"></i>Recent achievements</div>
                <ul class="list-group list-group-flush">
                    @forelse ($recent as $a)
                        <li class="list-group-item d-flex align-items-center gap-3">
                            <span class="award-badge sm tier-{{ $a->reward?->tier ?? 'red' }}"><i class="bi {{ $a->reward?->icon ?? 'bi-award-fill' }}"></i></span>
                            <div class="flex-fill"><a href="{{ route('donors.show', $a->donor) }}" class="fw-semibold text-decoration-none">{{ $a->donor->full_name }}</a>
                                <div class="small text-muted">{{ $a->reward?->name }}</div></div>
                            <div class="small text-muted">{{ $a->awarded_at->format('d M Y') }}</div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">No badge has been earned yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    @can('manage-rewards')
    <div class="modal fade" id="rewardModal" tabindex="-1" aria-labelledby="rewardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('rewards.store') }}" id="rewardForm" class="modal-content">
                @csrf
                <input type="hidden" name="_method" value="POST" id="rewardMethod">
                <div class="modal-header">
                    <h5 class="modal-title" id="rewardModalLabel"><i class="bi bi-trophy-fill text-danger me-2"></i><span id="rewardTitle">New badge</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label for="r_name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" id="r_name" name="name" class="form-control" maxlength="60" minlength="3" required></div>
                        <div class="col-12"><label for="r_description" class="form-label fw-semibold">Description</label>
                            <input type="text" id="r_description" name="description" class="form-control" maxlength="255"></div>
                        <div class="col-6"><label for="r_min" class="form-label fw-semibold">Verified donations needed <span class="text-danger">*</span></label>
                            <input type="number" id="r_min" name="min_donations" class="form-control" min="1" max="100" required>
                            <div class="form-text">At least 1.</div></div>
                        <div class="col-6"><label for="r_points" class="form-label fw-semibold">Points <span class="text-danger">*</span></label>
                            <input type="number" id="r_points" name="points" class="form-control" min="0" max="1000" value="0" required></div>
                        <div class="col-6"><label for="r_tier" class="form-label fw-semibold">Colour</label>
                            <select id="r_tier" name="tier" class="form-select">@foreach (\App\Models\DonorReward::TIERS as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach</select></div>
                        <div class="col-6"><label for="r_icon" class="form-label fw-semibold">Icon</label>
                            <select id="r_icon" name="icon" class="form-select">@foreach (\App\Models\DonorReward::ICONS as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach</select></div>
                        <div class="col-12">
                            <input type="hidden" name="is_active" value="0">
                            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="r_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="r_active">Badge is active</label></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i>Save badge</button>
                </div>
            </form>
        </div>
    </div>
    @endcan
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
    <script>
        if (window.Chart && document.getElementById('badgeChart')) {
            var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            Chart.defaults.color = dark ? '#dcdce4' : '#444444';
            new Chart(document.getElementById('badgeChart'), {
                type: 'bar',
                data: { labels: @json($chartLabels), datasets: [{ label: 'Donors', data: @json($chartData), backgroundColor: '#c1121f', borderRadius: 4 }] },
                options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            });
        }

        var rewardModal = document.getElementById('rewardModal');
        if (rewardModal) {
            rewardModal.addEventListener('show.bs.modal', function (event) {
                var b = event.relatedTarget; if (!b) return;
                var form = document.getElementById('rewardForm');
                var edit = b.dataset.mode === 'edit';
                form.setAttribute('action', edit ? b.dataset.action : @json(route('rewards.store')));
                document.getElementById('rewardMethod').value = edit ? 'PUT' : 'POST';
                document.getElementById('rewardTitle').textContent = edit ? 'Edit badge' : 'New badge';
                document.getElementById('r_name').value = edit ? b.dataset.name : '';
                document.getElementById('r_description').value = edit ? b.dataset.description : '';
                document.getElementById('r_min').value = edit ? b.dataset.min : '';
                document.getElementById('r_points').value = edit ? b.dataset.points : 0;
                document.getElementById('r_tier').value = edit ? b.dataset.tier : 'red';
                document.getElementById('r_icon').value = edit ? b.dataset.icon : 'bi-award-fill';
                document.getElementById('r_active').checked = edit ? b.dataset.active === '1' : true;
            });
        }
    </script>
@endpush
