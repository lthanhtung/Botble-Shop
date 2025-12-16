$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    console.log('Script loaded, attaching events...'); // Log khởi tạo

    $(document).on('change', '.stock-input', function () {
        console.log('Quantity changed:', $(this).data('id'), $(this).val());
        var $input = $(this);
        var productId = $input.data('id');
        var stockQuantity = parseInt($input.val()) || 0; // Chuyển thành số, mặc định là 0 nếu không hợp lệ
        var url = $input.data('url');
        var $statusSelect = $input.closest('tr').find('.stock-status-select');

        // Tự động cập nhật stock_status trên giao diện
        if (stockQuantity === 0) {
            $statusSelect.val('out_of_stock');
        } else if (stockQuantity > 0 && $statusSelect.val() !== 'preorder') {
            // Chỉ đặt thành in_stock nếu không phải preorder
            $statusSelect.val('in_stock');
        }

        // Gửi AJAX request để cập nhật cả stock_quantity và stock_status
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                id: productId,
                stock_quantity: stockQuantity,
                stock_status: $statusSelect.val()
            },
            success: function (response) {
                console.log('AJAX success:', response);
                if (response.success) {
                    Botble.showSuccess(response.message);
                    // $('#botble-product-manager-tables-stock-table').DataTable().ajax.reload(); // Reload bảng DataTable nếu cần
                } else {
                    Botble.showError(response.message || 'Không tìm thấy sản phẩm');
                }
            },
            error: function (xhr) {
                console.log('AJAX error:', xhr.status, xhr.responseText);
                Botble.showError(xhr.responseJSON?.message || 'Có lỗi xảy ra khi cập nhật số lượng');
            }
        });
    });

    $(document).on('change', '.stock-status-select', function () {
        console.log('Stock Status changed:', $(this).data('id'), $(this).val());
        var $select = $(this);
        var productId = $select.data('id');
        var stockStatus = $select.val();
        var url = $select.data('url');

        // Gửi AJAX request để cập nhật stock_status
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                id: productId,
                stock_status: stockStatus
            },
            success: function (response) {
                console.log('AJAX success:', response);
                if (response.success) {
                    Botble.showSuccess(response.message);
                    // $('#botble-product-manager-tables-stock-table').DataTable().ajax.reload(); // Reload bảng DataTable nếu cần
                } else {
                    Botble.showError(response.message || 'Không tìm thấy sản phẩm');
                }
            },
            error: function (xhr) {
                console.log('AJAX error:', xhr.status, xhr.responseText);
                Botble.showError(xhr.responseJSON?.message || 'Có lỗi xảy ra khi cập nhật trạng thái kho');
            }
        });
    });
});
