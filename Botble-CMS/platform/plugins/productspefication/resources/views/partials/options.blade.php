<x-core::table>
    <x-core::table.header>
        <x-core::table.header.cell>
            {{ trans('plugins/productspefication::specification_attributes.option_value') }}
        </x-core::table.header.cell>
        <x-core::table.header.cell />
    </x-core::table.header>

    <x-core::table.body id="options-table-body">
        @php
            $options = is_array($options) ? $options : json_decode($options, true) ?? [];
        @endphp

        @foreach($options as $option)
            <x-core::table.body.row>
                <x-core::table.body.cell>
                    <input
                        type="text"
                        class="form-control"
                        name="options[]"
                        value="{{ $option }}"
                        data-bb-toggle="option-value"
                        required
                    />
                </x-core::table.body.cell>
                <x-core::table.body.cell style="width: 7%">
                    <x-core::button
                        type="button"
                        :icon-only="true"
                        icon="ti ti-trash"
                        data-bb-toggle="remove-option"
                    />
                </x-core::table.body.cell>
            </x-core::table.body.row>
        @endforeach
    </x-core::table.body>
</x-core::table>

<script>
    $(function() {
        console.log('✅ Botble Options - Matching Model - Allow Remove Last Row!');

        const $optionsContainer = $('.specification-attribute-options');
        const $optionsBody = $('#options-table-body');

        // 1. TOGGLE TYPE - GIỐNG MẪU
        $(document).on('change', '.js-base-form select[name="type"]', (e) => {
            console.log('🔄 Type:', $(e.currentTarget).val());
            const $currentTarget = $(e.currentTarget);
            const $options = $currentTarget.closest('form').find('.specification-attribute-options');

            if ($currentTarget.val() === 'select' || $currentTarget.val() === 'radio') {
                $options.show();
                if ($optionsBody.find('input[name="options[]"]').length === 0) {
                    addOptionRow();
                }
            } else {
                $options.hide();
            }
        });

        // 2. ADD OPTION - GIỐNG MẪU
        $(document).on('click', '[data-bb-toggle="add-option"]', (e) => {
            e.preventDefault();
            console.log('➕ Add Option clicked!');
            const $currentTarget = $(e.currentTarget);
            const $table = $currentTarget.closest('.card').find('table');

            const $tr = $table.find('tr').last().clone();
            $tr.find('[data-bb-toggle="option-value"]').val('').prop('name', 'options[]');

            $table.append(`<x-core::table.body.row>
            <x-core::table.body.cell>
                <input
                    type="text"
                    class="form-control"
                    name="options[]"
                    data-bb-toggle="option-value"
                    required
                />
            </x-core::table.body.cell>
            <x-core::table.body.cell style="width: 7%">
                <x-core::button
                    type="button"
                    :icon-only="true"
                    icon="ti ti-trash"
                    data-bb-toggle="remove-option"
                />
            </x-core::table.body.cell>
        </x-core::table.body.row>`);
        });

        // 3. REMOVE OPTION - GIỐNG MẪU (CHO PHÉP XÓA DÒNG CUỐI)
        $(document).on('click', '[data-bb-toggle="remove-option"]', (e) => {
            e.preventDefault();
            console.log('🗑️ Remove clicked');
            const $currentTarget = $(e.currentTarget);
            const $tr = $currentTarget.closest('tr');

            $tr.remove(); // GIỐNG MẪU - CHO PHÉP XÓA DÒNG CUỐI
        });

        // Trigger ban đầu
        $('.js-base-form select[name="type"]').trigger('change');
    });
</script>
