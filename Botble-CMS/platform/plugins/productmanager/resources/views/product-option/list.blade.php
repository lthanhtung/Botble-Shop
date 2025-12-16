@php
    use Botble\Base\Facades\Assets;use Botble\Language\Facades\Language;

    Assets::addScriptsDirectly('https://code.jquery.com/ui/1.13.2/jquery-ui.min.js');


    $values = $values ?? collect();
    $value = count($values) ? $values[0] ?? [] : [];
    $isDefaultLanguage = !defined('LANGUAGE_ADVANCED_MODULE_SCREEN_NAME')
        || !request()->input('ref_lang')
        || request()->input('ref_lang') == Language::getDefaultLocaleCode();
@endphp

{{-- Khối danh sách option --}}
<div
    class="col-md-12 option-setting-tab"
    id="option-setting-multiple"
    style="display: none" {{-- Mặc định ẩn, chỉ show khi Type = Select --}}
>
    <x-core::table :striped="false" :hover="false" class="table-bordered setting-option table-vcenter">
        <x-core::table.header>
            <x-core::table.header.cell>#</x-core::table.header.cell>
            <x-core::table.header.cell>{{ __('Option label') }}</x-core::table.header.cell>
            <x-core::table.header.cell>{{ __('Price') }}</x-core::table.header.cell>
            <x-core::table.header.cell colspan="2">{{ __('Price type') }}</x-core::table.header.cell>
        </x-core::table.header>

        <x-core::table.body class="option-sortable">
            @if ($values->count())
                @foreach ($values as $key => $value)
                    <x-core::table.body.row class="option-row ui-state-default" data-index="{{ $key }}">
                        <input type="hidden" name="options[{{ $key }}][id]" value="{{ $value->id }}">
                        <input type="hidden" name="options[{{ $key }}][order]" value="{{ $value->order ?? $key }}">

                        <x-core::table.body.cell class="text-center">
                            <x-core::icon name="ti ti-arrows-sort"/>
                        </x-core::table.body.cell>

                        <x-core::table.body.cell>
                            <input
                                class="form-control option-label"
                                name="options[{{ $key }}][option_value]"
                                type="text"
                                value="{{ $value->option_value ?? $value->value }}"
                                placeholder="{{ __('Option label...') }}"
                            />
                        </x-core::table.body.cell>

                        <x-core::table.body.cell>
                            <input
                                class="form-control affect_price"
                                name="options[{{ $key }}][affect_price]"
                                type="number"
                                value="{{ $value->affect_price }}"
                                placeholder="{{ __('Additional price') }}"
                            />
                        </x-core::table.body.cell>

                        <x-core::table.body.cell>
                            <select
                                class="form-select affect_type"
                                name="options[{{ $key }}][affect_type]"
                            >
                                <option value="0" {{ $value->affect_type == 0 ? 'selected' : '' }}>
                                    {{ __('Fixed') }}
                                </option>
                                <option value="1" {{ $value->affect_type == 1 ? 'selected' : '' }}>
                                    {{ __('Percent') }}
                                </option>
                            </select>
                        </x-core::table.body.cell>

                        <x-core::table.body.cell style="width: 50px">
                            <x-core::button
                                class="remove-row"
                                data-index="{{ $key }}"
                                icon="ti ti-trash"
                                :icon-only="true"
                            />
                        </x-core::table.body.cell>
                    </x-core::table.body.row>
                @endforeach
            @else
                <x-core::table.body.row class="option-row" data-index="0">
                    <x-core::table.body.cell class="text-center">
                        <x-core::icon name="ti ti-arrows-sort"/>
                    </x-core::table.body.cell>

                    <x-core::table.body.cell>
                        <input
                            class="form-control option-label"
                            name="options[0][option_value]"
                            type="text"
                            value=""
                            placeholder="{{ __('Option label...') }}"
                        />
                    </x-core::table.body.cell>

                    <x-core::table.body.cell>
                        <input
                            class="form-control affect_price"
                            name="options[0][affect_price]"
                            type="number"
                            value=""
                            placeholder="{{ __('Additional price') }}"
                        />
                    </x-core::table.body.cell>

                    <x-core::table.body.cell>
                        <select
                            class="form-select affect_type"
                            name="options[0][affect_type]"
                        >
                            <option value="0">{{ __('Fixed') }}</option>
                            <option value="1">{{ __('Percent') }}</option>
                        </select>
                    </x-core::table.body.cell>

                    <x-core::table.body.cell style="width: 50px">
                        <x-core::button
                            class="remove-row"
                            data-index="0"
                            icon="ti ti-trash"
                            :icon-only="true"
                        />
                    </x-core::table.body.cell>
                </x-core::table.body.row>
            @endif
        </x-core::table.body>
    </x-core::table>

    <x-core::button
        type="button"
        class="add-new-row mt-3"
        id="add-new-row"
    >
        {{ __('Add new option') }}
    </x-core::button>
</div>

