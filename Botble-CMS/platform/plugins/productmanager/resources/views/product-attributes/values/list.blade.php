<x-core::custom-template id="product_value_template">
    <x-core::table.body.row data-id="__id__">
        <x-core::table.body.cell>
                <input type="text" name="value_name[]" class="form-control" value="__value__">
        </x-core::table.body.cell>
        <x-core::table.body.cell width="5%">
            <a href="javascript:void(0)" class="remove-item text-danger">
                <x-core::icon name="ti ti-trash" />
            </a>
        </x-core::table.body.cell>
    </x-core::table.body.row>
</x-core::custom-template>

<x-core::table class="values-container text-center">
    <x-core::table.header>
{{--        <x-core::table.header.cell>Tên giá trị</x-core::table.header.cell>--}}
        <x-core::table.header.cell>Value name</x-core::table.header.cell>
{{--        <x-core::table.header.cell width="5%">Xóa</x-core::table.header.cell>--}}
        <x-core::table.header.cell width="5%">delete</x-core::table.header.cell>
    </x-core::table.header>

    <x-core::table.body class="values-list">
        @foreach ($attributeValues as $value)
            <x-core::table.body.row data-id="{{ $value->id }}">
                <x-core::table.body.cell>
                    <input type="text" name="value_name[]" class="form-control" value="{{ $value->value }}">
                </x-core::table.body.cell>
                <x-core::table.body.cell width="5%">
                    <a href="javascript:void(0)" class="remove-item text-danger">
                        <x-core::icon name="ti ti-trash" />
                    </a>
                </x-core::table.body.cell>
            </x-core::table.body.row>
        @endforeach
    </x-core::table.body>
</x-core::table>
