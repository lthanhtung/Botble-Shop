<div class="form-label">
    <label>{{ __('Product Specifications') }}</label>
</div>
<table class="table table-bordered" id="specifications-table">
    <thead>
    <tr>
        <th>Specification</th>
        <th>Value</th>
        <th width="50">#</th>
    </tr>
    </thead>
    <tbody>
    @if(!empty($values))
        @foreach($values as $specId => $val)
            @php
                $attribute = $specifications->firstWhere('id', $specId);
                $isSelect = $attribute ? $attribute->type === 'select' : false;
                $options = $attribute ? $attribute->options : [];
            @endphp
            <tr>
                <td>
                    <select name="specifications[{{ $loop->index }}][id]" class="form-control spec-select">
                        @foreach($specifications as $specification)
                            <option value="{{ $specification->id }}" {{ $specification->id == $specId ? 'selected' : '' }}
                            data-type="{{ $specification->type }}"
                                    data-options="{{ json_encode($specification->options) }}">
                                {{ $specification->name }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    @if($isSelect)
                        <select name="specifications[{{ $loop->index }}][value]" class="form-control spec-value">
                            <option value="" {{ !$val ? 'selected' : '' }}>Select an option</option>
                            @foreach($options as $option)
                                <option value="{{ $option }}" {{ $val == $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" name="specifications[{{ $loop->index }}][value]" class="form-control spec-value" value="{{ $val }}" placeholder="Enter value">
                    @endif
                </td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
            </tr>
        @endforeach
    @endif
    </tbody>
</table>

<div class="row mt-3">
    <div class="col col-12 col-md-4 mb-3 mb-md-0">
        <x-core::button type="button" id="add-specification" class="add-specification btn-primary">
            + {{ __('Add Specification') }}
        </x-core::button>
    </div>

    @if(!empty($globalGroups))
        <div class="col ms-auto ms-md-0 col-12 col-md-8">
            <div class="d-flex gap-2 align-items-start justify-content-start justify-content-md-end">
                <x-core::form.select
                    id="global-group"
                    :options="[0 => __('Select Group')] + $globalGroups"
                    class="form-select"
                />
                <x-core::button type="button" id="add-from-global-group" class="add-from-global-group btn-success">
                    + {{ __('Add from Group') }}
                </x-core::button>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableBody = document.querySelector('#specifications-table tbody');
        const addBtn = document.getElementById('add-specification');
        let rowIndex = {{ !empty($values) ? count($values) : 0 }};
        const totalSpecifications = {{ count($specifications) }};
        const specificationsData = @json($specifications->keyBy('id'));

        tableBody.querySelectorAll('select').forEach(s => s.classList.add('spec-select'));

        function getUsedValues(excludeSelect = null) {
            return Array.from(tableBody.querySelectorAll('select.spec-select'))
                .filter(s => s !== excludeSelect)
                .map(s => s.value)
                .filter(v => v !== undefined && v !== null && v !== '');
        }

        function updateDisabledOptions() {
            const used = getUsedValues(null);
            tableBody.querySelectorAll('select.spec-select').forEach(select => {
                Array.from(select.options).forEach(option => {
                    if (used.includes(option.value) && option.value !== select.value) {
                        option.disabled = true;
                    } else {
                        option.disabled = false;
                    }
                });
            });
            updateAddButtonState();
        }

        function selectFirstAvailableFor(selectElement) {
            const used = getUsedValues(selectElement);
            let firstAvailable = null;
            Array.from(selectElement.options).forEach(opt => {
                opt.disabled = used.includes(opt.value);
                if (!opt.disabled && firstAvailable === null) {
                    firstAvailable = opt;
                }
            });
            if (firstAvailable) {
                selectElement.value = firstAvailable.value;
            }
        }

        function updateAddButtonState() {
            const usedCount = getUsedValues(null).length;
            addBtn.disabled = (usedCount >= totalSpecifications);
            addBtn.classList.toggle('disabled', usedCount >= totalSpecifications);
        }

        function getSelectOptionsHtml() {
            let html = '';
            @foreach($specifications as $specification)
                html += `<option value="{{ $specification->id }}"
                            data-type="{{ $specification->type }}"
                            data-options='{{ json_encode($specification->options) }}'>
                        {{ $specification->name }}
            </option>`;
            @endforeach
                return html;
        }

        addBtn.addEventListener('click', function () {
            if (addBtn.disabled) return;

            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <select name="specifications[${rowIndex}][id]" class="form-control spec-select">
                        ${getSelectOptionsHtml()}
                    </select>
                </td>
                <td>
                    <div class="spec-value-container"></div>
                </td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
            `;
            tableBody.appendChild(newRow);

            const newSelect = newRow.querySelector('select.spec-select');
            selectFirstAvailableFor(newSelect);
            updateValueField(newRow, newSelect);
            updateDisabledOptions();
            rowIndex++;
        });

        function updateValueField(row, selectElement) {
            const container = row.querySelector('.spec-value-container');
            const specId = selectElement.value;
            const option = selectElement.selectedOptions[0];
            const specType = option ? option.dataset.type : 'text';
            const options = JSON.parse(option ? option.dataset.options : '[]');
            const currentIndex = Array.from(tableBody.querySelectorAll('tr')).indexOf(row);

            if (specType === 'select') {
                let optionsHtml = `<select name="specifications[${currentIndex}][value]" class="form-control spec-value" required>`;
                optionsHtml += '<option value="">Select an option</option>';
                options.forEach(optionValue => {
                    optionsHtml += `<option value="${optionValue}">${optionValue}</option>`;
                });
                optionsHtml += '</select>';
                container.innerHTML = optionsHtml;
            } else {
                container.innerHTML = `<input type="text" name="specifications[${currentIndex}][value]" class="form-control spec-value" placeholder="Enter value (e.g., 1280 × 720)">`;
            }
        }

        tableBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('spec-select')) {
                const row = e.target.closest('tr');
                updateValueField(row, e.target);
                updateDisabledOptions();
            }
        });

        tableBody.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('tr').remove();
                updateDisabledOptions();
            }
        });

        updateDisabledOptions();

        // ✅ FIX: ĐÚNG CLASS NAME & NAMESPACE
        const addGroupBtn = document.getElementById('add-from-global-group');
        if (addGroupBtn) {
            addGroupBtn.addEventListener('click', function () {
                const selectedGroupId = document.getElementById('global-group').value;
                if (selectedGroupId && selectedGroupId !== '0') {
                    // ✅ FIX: ĐÚNG PATH - productspefication (không phải ProductSpecification)
                    const allGroupsData = @json(\Botble\Productspefication\Models\SpecificationGroups::with('attributes')->where('status', 'published')->get()->keyBy('id'));
                    const groupAttrs = allGroupsData[selectedGroupId]?.attributes || [];

                    if (groupAttrs.length > 0) {
                        let addedCount = 0;
                        groupAttrs.forEach(attr => {
                            if (addSpecificationRowFromGroup(attr)) {
                                addedCount++;
                            }
                        });

                        if (addedCount > 0) {
                            document.getElementById('global-group').value = '0';
                            updateDisabledOptions();
                        } else {
                            alert('All attributes from this group are already added!');
                        }
                    } else {
                        alert('No attributes in this group!');
                    }
                } else {
                    alert('Please select a group!');
                }
            });
        }

        function addSpecificationRowFromGroup(attr) {
            const attrId = attr.id;
            if (getUsedValues().includes(attrId.toString())) {
                return false;
            }

            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <select name="specifications[${rowIndex}][id]" class="form-control spec-select">
                        ${getSelectOptionsHtml()}
                    </select>
                </td>
                <td>
                    <div class="spec-value-container"></div>
                </td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
            `;
            tableBody.appendChild(newRow);

            const newSelect = newRow.querySelector('select.spec-select');
            newSelect.value = attrId;
            updateValueField(newRow, newSelect);
            rowIndex++;
            return true;
        }
    });
</script>
