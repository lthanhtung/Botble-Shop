<div class="form-label">
    <label>{{ __('Custom Attributes') }}</label>
</div>
<table class="table table-bordered" id="attributes-table">
    <thead>
    <tr>
        <th>Attribute</th>
        <th>Value</th>
        <th width="50">#</th>
    </tr>
    </thead>
    <tbody>
    {{-- nếu có dữ liệu cũ thì load ra --}}
    @if(!empty($values))
        @foreach($values as $attrId => $val)
            <tr>
                <td>
                    {{-- thêm class attribute-select để JS dễ chọn --}}
                    <select name="attributes[{{ $loop->index }}][id]" class="form-control attribute-select">
                        @foreach($attributes as $attribute)
                            <option value="{{ $attribute->id }}" {{ $attribute->id == $attrId ? 'selected' : '' }}>
                                {{ $attribute->name }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="attributes[{{ $loop->index }}][value]" class="form-control"
                           value="{{ $val }}">
                </td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
            </tr>
        @endforeach
    @endif
    </tbody>
</table>

<button type="button" id="add-attribute" class="btn btn-primary mb-2">+ Add Attribute</button>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableBody = document.querySelector('#attributes-table tbody');
        const addBtn = document.getElementById('add-attribute');
        let rowIndex = {{ !empty($values) ? count($values) : 0 }};
        const totalAttributes = {{ count($attributes) }}; // tổng số attribute có thể chọn

        // đảm bảo các select hiện có có class đúng (nếu chưa có)
        tableBody.querySelectorAll('select').forEach(s => s.classList.add('attribute-select'));

        // Lấy danh sách giá trị đã được chọn (option value), có thể loại trừ 1 select
        function getUsedValues(excludeSelect = null) {
            return Array.from(tableBody.querySelectorAll('select.attribute-select'))
                .filter(s => s !== excludeSelect)
                .map(s => s.value)
                .filter(v => v !== undefined && v !== null && v !== '');
        }

        // Cập nhật disable cho tất cả các select dựa vào các giá trị đã dùng
        function updateDisabledOptions() {
            const used = getUsedValues(null);

            tableBody.querySelectorAll('select.attribute-select').forEach(select => {
                Array.from(select.options).forEach(option => {
                    // nếu option đã được dùng ở select khác -> disable (trừ khi đó là option đang được chọn của chính select này)
                    if (used.includes(option.value) && option.value !== select.value) {
                        option.disabled = true;
                    } else {
                        option.disabled = false;
                    }
                });
            });

            updateAddButtonState();
        }

        // Chọn option đầu tiên còn trống cho một select cụ thể (loại trừ các value đã dùng ở selects khác)
        function selectFirstAvailableFor(selectElement) {
            const used = getUsedValues(selectElement); // loại trừ select mới
            let firstAvailable = null;

            Array.from(selectElement.options).forEach(opt => {
                // đánh dấu disabled tạm thời theo used (chỉ cho select mới)
                opt.disabled = used.includes(opt.value);
                if (!opt.disabled && firstAvailable === null) {
                    firstAvailable = opt;
                }
            });

            if (firstAvailable) {
                selectElement.value = firstAvailable.value;
            } else {
                // không còn attribute khả dụng
                // giữ nguyên (hoặc có thể set value = '') — ở đây để nguyên và sẽ disable nút Add
            }
        }

        function updateAddButtonState() {
            const usedCount = getUsedValues(null).length;
            addBtn.disabled = (usedCount >= totalAttributes);
        }

        // Thêm dòng mới
        addBtn.addEventListener('click', function () {
            // tạo row mới (select có class attribute-select)
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td>
                <select name="attributes[${rowIndex}][id]" class="form-control attribute-select">
                    @foreach($attributes as $attribute)
            <option value="{{ $attribute->id }}">{{ $attribute->name }}</option>
                    @endforeach
            </select>
        </td>
        <td>
            <input type="text" name="attributes[${rowIndex}][value]" class="form-control" />
            </td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
        `;
            tableBody.appendChild(newRow);

            const newSelect = newRow.querySelector('select.attribute-select');

            // chọn option còn trống đầu tiên cho select mới (loại trừ các giá trị đã dùng ở selects khác)
            selectFirstAvailableFor(newSelect);

            // sau khi đã chọn cho select mới, cập nhật lại trạng thái disabled cho tất cả
            updateDisabledOptions();

            rowIndex++;
        });

        // Xóa dòng
        tableBody.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('tr').remove();
                updateDisabledOptions();
            }
        });

        // Khi thay đổi select (chọn thủ công) -> update lại disable
        tableBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('attribute-select')) {
                updateDisabledOptions();
            }
        });

        // lần đầu: disable các option đã được chọn từ dữ liệu cũ và cập nhật trạng thái add button
        updateDisabledOptions();
    });


</script>
