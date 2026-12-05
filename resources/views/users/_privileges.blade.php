@php
    $selectedSet = collect($selectedPermissions ?? []);
    $actionBadges = [
        'view' => ['label' => 'VIEW', 'class' => 'bg-light text-secondary border'],
        'create' => ['label' => 'CREATE', 'class' => 'bg-info-subtle text-info-emphasis border border-info-subtle'],
        'edit' => ['label' => 'EDIT', 'class' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'],
        'delete' => ['label' => 'DELETE', 'class' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle'],
        'manage' => ['label' => 'ACTION', 'class' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle'],
    ];
@endphp

<input type="hidden" name="permissions_configured" value="1">

<div class="card border shadow-sm mb-4" id="privilegesPanel">
    <div class="card-header bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold">
                <i class="fas fa-user-shield text-primary me-1"></i>
                System Privileges &amp; Access Control
            </h6>
            <small class="text-muted">
                Select what this staff member can View, Create, Edit, or Delete across the system.
                (<span id="selectedPrivilegeCount" class="fw-semibold text-dark">0</span> selected)
            </small>
        </div>
        <div class="d-flex flex-wrap gap-1" role="group">
            <button type="button" class="btn btn-sm btn-outline-primary" id="btnLoadRoleDefaults">
                <i class="fas fa-magic me-1"></i> Role Defaults
            </button>
            <button type="button" class="btn btn-sm btn-outline-warning text-dark" id="btnToggleAllEdit">
                <i class="fas fa-edit me-1"></i> + All Edit
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger" id="btnToggleAllDelete">
                <i class="fas fa-trash me-1"></i> + All Delete
            </button>
            <button type="button" class="btn btn-sm btn-outline-success" id="btnSelectAllPrivileges">
                <i class="fas fa-check-double me-1"></i> Select All
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearAllPrivileges">
                <i class="fas fa-times me-1"></i> Clear All
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">
            @foreach($privilegeGroups as $groupKey => $group)
                <div class="col-md-6 col-xl-4">
                    <div class="border rounded h-100 p-3 bg-white privilege-group-card" data-group="{{ $groupKey }}">
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                            <div>
                                <div class="fw-bold text-dark">{{ $group['label'] }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $group['description'] }}</div>
                            </div>
                            <div class="form-check form-switch ms-2" title="Toggle all in {{ $group['label'] }}">
                                <input class="form-check-input privilege-group-toggle" type="checkbox"
                                    id="toggle_group_{{ $groupKey }}" data-group="{{ $groupKey }}">
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            @foreach($group['permissions'] as $permName => $meta)
                                @php
                                    $badge = $actionBadges[$meta['action']] ?? $actionBadges['manage'];
                                    $permId = 'perm_' . str_replace('-', '_', $permName);
                                @endphp
                                <label class="form-check d-flex align-items-center justify-content-between gap-2 mb-0 py-1 px-2 rounded hover-bg-light"
                                    for="{{ $permId }}" style="cursor: pointer;">
                                    <span class="d-flex align-items-center gap-2">
                                        <input type="checkbox"
                                            class="form-check-input mt-0 privilege-checkbox"
                                            id="{{ $permId }}"
                                            name="permissions[]"
                                            value="{{ $permName }}"
                                            data-group="{{ $groupKey }}"
                                            data-action="{{ $meta['action'] }}"
                                            {{ $selectedSet->contains($permName) ? 'checked' : '' }}>
                                        <span class="small">{{ $meta['label'] }}</span>
                                    </span>
                                    <span class="badge {{ $badge['class'] }}" style="font-size: 0.65rem;">
                                        {{ $badge['label'] }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deptSelect = document.getElementById('departmentSelect');
    const roleSelect = document.querySelector('select[name="role"]');
    const roleDefaults = @json($roleDefaults);
    const autoLoadOnRoleChange = @json($autoLoadRoleDefaults ?? false);
    const hadOldInput = @json((bool) old('permissions_configured'));
    const checkboxes = Array.from(document.querySelectorAll('.privilege-checkbox'));
    const groupToggles = Array.from(document.querySelectorAll('.privilege-group-toggle'));
    const countEl = document.getElementById('selectedPrivilegeCount');
    let roleManuallyPicked = false;

    function syncCountsAndGroupToggles() {
        let totalChecked = 0;
        const groupStats = {};

        checkboxes.forEach(cb => {
            const g = cb.dataset.group;
            if (!groupStats[g]) groupStats[g] = { total: 0, checked: 0 };
            groupStats[g].total++;
            if (cb.checked) {
                groupStats[g].checked++;
                totalChecked++;
            }
        });

        groupToggles.forEach(toggle => {
            const stat = groupStats[toggle.dataset.group] || { total: 0, checked: 0 };
            toggle.checked = stat.total > 0 && stat.checked === stat.total;
            toggle.indeterminate = stat.checked > 0 && stat.checked < stat.total;
        });

        if (countEl) {
            countEl.textContent = String(totalChecked);
        }
    }

    function applyRoleDefaults(roleName) {
        const defaults = new Set(roleDefaults[roleName] || []);
        checkboxes.forEach(cb => {
            cb.checked = defaults.has(cb.value);
        });
        syncCountsAndGroupToggles();
    }

    checkboxes.forEach(cb => cb.addEventListener('change', syncCountsAndGroupToggles));

    groupToggles.forEach(toggle => {
        toggle.addEventListener('change', function () {
            const group = this.dataset.group;
            const checked = this.checked;
            checkboxes.forEach(cb => {
                if (cb.dataset.group === group) cb.checked = checked;
            });
            syncCountsAndGroupToggles();
        });
    });

    document.getElementById('btnLoadRoleDefaults')?.addEventListener('click', function () {
        if (roleSelect && roleSelect.value) {
            applyRoleDefaults(roleSelect.value);
        }
    });

    document.getElementById('btnToggleAllEdit')?.addEventListener('click', function () {
        const editBoxes = checkboxes.filter(cb => cb.dataset.action === 'edit');
        const allChecked = editBoxes.every(cb => cb.checked);
        editBoxes.forEach(cb => { cb.checked = !allChecked; });
        syncCountsAndGroupToggles();
    });

    document.getElementById('btnToggleAllDelete')?.addEventListener('click', function () {
        const deleteBoxes = checkboxes.filter(cb => cb.dataset.action === 'delete');
        const allChecked = deleteBoxes.every(cb => cb.checked);
        deleteBoxes.forEach(cb => { cb.checked = !allChecked; });
        syncCountsAndGroupToggles();
    });

    document.getElementById('btnSelectAllPrivileges')?.addEventListener('click', function () {
        checkboxes.forEach(cb => { cb.checked = true; });
        syncCountsAndGroupToggles();
    });

    document.getElementById('btnClearAllPrivileges')?.addEventListener('click', function () {
        checkboxes.forEach(cb => { cb.checked = false; });
        syncCountsAndGroupToggles();
    });

    if (deptSelect && roleSelect && autoLoadOnRoleChange) {
        deptSelect.addEventListener('change', function () {
            if (roleManuallyPicked) return;
            const selectedOption = this.options[this.selectedIndex];
            const slug = selectedOption ? selectedOption.dataset.slug : '';
            if (slug && Array.from(roleSelect.options).some(opt => opt.value === slug)) {
                roleSelect.value = slug;
                applyRoleDefaults(slug);
            }
        });
    }

    if (roleSelect) {
        roleSelect.addEventListener('change', function () {
            roleManuallyPicked = true;
            if (autoLoadOnRoleChange && this.value) {
                applyRoleDefaults(this.value);
            }
        });

        if (autoLoadOnRoleChange && !hadOldInput && roleSelect.value) {
            applyRoleDefaults(roleSelect.value);
        }
    }

    syncCountsAndGroupToggles();
});
</script>
@endpush
