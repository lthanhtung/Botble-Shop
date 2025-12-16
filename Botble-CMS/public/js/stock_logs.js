$(document).on('click', '.btn-view-stock-logs', function() {
    const id = $(this).data('id');
    const url = $(this).data('url');

    $.get(url, { id: id }, function(response) {
        // Xóa modal cũ nếu có
        $('#stockLogModal').remove();

        // Thêm modal mới vào body
        $('body').append(response);

        // Show modal
        $('#stockLogModal').modal('show');
    });
});
