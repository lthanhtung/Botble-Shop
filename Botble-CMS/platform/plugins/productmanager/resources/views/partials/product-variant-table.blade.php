<div id="variants-wrapper">
    @foreach ($product->variants ?? [] as $i => $variant)
        <div class="variant-item border p-3 mb-3">
            {{-- Basic info --}}
            <div class="mb-3">
                {{-- Hàng 1: Chỉ có Name --}}
                <div class="row mb-2">
                    <div class="col-md-12">
                        <label>Name</label>
                        {!! Form::text("variants[{$i}][name]", old("variants.{$i}.name", $variant->name), [
                            'class' => 'form-control',
                            'placeholder' => 'Name',
                        ]) !!}
                    </div>
                </div>

                {{-- Hàng 2: SKU, Price, Stock, Thumbnail --}}
                <div class="row">
                    <div class="col-md-3">
                        <label>SKU</label>
                        {!! Form::text("variants[{$i}][sku]", old("variants.{$i}.sku", $variant->sku), [
                            'class' => 'form-control',
                            'placeholder' => 'SKU',
                            'readonly' => true
                        ]) !!}
                    </div>
                    <div class="col-md-3">
                        <label>Price</label>
                        {!! Form::number("variants[{$i}][price]", old("variants.{$i}.price", $variant->price), [
                            'class' => 'form-control',
                            'step' => 0.01,
                            'placeholder' => 'Price',
                        ]) !!}
                    </div>
                    <div class="col-md-3">
                        <label>Stock</label>
                        {!! Form::number(
                            "variants[{$i}][stock_quantity]",
                            old("variants.{$i}.stock_quantity", $variant->stock_quantity),
                            ['class' => 'form-control', 'step' => 1, 'placeholder' => 'Stock'],
                        ) !!}
                    </div>
                    <div class="col-md-3">
                        <label>Thumbnail</label>
                        {!! Form::mediaImage(
                            "variants[{$i}][thumbnail]",
                            old("variants.{$i}.thumbnail", $variant->thumbnail ? str_replace('storage/', '', $variant->thumbnail) : null),
                        ) !!}
                    </div>
                </div>
            </div>

            {{-- Variant Attributes table --}}
            <div class="variant-attributes mb-2">
                <div class="d-flex justify-content-between mb-1">
                    <label>Variant Attributes</label>
                    <div>
                        <button type="button" class="btn btn-sm btn-secondary add-attribute-col"
                                data-index="{{ $i }}">Add Column</button>
                    </div>
                </div>

                @php
                    // Lấy variant values theo thứ tự id (tương tự thứ tự lưu)
                    $vv = $variant->values->sortBy('id')->values();

                    // Tạo danh sách attribute_id theo thứ tự xuất hiện (dùng làm các cột header)
                    $orderedAttrIds = [];
                    foreach ($vv as $vval) {
                        $aid = optional(optional($vval->attributeValue)->attribute)->id;
                        if ($aid && !in_array($aid, $orderedAttrIds)) {
                            $orderedAttrIds[] = $aid;
                        }
                    }

                    // Nếu không có attribute nào (mới), mặc định 1 cột rỗng để UI vẫn hiển thị
                    if (empty($orderedAttrIds)) {
                        $orderedAttrIds = [null];
                    }

                    $colCount = count($orderedAttrIds);

                    // Lấy mảng id của attribute_value theo thứ tự lưu -> group thành rows
                    $flatValueIds = $vv->pluck('attribute_value_id')->all();
                    $rows = array_chunk($flatValueIds, $colCount);

                    // Nếu hàng cuối cùng chưa đủ cột, pad null để tránh lỗi index
                    foreach ($rows as &$r) {
                        if (count($r) < $colCount) {
                            $r = array_pad($r, $colCount, null);
                        }
                    }
                    unset($r);
                @endphp

                <table class="table table-bordered mb-2" id="attributes-table-{{ $i }}">
                    <thead>
                    <tr>
                        @foreach ($orderedAttrIds as $colIdx => $attrId)
                            <th class="attribute-col-header">
                                <select class="form-control attribute-header" data-index="{{ $i }}"
                                        data-col="{{ $colIdx }}"
                                        name="variants[{{ $i }}][attribute_headers][{{ $colIdx }}]">
                                    <option value="">-- Select attribute --</option>
                                    @foreach ($attributes as $a)
                                        <option value="{{ $a->id }}" @selected($a->id == $attrId)>
                                            {{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                        @endforeach
                    </tr>
                    </thead>

                    <tbody>
                    @if (!empty($rows))
                        @foreach ($rows as $rowIndex => $row)
                            <tr class="attribute-row">
                                @foreach ($row as $colIndex => $valueId)
                                    <td>
                                        @php
                                            $attrId = $orderedAttrIds[$colIndex] ?? null;
                                            $valuesOptions = $attrId
                                                ? \Botble\ProductManager\Models\ProductAttributeValue::where(
                                                    'attribute_id',
                                                    $attrId,
                                                )->get()
                                                : collect();
                                        @endphp

                                        <select
                                            name="variants[{{ $i }}][attributes][{{ $rowIndex }}][{{ $colIndex }}]"
                                            class="form-control attribute-value-select">
                                            <option value="">-- Select value --</option>
                                            @foreach ($valuesOptions as $val)
                                                <option value="{{ $val->id }}" @selected($val->id == $valueId)>
                                                    {{ $val->value }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @else
                        {{-- Fallback: 1 empty row --}}
                        <tr class="attribute-row">
                            <td>
                                <select name="variants[{{ $i }}][attributes][0][0]"
                                        class="form-control attribute-value-select">
                                    <option value="">-- Select value --</option>
                                </select>
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>

            {{-- Status + Remove variant --}}
            <div class="row mb-2">
                <div class="col-md-2">
                    <label>Status</label>
                    {!! Form::customSelect(
                        "variants[{$i}][status]",
                        ['1' => 'Active', '0' => 'Inactive'],
                        old("variants.{$i}.status", $variant->status),
                    ) !!}
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger remove-variant">Remove</button>
                </div>
            </div>
        </div>
    @endforeach
</div>
<button type="button" class="btn btn-primary mb-3" id="add-variant">Add Variant</button>
<button type="button" class="btn btn-success mb-3" id="generate-variants">Generate Variants</button>

{{-- Variant template --}}
<div id="variant-template" style="display:none;">
    <div class="variant-item border p-3 mb-3">
    <div class="mb-3">
            {{-- Hàng 1: Chỉ có Name --}}
            <div class="row mb-2">
                <div class="col-md-12">
                    <label>Name</label>
                    {!! Form::text('variants[__INDEX__][name]', null, ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                </div>
            </div>

            {{-- Hàng 2: SKU, Price, Stock, Thumbnail --}}
            <div class="row">
                <div class="col-md-3">
                    <label>SKU</label>
                    {!! Form::text('variants[__INDEX__][sku]', null, ['class' => 'form-control', 'placeholder' => 'SKU', 'readonly' => true]) !!}
                </div>
                <div class="col-md-3">
                    <label>Price</label>
                    {!! Form::number('variants[__INDEX__][price]', null, [
                        'class' => 'form-control',
                        'step' => 0.01,
                        'placeholder' => 'Price',
                    ]) !!}
                </div>
                <div class="col-md-3">
                    <label>Stock</label>
                    {!! Form::number('variants[__INDEX__][stock_quantity]', null, [
                        'class' => 'form-control',
                        'step' => 1,
                        'placeholder' => 'Stock',
                    ]) !!}
                </div>
                <div class="col-md-3">
                    <label>Thumbnail</label>
                    <div class="thumbnail-wrapper">
                        {!! Form::hidden('variants[__INDEX__][thumbnail]', null, ['class' => 'thumbnail-input']) !!}
                        <img src="" class="img-thumbnail thumbnail-preview d-none"
                             style="max-width: 150px; margin-top: 5px;">
                        <button type="button" class="btn btn-sm btn-secondary mt-1 choose-from-gallery"
                                data-input="variants[__INDEX__][thumbnail]">
                            Select from product images
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="variant-attributes mb-2">
            <div class="d-flex justify-content-between mb-1">
                <label>Variant Attributes</label>
                <div>
                    <button type="button" class="btn btn-sm btn-secondary add-attribute-col" data-index="__INDEX__">Add
                        Column</button>
                </div>
            </div>
            <table class="table table-bordered mb-2" id="attributes-table-__INDEX__">
                <thead>
                <tr>
                    <th class="attribute-col-header">
                        <select class="form-control attribute-header" data-index="__INDEX__" data-col="0">
                            <option value="">-- Select attribute --</option>
                            @foreach ($attributes as $a)
                                <option value="{{ $a->id }}">{{ $a->name }}</option>
                            @endforeach
                        </select>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr class="attribute-row">
                    <td>
                        <select name="variants[__INDEX__][attributes][0][0]"
                                class="form-control attribute-value-select">
                            <option value="">-- Select value --</option>
                        </select>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="row mb-2">
            <div class="col-md-2">
                <label>Status</label>
                {!! Form::customSelect('variants[__INDEX__][status]', ['1' => 'Active', '0' => 'Inactive'], 1) !!}
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger remove-variant">Remove</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal chọn ảnh sản phẩm --}}
<div class="modal fade" id="productImagesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select product image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="product-images-list">
                    <!-- Danh sách ảnh sẽ được cập nhật bằng JavaScript -->
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal cho Generate Variants --}}
<div class="modal fade" id="generateVariantsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Variants</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Select attributes and values to generate variants. The variants will be created based on the Cartesian combination of the selected values.</p>
                <div id="attributes-selection">
                    @foreach ($attributes as $attr)
                        <div class="mb-3" data-attr-id="{{ $attr->id }}">
                            <h6>{{ $attr->name }}</h6>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" class="form-check-input select-all-values" data-attr-id="{{ $attr->id }}">
                                <label class="form-check-label">Select all</label>
                            </div>
                            @foreach ($attr->values as $val)
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" class="form-check-input attr-value-checkbox" data-attr-id="{{ $attr->id }}" value="{{ $val->id }}">
                                    <label class="form-check-label">{{ $val->value }}</label>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="do-generate-variants">Generate variants</button>
            </div>
        </div>
    </div>
</div>

{{-- Lưu danh sách ảnh từ product để khởi tạo ban đầu --}}
<div id="product-images-data" style="display:none;">
    @foreach ($product->images ?? [] as $img)
        <span data-url="{{ asset($img->image_url) }}" data-raw-url="{{ $img->image_url }}"></span>
    @endforeach
</div>

<script>
    let variantIndex = {{ count($product->variants ?? []) }};
    let attributesData = @json(
        $attributes->mapWithKeys(function ($a) {
            return [$a->id => $a->values->pluck('value', 'id')];
        })
    );
    let attrIdToName = @json($attributes->pluck('name', 'id'));
    const baseUrl = '{{ asset('') }}';

    // --- Update remove buttons ---
    function updateRemoveButtons() {
        const variants = document.querySelectorAll('.variant-item');
        variants.forEach(v => {
            v.querySelector('.remove-variant').disabled = variants.length <= 1;
        });
    }

    // --- Cập nhật tổng stock_quantity và trạng thái readonly của sản phẩm chính ---
    function updateProductStockQuantity() {
        // Chỉ đếm các .variant-item KHÔNG nằm trong #variant-template
        const variants = document.querySelectorAll('#variants-wrapper > .variant-item');
        let totalStock = 0;

        variants.forEach(variant => {
            const stockInput = variant.querySelector('input[name*="stock_quantity"]');
            if (stockInput) {
                totalStock += parseInt(stockInput.value || 0);
            }
        });

        const productStockInput = document.querySelector('input[name="stock_quantity"]');
        if (productStockInput) {
            productStockInput.value = totalStock;
            productStockInput.hidden = variants.length > 0;

            console.log('Real variants length:', variants.length);
        }
    }

    // --- Chỉ disable duplicate trong cùng table ---
    function updateAttributeHeaderOptions(index) {
        let table = document.getElementById('attributes-table-' + index);
        if (!table) return;

        let selectedValues = Array.from(table.querySelectorAll('thead th select.attribute-header'))
            .map(s => s.value)
            .filter(v => v);

        table.querySelectorAll('thead th select.attribute-header').forEach((select) => {
            let current = select.value;
            select.querySelectorAll('option').forEach(opt => {
                if (!opt.value) return;
                opt.disabled = (selectedValues.includes(opt.value) && opt.value !== current);
            });
        });
    }

    // --- Update attribute row values ---
    function updateAttributeRowValues(index) {
        let table = document.getElementById('attributes-table-' + index);
        table.querySelectorAll('tr.attribute-row').forEach(tr => {
            tr.querySelectorAll('td select.attribute-value-select').forEach((select, idx) => {
                let header = table.querySelectorAll('thead th select.attribute-header')[idx];
                let attrId = header.value;
                let currentValue = select.value;

                select.innerHTML = '<option value="">-- Select value --</option>';
                if (attrId && attributesData[attrId]) {
                    for (let [valId, valName] of Object.entries(attributesData[attrId])) {
                        let opt = document.createElement('option');
                        opt.value = valId;
                        opt.textContent = valName;
                        if (valId == currentValue) opt.selected = true;
                        select.appendChild(opt);
                    }
                }
            });
        });
    }

    // Initial
    updateRemoveButtons();
    updateProductStockQuantity(); // Khởi tạo trạng thái ban đầu

    // --- Add variant ---
    document.getElementById('add-variant').addEventListener('click', function() {
        let template = document.getElementById('variant-template').innerHTML.replace(/__INDEX__/g, variantIndex);
        document.getElementById('variants-wrapper').insertAdjacentHTML('beforeend', template);

        // Lấy SKU từ input sku của sản phẩm
        const productSku = document.querySelector('input[name="sku"]')?.value || 'DEFAULT-SKU';
        // Gán SKU cho variant mới
        document.querySelector(`input[name="variants[${variantIndex}][sku]"]`).value = `${productSku}-A${variantIndex}`;
        // Đặt stock_quantity mặc định là 0 cho biến thể mới
        document.querySelector(`input[name="variants[${variantIndex}][stock_quantity]"]`).value = 0;

        updateRemoveButtons();
        updateAttributeHeaderOptions(variantIndex);
        updateAttributeRowValues(variantIndex);
        updateProductStockQuantity(); // Cập nhật stock_quantity và readonly ngay khi thêm biến thể
        variantIndex++;
    });

    // --- Remove variant ---
    document.getElementById('variants-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-variant')) {
            e.target.closest('.variant-item').remove();
            updateRemoveButtons();
            updateProductStockQuantity(); // Cập nhật stock_quantity và readonly
        }
    });

    // --- Theo dõi thay đổi stock_quantity của biến thể ---
    document.getElementById('variants-wrapper').addEventListener('input', function(e) {
        if (e.target.name.includes('stock_quantity')) {
            updateProductStockQuantity(); // Cập nhật ngay khi nhập stock_quantity
        }
    });

    // --- Add attribute column ---
    document.getElementById('variants-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('add-attribute-col')) {
            let index = e.target.dataset.index;
            let table = document.getElementById('attributes-table-' + index);
            let colCount = table.querySelectorAll('thead th.attribute-col-header').length;

            let th = document.createElement('th');
            th.classList.add('attribute-col-header');
            th.innerHTML = `
                <div class="d-flex">
                    <select class="form-control attribute-header" data-index="${index}" data-col="${colCount}">
                        <option value="">-- Select attribute --</option>
                        @foreach ($attributes as $a)
            <option value="{{ $a->id }}">{{ $a->name }}</option>
                        @endforeach
            </select>
            <button type="button" class="btn btn-sm btn-danger remove-attribute-col ms-1">X</button>
        </div>
`;
            table.querySelector('thead tr').appendChild(th);

            table.querySelectorAll('tbody tr').forEach((tr, rowIdx) => {
                let td = document.createElement('td');
                td.innerHTML = `
                    <select name="variants[${index}][attributes][${rowIdx}][${colCount}]"
                            class="form-control attribute-value-select">
                        <option value="">-- Select value --</option>
                    </select>
                `;
                tr.appendChild(td);
            });

            updateAttributeHeaderOptions(index);
            updateAttributeRowValues(index);
        }
    });

    // --- Remove attribute column ---
    document.getElementById('variants-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-attribute-col')) {
            let th = e.target.closest('th');
            let colIndex = Array.from(th.parentNode.children).indexOf(th);
            let table = th.closest('table');
            table.querySelectorAll('tbody tr').forEach(tr => tr.removeChild(tr.children[colIndex]));
            th.remove();

            let variantIdx = table.id.replace('attributes-table-', '');
            updateAttributeHeaderOptions(variantIdx);
            updateAttributeRowValues(variantIdx);
        }
    });

    // --- Update value dropdown when header changes ---
    document.getElementById('variants-wrapper').addEventListener('change', function(e) {
        if (e.target.classList.contains('attribute-header')) {
            let variantIdx = e.target.dataset.index;
            updateAttributeRowValues(variantIdx);
            updateAttributeHeaderOptions(variantIdx);
        }
    });

    // --- Generate Variants ---
    document.getElementById('generate-variants').addEventListener('click', function() {
        $('#generateVariantsModal').modal('show');
    });

    // --- Select all values ---
    document.querySelectorAll('.select-all-values').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const attrId = this.dataset.attrId;
            document.querySelectorAll(`.attr-value-checkbox[data-attr-id="${attrId}"]`)
                .forEach(v => v.checked = this.checked);
        });
    });

    // --- Do Generate Variants ---
    document.getElementById('do-generate-variants').addEventListener('click', function() {
        const selectedAttrs = {};
        document.querySelectorAll('.attr-value-checkbox:checked').forEach(function(checkbox) {
            const attrId = checkbox.dataset.attrId;
            const valId = checkbox.value;
            if (!selectedAttrs[attrId]) selectedAttrs[attrId] = [];
            selectedAttrs[attrId].push(valId);
        });

        const attrIds = Object.keys(selectedAttrs);
        if (attrIds.length === 0) {
            alert('Please select at least one attribute and value.');
            return;
        }

        function cartesianProduct(arrays) {
            return arrays.reduce((acc, curr) => {
                return acc.flatMap(x => curr.map(y => [...x, y]));
            }, [[]]);
        }

        const valueArrays = attrIds.map(attrId => selectedAttrs[attrId]);
        const combinations = cartesianProduct(valueArrays);

        // Lấy SKU từ input sku của sản phẩm
        const productSku = document.querySelector('input[name="sku"]')?.value || 'DEFAULT-SKU';

        combinations.forEach((combo, comboIndex) => {
            let template = document.getElementById('variant-template').innerHTML.replace(/__INDEX__/g, variantIndex);
            document.getElementById('variants-wrapper').insertAdjacentHTML('beforeend', template);

            const table = document.getElementById(`attributes-table-${variantIndex}`);
            const theadTr = table.querySelector('thead tr');
            theadTr.innerHTML = '';

            attrIds.forEach((attrId, colIdx) => {
                const th = document.createElement('th');
                th.classList.add('attribute-col-header');
                th.innerHTML = `
                    <select class="form-control attribute-header"
                            data-index="${variantIndex}" data-col="${colIdx}"
                            name="variants[${variantIndex}][attribute_headers][${colIdx}]">
                        <option value="">-- Select attribute --</option>
                        ${Object.entries(attrIdToName).map(([id, name]) =>
                    `<option value="${id}" ${id == attrId ? 'selected' : ''}>${name}</option>`
                ).join('')}
                    </select>
                `;
                theadTr.appendChild(th);
            });

            const tbody = table.querySelector('tbody');
            tbody.innerHTML = '';
            const tr = document.createElement('tr');
            tr.classList.add('attribute-row');

            combo.forEach((valId, colIdx) => {
                const td = document.createElement('td');
                const attrId = attrIds[colIdx];
                td.innerHTML = `
                    <select name="variants[${variantIndex}][attributes][0][${colIdx}]"
                            class="form-control attribute-value-select">
                        <option value="">-- Select value --</option>
                        ${Object.entries(attributesData[attrId] || {}).map(([id, name]) =>
                    `<option value="${id}" ${id == valId ? 'selected' : ''}>${name}</option>`
                ).join('')}
                    </select>
                `;
                tr.appendChild(td);
            });
            tbody.appendChild(tr);

            // Set variant name
            const variantNameInput = document.querySelector(`input[name="variants[${variantIndex}][name]"]`);
            const comboNames = combo.map((valId, idx) => attributesData[attrIds[idx]][valId]).join(' - ');
            variantNameInput.value = comboNames;

            // Set SKU based on product SKU from input
            document.querySelector(`input[name="variants[${variantIndex}][sku]"]`).value =
                `${productSku}-A${variantIndex}`;

            // Set defaults
            document.querySelector(`input[name="variants[${variantIndex}][price]"]`).value =
                document.querySelector('input[name="price"]')?.value || 0;
            document.querySelector(`input[name="variants[${variantIndex}][stock_quantity]"]`).value = 0;

            updateAttributeHeaderOptions(variantIndex);
            updateAttributeRowValues(variantIndex);
            variantIndex++;
        });

        updateRemoveButtons();
        updateProductStockQuantity(); // Cập nhật stock_quantity và readonly
        $('#generateVariantsModal').modal('hide');
    });

    // --- Product Images Modal ---
    $(document).ready(function() {
        let currentInputName = null;

        function updateProductImagesModal() {
            const $imagesList = $('#product-images-list');
            $imagesList.empty();

            let images = [];
            let uniqueImageUrls = new Set();

            $('input[name="images[]"]').each(function() {
                const rawUrl = $(this).val();
                if (rawUrl && !uniqueImageUrls.has(rawUrl)) {
                    const fullUrl = rawUrl.startsWith('http')
                        ? rawUrl
                        : rawUrl.startsWith('storage/')
                            ? baseUrl + rawUrl
                            : baseUrl + 'storage/' + rawUrl;
                    images.push({ fullUrl, rawUrl });
                    uniqueImageUrls.add(rawUrl);
                }
            });

            // $('#product-images-data span').each(function() {
            //     const rawUrl = $(this).data('raw-url');
            //     if (rawUrl && !uniqueImageUrls.has(rawUrl)) {
            //         const fullUrl = $(this).data('url');
            //         images.push({ fullUrl, rawUrl });
            //         uniqueImageUrls.add(rawUrl);
            //     }
            // });

            images.forEach(({ fullUrl, rawUrl }) => {
                $imagesList.append(`
                    <div class="col-md-3 mb-3">
                        <img src="${fullUrl}" data-url="${fullUrl}" data-raw-url="${rawUrl}"
                             class="img-thumbnail selectable-img" style="cursor:pointer;">
                    </div>
                `);
            });

            if (!images.length) {
                $imagesList.append('<p class="text-muted">No product images added yet.</p>');
            }
        }

        $(document).on('click', '.choose-from-gallery', function() {
            currentInputName = $(this).data('input');
            updateProductImagesModal();
            $('#productImagesModal').modal('show');
        });

        $(document).on('click', '.selectable-img', function() {
            if (!currentInputName) return;

            const fullUrl = $(this).data('url');
            const rawUrl = $(this).data('raw-url');

            $(`input[name="${currentInputName}"]`).val(rawUrl);
            let $wrapper = $(`input[name="${currentInputName}"]`).closest('.thumbnail-wrapper');
            $wrapper.find('.thumbnail-preview')
                .attr('src', fullUrl)
                .removeClass('d-none');

            $('#productImagesModal').modal('hide');
        });

        $('input[name="images[]"]').on('change', updateProductImagesModal);
    });
</script>