{{-- Thông báo khi chưa chọn loại --}}
<div class="empty text-muted mt-2">
    {{ __('Please choose an option type (Dropdown / Checkbox / Radio) to manage values.') }}
</div>

{{-- Script xử lý --}}
@push('footer')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.querySelector('#option-setting-multiple');
            const addBtn = document.querySelector('#add-new-row');
            const typeSelect = document.querySelector('.option-select');
            const emptyMessage = document.querySelector('.empty');

            function toggleOptionTable() {
                if (!typeSelect) return;
                const val = typeSelect.value;
                const showTable = ['Dropdown', 'Checkbox', 'Radio'].includes(val);
                // Ẩn/hiện bảng tùy chọn
                wrapper.style.display = showTable ? 'block' : 'none';
                // if (emptyMessage) emptyMessage.style.display = showTable ? 'none' : 'block';

                // Ẩn/hiện dòng thông báo
                if (emptyMessage) {
                    if (val === 'Field') {
                        emptyMessage.style.display = 'none'
                    } else {
                        emptyMessage.style.display = showTable ? 'none' : 'block';
                    }
                }

            }

            if (typeSelect) {
                typeSelect.addEventListener('change', toggleOptionTable);
                toggleOptionTable();
            }

            // Thêm dòng mới
            if (addBtn) {
                addBtn.addEventListener('click', () => {
                    const rows = wrapper.querySelectorAll('.option-row');
                    if (!rows.length) return; // an toàn, nhưng với phương án A rows luôn >= 1

                    const lastIndex = parseInt(rows[rows.length - 1].dataset.index) + 1 || 0;
                    const newRow = rows[0].cloneNode(true);
                    newRow.dataset.index = lastIndex;

                    // Cập nhật tên input/select và xóa giá trị (giữ hidden id rỗng nếu cần)
                    newRow.querySelectorAll('input, select').forEach(input => {
                        // thay index số trong name sang lastIndex
                        if (input.name) {
                            input.name = input.name.replace(/\[\d+\]/, '[' + lastIndex + ']');
                        }
                        // nếu là hidden id thì để rỗng
                        if (input.type === 'hidden') {
                            // riêng hidden order để đặt = lastIndex
                            if (input.name && input.name.includes('[order]')) {
                                input.value = lastIndex;
                            } else {
                                input.value = '';
                            }
                        } else {
                            // xóa giá trị các control hiển thị
                            if (input.tagName.toLowerCase() === 'select') {
                                input.selectedIndex = 0;
                            } else {
                                input.value = '';
                            }
                        }
                    });

                    // append vào tbody
                    const tbody = wrapper.querySelector('tbody') || wrapper.querySelector('.option-sortable');
                    tbody.appendChild(newRow);
                });
            }

            // Xóa dòng: nếu còn 1 row thì reset (clear) các input, không remove hoàn toàn
            wrapper.addEventListener('click', function (e) {
                const btn = e.target.closest('.remove-row');
                if (!btn) return;

                const rows = wrapper.querySelectorAll('.option-row');
                const row = btn.closest('.option-row');

                if (!row) return;

                if (rows.length <= 1) {
                    // nếu chỉ còn 1 dòng, clear các input trong dòng đó
                    row.querySelectorAll('input, select').forEach(input => {
                        if (input.type === 'hidden') {
                            // giữ order = 0 hoặc rỗng tuỳ bạn, ở đây đặt = 0
                            if (input.name && input.name.includes('[order]')) {
                                input.value = 0;
                            } else {
                                input.value = '';
                            }
                        } else {
                            if (input.tagName.toLowerCase() === 'select') {
                                input.selectedIndex = 0;
                            } else {
                                input.value = '';
                            }
                        }
                    });
                } else {
                    // nếu nhiều hơn 1 dòng, remove bình thường
                    row.remove();

                    // optional: reindex lại dataset.index của các hàng còn lại (nếu cần)
                    const remaining = wrapper.querySelectorAll('.option-row');
                    remaining.forEach((r, idx) => {
                        r.dataset.index = idx;
                        r.querySelectorAll('input, select').forEach(input => {
                            if (input.name) {
                                input.name = input.name.replace(/\[\d+\]/, '[' + idx + ']');
                            }
                        });
                    });
                }
            });
        });
        // Kích hoạt sắp xếp bằng kéo thả
        if (typeof $ !== 'undefined' && $.fn.sortable) {
            $('.option-sortable').sortable({
                handle: '.svg-icon-ti-ti-arrows-sort', // hoặc '.ti-arrows-sort' nếu icon đó có class này
                placeholder: 'sortable-placeholder',
                update: function (event, ui) {
                    // Cập nhật lại thứ tự (order)
                    $('.option-sortable .option-row').each(function (index) {
                        $(this).find('input[name$="[order]"]').val(index);
                        $(this).attr('data-index', index);
                    });
                }
            });
        } else {
            console.warn('⚠️ jQuery UI Sortable chưa được nạp!');
        }
    </script>
@endpush
