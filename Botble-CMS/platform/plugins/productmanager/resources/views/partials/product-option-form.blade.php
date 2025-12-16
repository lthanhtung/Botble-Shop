    @php
        use Botble\Base\Facades\Assets;
        Assets::addScriptsDirectly('js/product-option.js');
    @endphp

    <div class="product-option-form-wrap">
        <div class="product-option-form-group">
            <div class="accordion" id="accordion-product-option">
                {{-- Hiển thị option cũ khi edit --}}
                @if (!empty($product) && $product->options->count())
                    @foreach ($product->options->unique('id') as $i => $option)
                        <div class="accordion-item mb-3" data-index="{{ $i }}"
                            data-product-option-index="{{ $i }}">
                            <input type="hidden" name="options[{{ $i }}][id]" value="{{ $option->id }}" />
                            <input type="hidden" class="option-order" name="options[{{ $i }}][order]"
                                value="{{ $i }}" />
                            <h2 class="accordion-header" id="product-option-{{ $i }}">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-product-option-{{ $i }}" aria-expanded="true"
                                    aria-controls="collapse-product-option-{{ $i }}">
                                    #{{ $i + 1 }} {{ $option->name ?: 'New Option' }}
                                </button>
                            </h2>
                            <div id="collapse-product-option-{{ $i }}"
                                class="accordion-collapse collapse show"
                                aria-labelledby="product-option-{{ $i }}">
                                <div class="accordion-body">
                                    <div class="row align-items-end">
                                        <!-- Name -->
                                        <div class="col-12 col-md-3 mb-3 mb-md-0">
                                            <label class="form-label">Option name</label>
                                            <input type="text" name="options[{{ $i }}][name]"
                                                class="form-control option-name" value="{{ $option->name }}"
                                                placeholder="Enter name">
                                        </div>

                                        <!-- Type -->
                                        <div class="col-12 col-md-3 mb-3 mb-md-0">
                                            <label class="form-label">Option type</label>
                                            <select name="options[{{ $i }}][type]"
                                                class="form-select option-type">
                                                <option value="N/A"
                                                    {{ $option->option_type == 'N/A' ? 'selected' : '' }}>Please select
                                                    option</option>
                                                {{-- <optgroup label="Text">
                                                    <option value="Field"
                                                        {{ $option->option_type == 'Field' ? 'selected' : '' }}>Field
                                                    </option>
                                                </optgroup> --}}
                                                <optgroup label="Select">
                                                    <option value="Dropdown"
                                                        {{ $option->option_type == 'Dropdown' ? 'selected' : '' }}>
                                                        Dropdown</option>
                                                    <option value="Checkbox"
                                                        {{ $option->option_type == 'Checkbox' ? 'selected' : '' }}>
                                                        Checkbox</option>
                                                    <option value="Radio"
                                                        {{ $option->option_type == 'Radio' ? 'selected' : '' }}>Radio
                                                    </option>
                                                </optgroup>
                                            </select>
                                        </div>

                                        <!-- Required -->
                                        <div class="col-12 col-md-3 mb-3 mb-md-0">
                                            <div class="mb-3">
                                                <label class="form-check">
                                                    <input type="checkbox"
                                                        name="options[{{ $i }}][is_required]"
                                                        class="form-check-input option-required" value="1"
                                                        {{ $option->required ? 'checked' : '' }}>
                                                    <span class="form-check-label">Is required?</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Remove -->
                                        <div class="col-12 col-md-3 text-md-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-option-btn"
                                                data-index="{{ $i }}">Remove</button>
                                        </div>
                                    </div>

                                    <!-- Product Option Values -->
                                    <div class="product-option-values mt-3"
                                        style="{{ in_array($option->option_type, ['Dropdown', 'Checkbox', 'Radio']) ? 'display:block;' : 'display:none;' }}">
                                        <x-core::table :striped="false" :hover="false"
                                            class="table-bordered setting-option table-vcenter mb-2">
                                            <x-core::table.header>
                                                <x-core::table.header.cell>#</x-core::table.header.cell>
                                                <x-core::table.header.cell>{{ __('Option label') }}</x-core::table.header.cell>
                                                <x-core::table.header.cell>{{ __('Price') }}</x-core::table.header.cell>
                                                <x-core::table.header.cell
                                                    colspan="2">{{ __('Price type') }}</x-core::table.header.cell>
                                            </x-core::table.header>
                                            <x-core::table.body class="option-sortable">
                                                @foreach ($option->values as $j => $val)
                                                    <x-core::table.body.row class="option-row"
                                                        data-index="{{ $j }}">
                                                        <x-core::table.body.cell class="text-center">
                                                            <x-core::icon name="ti ti-arrows-sort" />
                                                            <input type="hidden" class="option-value-order"
                                                                value="{{ $j }}"
                                                                name="options[{{ $i }}][values][{{ $j }}][order]">
                                                        </x-core::table.body.cell>
                                                        <x-core::table.body.cell>
                                                            <input type="hidden"
                                                                name="options[{{ $i }}][values][{{ $j }}][id]"
                                                                value="{{ $val->id }}">
                                                            <input class="form-control option-label"
                                                                name="options[{{ $i }}][values][{{ $j }}][option_value]"
                                                                type="text" value="{{ $val->value }}"
                                                                placeholder="{{ __('Option label...') }}">
                                                        </x-core::table.body.cell>
                                                        <x-core::table.body.cell>
                                                            <input class="form-control affect_price"
                                                                name="options[{{ $i }}][values][{{ $j }}][affect_price]"
                                                                type="number" value="{{ $val->affect_price }}"
                                                                placeholder="{{ __('Additional price') }}">
                                                        </x-core::table.body.cell>
                                                        <x-core::table.body.cell>
                                                            <select class="form-select affect_type"
                                                                name="options[{{ $i }}][values][{{ $j }}][affect_type]">
                                                                <option value="0"
                                                                    {{ $val->affect_type == 0 ? 'selected' : '' }}>
                                                                    {{ __('Fixed') }}</option>
                                                                <option value="1"
                                                                    {{ $val->affect_type == 1 ? 'selected' : '' }}>
                                                                    {{ __('Percent') }}</option>
                                                            </select>
                                                        </x-core::table.body.cell>
                                                        <x-core::table.body.cell style="width:50px;">
                                                            <x-core::button class="remove-row" icon="ti ti-trash"
                                                                :icon-only="true" />
                                                        </x-core::table.body.cell>
                                                    </x-core::table.body.row>
                                                @endforeach
                                            </x-core::table.body>
                                        </x-core::table>
                                        <x-core::button type="button"
                                            class="add-value-row mt-2">{{ __('Add new value') }}</x-core::button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- ✅ THÊM 3 NÚT TẠI ĐÂY --}}
            <div class="row mt-3">
                {{-- NÚT TRÁI: Add New Option --}}
                <div class="col col-12 col-md-4 mb-3 mb-md-0">
                    <x-core::button type="button" id="add-new-option" class="add-new-option">
                        {{ __('Add new option') }}
                    </x-core::button>
                </div>

                {{-- NÚT PHẢI: Global Option (NẾU CÓ $globalOptions) --}}
                @if (!empty($globalOptions))
                    <div class="col ms-auto ms-md-0 col-12 col-md-8">
                        <div class="d-flex gap-2 align-items-start justify-content-start justify-content-md-end">
                            {{-- ✅ DROPDOWN --}}
                            <x-core::form.select id="global-option" :options="[0 => trans('plugins/productmanager::product_option.select_global_option')] +
                                $globalOptions" class="form-select" />
                            {{-- ✅ BUTTON --}}
                            <x-core::button type="button" class="add-from-global-option">
                                {{ trans('plugins/productmanager::product_option.add_global_option') }}
                            </x-core::button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const accordion = document.getElementById('accordion-product-option');
            const addBtn = document.getElementById('add-new-option');

            // ✅ LẤY TẤT CẢ GLOBAL OPTIONS DATA - 1 LẦN!
            const globalOptions = {!! json_encode($globalOptions) !!};
            const allGlobalOptionsData = @json(\Botble\ProductManager\Models\ProductOption::with('values')->whereIn('id', array_keys($globalOptions))->get()->keyBy('id'));

            // ✅ GLOBAL BUTTON EVENT
            const globalBtn = document.querySelector('.add-from-global-option');
            if (globalBtn) {
                globalBtn.addEventListener('click', function() {
                    const selectedId = document.getElementById('global-option').value;
                    if (selectedId && selectedId != '0') {
                        const optionData = allGlobalOptionsData[selectedId];
                        if (optionData) {
                            addFromGlobalOptionDirectly(optionData);
                        }
                    } else {
                        alert('Please select a global option!');
                    }
                });
            }

            // ✅ ADD GLOBAL OPTION
            function addFromGlobalOptionDirectly(option) {
                const html = createGlobalOptionHtml(option, index);
                accordion.insertAdjacentHTML('beforeend', html);
                index++;
                updateIndexes();
                initSortable();
                document.getElementById('global-option').value = '0';
            }

            // ✅ HÀM TẠO HTML TỪ GLOBAL OPTION - ĐẦY ĐỦ!
            function createGlobalOptionHtml(option, index) {
                // Tạo HTML cho values
                let valuesHtml = '';
                if (option.values && option.values.length > 0) {
                    option.values.forEach((val, j) => {
                        const selectedFixed = val.affect_type == 0 ? 'selected' : '';
                        const selectedPercent = val.affect_type == 1 ? 'selected' : '';
                        valuesHtml += `
                    <tr class="option-row" data-index="${j}">
                        <td class="text-center">
                            <x-core::icon name="ti ti-arrows-sort" />
                            <input type="hidden" class="option-value-order" value="0" name="options[${index}][values][0][order]">
                        </td>

                        <td>
                            <input type="hidden" name="options[${index}][values][${j}][id]" value="${val.id}">
                            <input class="form-control option-label" name="options[${index}][values][${j}][option_value]" type="text" value="${val.value}" placeholder="Option label...">
                        </td>
                        <td>
                            <input class="form-control affect_price" name="options[${index}][values][${j}][affect_price]" type="number" value="${val.affect_price}" placeholder="Additional price">
                        </td>
                        <td>
                            <select class="form-select affect_type" name="options[${index}][values][${j}][affect_type]">
                                <option value="0" ${selectedFixed}>Fixed</option>
                                <option value="1" ${selectedPercent}>Percent</option>
                            </select>
                        </td>
                        <td style="width:50px;">
                            <button class="btn btn-default remove-row"><x-core::icon name="ti ti-trash" /></button>
                        </td>
                    </tr>
                `;
                    });
                } else {
                    // Default empty row
                    valuesHtml = `
                <tr class="option-row" data-index="0">
    <!--sẽ chỗ cần chỉnh-->
                    <td class="text-center">
                        <x-core::icon name="ti ti-arrows-sort" />
                        <input type="hidden" class="option-value-order" value="0" name="options[${index}][values][0][order]">
                    </td>
                    <td>
                        <input type="hidden" name="options[${index}][values][0][id]" value="">
                        <input class="form-control option-label" name="options[${index}][values][0][option_value]" type="text" placeholder="Option label...">
                    </td>
                    <td>
                        <input class="form-control affect_price" name="options[${index}][values][0][affect_price]" type="number" value="0" placeholder="Additional price">
                    </td>
                    <td>
                        <select class="form-select affect_type" name="options[${index}][values][0][affect_type]">
                            <option value="0">Fixed</option>
                            <option value="1">Percent</option>
                        </select>
                    </td>
                    <td style="width:50px;">
                        <button class="btn btn-default remove-row"><x-core::icon name="ti ti-trash" /></button>
                    </td>
                </tr>
            `;
                }

                const showValues = ['Dropdown', 'Checkbox', 'Radio'].includes(option.option_type) ? 'block' :
                    'none';
                const checkedRequired = option.required ? 'checked' : '';
                const selectedType = option.option_type == 'Dropdown' ? 'selected' :
                    option.option_type == 'Checkbox' ? 'selected' :
                    option.option_type == 'Radio' ? 'selected' : '';

                return `
            <div class="accordion-item mb-3" data-index="${index}" data-product-option-index="${index}">
                <input type="hidden" name="options[${index}][id]" value="${option.id}" />
                <input type="hidden" class="option-order" name="options[${index}][order]" value="${index}" />
                <h2 class="accordion-header" id="product-option-${index}">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-option-${index}" aria-expanded="true" aria-controls="collapse-product-option-${index}">
                        #${index + 1} ${option.name}
                    </button>
                </h2>
                <div id="collapse-product-option-${index}" class="accordion-collapse collapse show" aria-labelledby="product-option-${index}">
                    <div class="accordion-body">
                        <div class="row align-items-end">
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="form-label">Option name</label>
                                <input type="text" name="options[${index}][name]" class="form-control option-name" value="${option.name}" placeholder="Enter name">
                            </div>
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="form-label">Option type</label>
                                <select name="options[${index}][type]" class="form-select option-type">
                                    <option value="N/A">Please select option</option>

                                    <optgroup label="Select">
                                        <option value="Dropdown" ${option.option_type == 'Dropdown' ? 'selected' : ''}>Dropdown</option>
                                        <option value="Checkbox" ${option.option_type == 'Checkbox' ? 'selected' : ''}>Checkbox</option>
                                        <option value="Radio" ${option.option_type == 'Radio' ? 'selected' : ''}>Radio</option>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <div class="mb-3">
                                    <label class="form-check">
                                        <input type="checkbox" name="options[${index}][is_required]" class="form-check-input option-required" value="1" ${checkedRequired}>
                                        <span class="form-check-label">Is required?</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 text-md-end">
                                <button type="button" class="btn btn-danger btn-sm remove-option-btn" data-index="${index}">Remove</button>
                            </div>
                        </div>
                        <div class="product-option-values mt-3" style="display:${showValues};">
                            <table class="table table-bordered setting-option table-vcenter mb-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Option label</th>
                                        <th scope="col">Price</th>
                                        <th scope="col" colspan="2">Price type</th>
                                    </tr>
                                </thead>
                                <tbody class="option-sortable">${valuesHtml}</tbody>
                            </table>
                            <button type="button" class="btn add-value-row mt-2">{{ __('Add new value') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
            }


            // Hàm cập nhật lại chỉ số và tiêu đề của tất cả các accordion item
            function updateIndexes() {
                const items = accordion.querySelectorAll('.accordion-item');
                items.forEach((item, index) => {
                    item.setAttribute('data-index', index);
                    item.setAttribute('data-product-option-index', index);
                    item.querySelector('.option-order').value = index;
                    item.querySelector('.accordion-header').id = `product-option-${index}`;
                    item.querySelector('.accordion-button').setAttribute('data-bs-target',
                        `#collapse-product-option-${index}`);
                    item.querySelector('.accordion-collapse').id = `collapse-product-option-${index}`;
                    item.querySelector('.accordion-collapse').setAttribute('aria-labelledby',
                        `product-option-${index}`);
                    item.querySelector('.option-name').name = `options[${index}][name]`;
                    item.querySelector('.option-type').name = `options[${index}][type]`;
                    item.querySelector('.option-required').name = `options[${index}][is_required]`;
                    item.querySelector('.remove-option-btn').setAttribute('data-index', index);

                    // Cập nhật tiêu đề accordion
                    const name = item.querySelector('.option-name').value || 'New Option';
                    item.querySelector('.accordion-button').textContent = `#${index + 1} $product_sku`;

                    // Cập nhật các giá trị trong bảng option values
                    const rows = item.querySelectorAll('.option-row');
                    rows.forEach((row, rowIndex) => {
                        row.setAttribute('data-index', rowIndex);
                        row.querySelector('.option-value-order').value = rowIndex;
                        row.querySelector('.option-label').name =
                            `options[${index}][values][${rowIndex}][option_value]`;
                        row.querySelector('.affect_price').name =
                            `options[${index}][values][${rowIndex}][affect_price]`;
                        row.querySelector('.affect_type').name =
                            `options[${index}][values][${rowIndex}][affect_type]`;
                        row.querySelector('.option-value-order').name =
                            `options[${index}][values][${rowIndex}][order]`;
                        if (row.querySelector('input[name*="[id]"]')) {
                            row.querySelector('input[name*="[id]"]').name =
                                `options[${index}][values][${rowIndex}][id]`;
                        }
                    });
                });
                return items.length; // Trả về số lượng item hiện tại
            }

            // Khởi tạo index dựa trên số lượng accordion item hiện có
            let index = updateIndexes();

            function createOptionHtml(index) {
                return `
            <div class="accordion-item mb-3" data-index="${index}" data-product-option-index="${index}">
                <input type="hidden" name="options[${index}][id]" value="" />
                <input type="hidden" class="option-order" name="options[${index}][order]" value="${index}" />
                <h2 class="accordion-header" id="product-option-${index}">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-product-option-${index}" aria-expanded="true" aria-controls="collapse-product-option-${index}">
                        #${index + 1} New Option
                    </button>
                </h2>
                <div id="collapse-product-option-${index}" class="accordion-collapse collapse show" aria-labelledby="product-option-${index}">
                    <div class="accordion-body">
                        <div class="row align-items-end">
                            <!-- Name -->
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="form-label">Option name</label>
                                <input type="text" name="options[${index}][name]" class="form-control option-name" placeholder="Enter name">
                            </div>
                            <!-- Type -->
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="form-label">Option type</label>
                                <select name="options[${index}][type]" class="form-select option-type" aria-invalid="false">
                                    <option value="N/A">Please select option</option>

                                    <optgroup label="Select">
                                        <option value="Dropdown">Dropdown</option>
                                        <option value="Checkbox">Checkbox</option>
                                        <option value="Radio">Radio</option>
                                    </optgroup>
                                </select>
                            </div>
                            <!-- Required -->
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <div class="mb-3">
                                    <label class="form-label sr-only">Is required?</label>
                                    <label class="form-check">
                                        <input type="checkbox" name="options[${index}][is_required]" class="form-check-input option-required" value="1">
                                        <span class="form-check-label">Is required?</span>
                                    </label>
                                </div>
                            </div>
                            <!-- Remove -->
                            <div class="col-12 col-md-3 text-md-end">
                                <button type="button" class="btn btn-danger btn-sm remove-option-btn" data-index="${index}">Remove</button>
                            </div>
                        </div>
                        <!-- Product Option Values -->
                        <div class="product-option-values mt-3" style="display:none;">
                            <table class="table table-bordered setting-option table-vcenter mb-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ __('Option label') }}</th>
                                        <th scope="col">{{ __('Price') }}</th>
                                        <th scope="col" colspan="2">{{ __('Price type') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="option-sortable">
                                    <tr class="option-row" data-index="0">
                                        <td class="text-center">
                                            <x-core::icon name="ti ti-arrows-sort" />
                                            <input type="hidden" class="option-value-order" value="0" name="options[${index}][values][0][order]">
                                        </td>
                                        <td>
                                            <input type="hidden" name="options[${index}][values][0][id]" value="">
                                            <input class="form-control option-label" name="options[${index}][values][0][option_value]" type="text" placeholder="{{ __('Option label...') }}">
                                        </td>
                                        <td>
                                            <input class="form-control affect_price" name="options[${index}][values][0][affect_price]" type="number" placeholder="{{ __('Additional price') }}">
                                        </td>
                                        <td>
                                            <select class="form-select affect_type" name="options[${index}][values][0][affect_type]">
                                                <option value="0">{{ __('Fixed') }}</option>
                                                <option value="1">{{ __('Percent') }}</option>
                                            </select>
                                        </td>
                                        <td style="width:50px;">
                                            <button class="btn btn-default remove-row"><x-core::icon name="ti ti-trash" /></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <button type="button" class="btn add-value-row mt-2">{{ __('Add new value') }}</button>
                        </div>
                    </div>
                </div>
            </div>
            `;
            }

            // Thêm tùy chọn mới
            addBtn.addEventListener('click', function() {
                accordion.insertAdjacentHTML('beforeend', createOptionHtml(index));
                index++;
                updateIndexes(); // Cập nhật lại chỉ số sau khi thêm
                initSortable();
            });

            // Cập nhật tiêu đề khi thay đổi tên option
            accordion.addEventListener('input', function(e) {
                if (e.target.classList.contains('option-name')) {
                    const optionItem = e.target.closest('.accordion-item');
                    const index = optionItem.dataset.index;
                    const headerButton = optionItem.querySelector('.accordion-button');
                    headerButton.textContent = `#${parseInt(index) + 1} ${e.target.value || 'New Option'}`;
                }
            });

            // Toggle Product Option Values block khi đổi Type
            accordion.addEventListener('change', function(e) {
                if (e.target.classList.contains('option-type')) {
                    const optionItem = e.target.closest('.accordion-item');
                    const valuesBlock = optionItem.querySelector('.product-option-values');
                    const val = e.target.value;
                    const show = ['Dropdown', 'Checkbox', 'Radio'].includes(val);
                    valuesBlock.style.display = show ? 'block' : 'none';
                }
            });

            // Xóa tùy chọn
            accordion.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-option-btn')) {
                    e.target.closest('.accordion-item').remove();
                    updateIndexes(); // Cập nhật lại chỉ số sau khi xóa
                }
            });

            // Thêm giá trị mới
            accordion.addEventListener('click', function(e) {
                if (e.target.classList.contains('add-value-row')) {
                    const optionItem = e.target.closest('.accordion-item');
                    const tbody = optionItem.querySelector('tbody');
                    const rows = tbody.querySelectorAll('.option-row');
                    const lastIndex = rows.length;
                    const optionIndex = Array.from(accordion.children).indexOf(optionItem);

                    const newRow = `
                <tr class="option-row" data-index="${lastIndex}">
                    <td class="text-center">
                        <x-core::icon name="ti ti-arrows-sort" />
                        <input type="hidden" class="option-value-order" value="${lastIndex}" name="options[${optionIndex}][values][${lastIndex}][order]">
                    </td>
                    <td>
                        <input type="hidden" name="options[${optionIndex}][values][${lastIndex}][id]" value="">
                        <input class="form-control option-label" name="options[${optionIndex}][values][${lastIndex}][option_value]" type="text" placeholder="{{ __('Option label...') }}">
                    </td>
                    <td>
                        <input class="form-control affect_price" name="options[${optionIndex}][values][${lastIndex}][affect_price]" type="number" placeholder="{{ __('Additional price') }}">
                    </td>
                    <td>
                        <select class="form-select affect_type" name="options[${optionIndex}][values][${lastIndex}][affect_type]">
                            <option value="0">{{ __('Fixed') }}</option>
                            <option value="1">{{ __('Percent') }}</option>
                        </select>
                    </td>
                    <td style="width:50px;">
                        <button class="btn btn-default remove-row"><x-core::icon name="ti ti-trash" /></button>
                    </td>
                </tr>
                `;
                    tbody.insertAdjacentHTML('beforeend', newRow);
                    updateIndexes(); // Cập nhật lại chỉ số sau khi thêm giá trị
                }
            });

            // Xóa giá trị
            accordion.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row')) {
                    e.target.closest('.option-row').remove();
                    updateIndexes(); // Cập nhật lại chỉ số sau khi xóa giá trị
                }
            });

            // Kích hoạt kéo thả
            function initSortable() {
                $('.option-sortable').sortable({
                    handle: '.svg-icon-ti-ti-arrows-sort',
                    items: '.option-row',
                    stop: function() {
                        updateIndexes(); // Cập nhật lại chỉ số sau khi kéo thả
                    }
                });

                // $('#accordion-product-option').sortable({
                //     items: '.accordion-item',
                //     stop: function () {
                //         updateIndexes(); // Cập nhật lại chỉ số sau khi kéo thả
                //     }
                // });
            }

            // Khởi tạo sortable khi tải trang
            initSortable();
        });
    </script>
