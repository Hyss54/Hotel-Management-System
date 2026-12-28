@props([
    'name' => 'phone',
    'countryName' => null,
    'value' => null,
    'country' => null,
    'label' => null,
    'required' => false,
    'small' => false,
    'checkDuplicate' => false,
    'ignoreCustomerId' => null,
    'existingSelectId' => null,
    'id' => null,
])

@php
    $countries = \App\Support\PhoneHelper::countries();
    $countryFieldName = $countryName ?? ($name . '_country');
    $inputId = $id ?? ('phone_input_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $name));
    $countrySelectId = $inputId . '_country';

    $oldValue = old($name);
    $rawInitialValue = $oldValue !== null ? $oldValue : ($value ?? '');
    $detected = \App\Support\PhoneHelper::detectCountryFromNumber($value);

    $selectedCountry = old($countryFieldName, $country ?? $detected['country'] ?? \App\Support\PhoneHelper::DEFAULT_COUNTRY);
    if ($selectedCountry !== \App\Support\PhoneHelper::OTHER_COUNTRY && !isset($countries[$selectedCountry])) {
        $selectedCountry = \App\Support\PhoneHelper::DEFAULT_COUNTRY;
    }

    $displayValue = $oldValue !== null ? $oldValue : ($detected['local'] !== '' ? $detected['local'] : ($value ?? ''));
    if (strtoupper(trim((string) $displayValue)) === 'N/A') {
        $displayValue = '';
    }

    $activeCountryMeta = $countries[$selectedCountry] ?? null;
    $placeholder = $activeCountryMeta['placeholder'] ?? '+233 50 429 5350';
    $hint = $activeCountryMeta['hint'] ?? 'Full international number with + (10 to 15 digits)';
    $sizeClass = $small ? 'input-group-sm' : '';
@endphp

@if($label)
    <label for="{{ $inputId }}" class="form-label {{ $small ? 'text-muted small' : '' }}">
        {{ $label }}@if($required) *@endif
    </label>
@endif

<div class="phone-input-wrapper"
     data-phone-wrapper
     data-check-duplicate="{{ $checkDuplicate ? 'true' : 'false' }}"
     data-check-url="{{ $checkDuplicate ? route('customers.check-phone') : '' }}"
     data-ignore-customer-id="{{ $ignoreCustomerId ?? '' }}"
     data-existing-select-id="{{ $existingSelectId ?? '' }}">
    <div class="input-group {{ $sizeClass }} @error($name) is-invalid @enderror">
        <select name="{{ $countryFieldName }}"
                id="{{ $countrySelectId }}"
                class="form-select phone-country-select"
                style="max-width: {{ $small ? '138px' : '175px' }};"
                aria-label="Country code">
            @foreach($countries as $iso => $meta)
                <option value="{{ $iso }}"
                        data-dial="{{ $meta['dial_code'] }}"
                        data-placeholder="{{ $meta['placeholder'] }}"
                        data-hint="{{ $meta['hint'] }}"
                        {{ $selectedCountry === $iso ? 'selected' : '' }}>
                    {{ $meta['iso'] }} {{ $meta['dial_code'] }} — {{ $meta['name'] }}
                </option>
            @endforeach
            <option value="{{ \App\Support\PhoneHelper::OTHER_COUNTRY }}"
                    data-dial="+"
                    data-placeholder="+44 7700 900123"
                    data-hint="Full international number with + (10 to 15 digits)"
                    {{ $selectedCountry === \App\Support\PhoneHelper::OTHER_COUNTRY ? 'selected' : '' }}>
                Other (+)
            </option>
        </select>

        <input type="tel"
               name="{{ $name }}"
               id="{{ $inputId }}"
               class="form-control phone-number-input @error($name) is-invalid @enderror"
               value="{{ $displayValue }}"
               maxlength="25"
               placeholder="{{ $placeholder }}"
               autocomplete="tel"
               {{ $required ? 'required' : '' }}>
    </div>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <small class="text-muted d-block mt-1 phone-hint">
        <i class="fas fa-info-circle me-1"></i><span class="phone-hint-text">{{ $hint }}</span>
        <span class="phone-normalized-preview text-success fw-medium ms-1 d-none"></span>
    </small>

    @if($checkDuplicate)
        <div class="phone-duplicate-alert alert alert-warning py-2 px-3 mt-2 mb-0 small d-none" role="alert"></div>
    @endif
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function initPhoneWrapper(wrapper) {
                    const select = wrapper.querySelector('.phone-country-select');
                    const input = wrapper.querySelector('.phone-number-input');
                    const hintText = wrapper.querySelector('.phone-hint-text');
                    const previewEl = wrapper.querySelector('.phone-normalized-preview');
                    const duplicateAlert = wrapper.querySelector('.phone-duplicate-alert');
                    const shouldCheck = wrapper.dataset.checkDuplicate === 'true';
                    const checkUrl = wrapper.dataset.checkUrl || '';
                    const ignoreId = wrapper.dataset.ignoreCustomerId || '';
                    const existingSelectId = wrapper.dataset.existingSelectId || '';
                    let debounceTimer = null;

                    function escapeHtml(text) {
                        const div = document.createElement('div');
                        div.textContent = text == null ? '' : String(text);
                        return div.innerHTML;
                    }

                    function updateCountryMeta() {
                        const opt = select.options[select.selectedIndex];
                        if (!opt) return;
                        input.placeholder = opt.getAttribute('data-placeholder') || '';
                        if (hintText) {
                            hintText.textContent = opt.getAttribute('data-hint') || '';
                        }
                    }

                    function hideDuplicateAlert() {
                        if (!duplicateAlert) return;
                        duplicateAlert.classList.add('d-none');
                        duplicateAlert.innerHTML = '';
                    }

                    function showPreview(normalized) {
                        if (!previewEl) return;
                        if (normalized) {
                            previewEl.textContent = '• Stored as: ' + normalized;
                            previewEl.classList.remove('d-none');
                        } else {
                            previewEl.textContent = '';
                            previewEl.classList.add('d-none');
                        }
                    }

                    function runDuplicateCheck() {
                        if (!shouldCheck || !checkUrl) return;
                        const val = input.value.trim();
                        if (val.length < 7) {
                            hideDuplicateAlert();
                            showPreview('');
                            return;
                        }

                        const params = new URLSearchParams({
                            phone: val,
                            country: select.value || 'GH',
                        });
                        if (ignoreId) {
                            params.append('ignore_id', ignoreId);
                        }

                        fetch(checkUrl + '?' + params.toString(), {
                            headers: { 'Accept': 'application/json' },
                            credentials: 'same-origin',
                        })
                            .then(res => res.ok ? res.json() : null)
                            .then(data => {
                                if (!data) return;
                                showPreview(data.valid ? data.normalized : '');

                                if (data.exists && data.customer && duplicateAlert) {
                                    const c = data.customer;
                                    let actionHtml = '';

                                    if (existingSelectId) {
                                        actionHtml = `<button type="button" class="btn btn-sm btn-warning ms-2 use-existing-guest-btn" data-guest-id="${escapeHtml(c.id)}">
                                            <i class="fas fa-user-check me-1"></i>Use Existing Guest
                                        </button>`;
                                    } else if (c.url) {
                                        actionHtml = `<a href="${escapeHtml(c.url)}" class="btn btn-sm btn-warning ms-2">
                                            <i class="fas fa-external-link-alt me-1"></i>View Existing Profile
                                        </a>`;
                                    }

                                    duplicateAlert.innerHTML = `
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                            <div>
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                <strong>Existing guest found:</strong> ${escapeHtml(c.name)} (${escapeHtml(c.phone)})
                                            </div>
                                            ${actionHtml}
                                        </div>
                                    `;
                                    duplicateAlert.classList.remove('d-none');

                                    const useBtn = duplicateAlert.querySelector('.use-existing-guest-btn');
                                    if (useBtn) {
                                        useBtn.addEventListener('click', function () {
                                            const existingRadio = document.getElementById('type_existing');
                                            const guestSelect = document.getElementById(existingSelectId);
                                            if (existingRadio) {
                                                existingRadio.checked = true;
                                                existingRadio.dispatchEvent(new Event('change', { bubbles: true }));
                                            }
                                            if (guestSelect) {
                                                guestSelect.value = this.dataset.guestId;
                                                guestSelect.dispatchEvent(new Event('change', { bubbles: true }));
                                                guestSelect.focus();
                                            }
                                        });
                                    }
                                } else {
                                    hideDuplicateAlert();
                                }
                            })
                            .catch(() => {
                                // Keep form usable if offline/network hiccup
                            });
                    }

                    function scheduleCheck() {
                        if (debounceTimer) clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(runDuplicateCheck, 300);
                    }

                    select.addEventListener('change', function () {
                        updateCountryMeta();
                        scheduleCheck();
                    });

                    input.addEventListener('input', scheduleCheck);
                    input.addEventListener('blur', runDuplicateCheck);

                    updateCountryMeta();
                    if (input.value.trim().length >= 7) {
                        scheduleCheck();
                    }
                }

                document.querySelectorAll('[data-phone-wrapper]').forEach(initPhoneWrapper);
            });
        </script>
    @endpush
@endonce
