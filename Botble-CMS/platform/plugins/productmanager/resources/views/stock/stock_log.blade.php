<div class="modal fade" id="stockLogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Stock Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="max-height: 70vh;overflow-y: auto">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Variant</th>
                            <th>Quantity Before</th>
                            <th>Quantity After</th>
                            <th>Status Before</th>
                            <th>Status After</th>
                            <th>Changed By</th>
{{--                            <th>Reason</th>--}}
                            <th>Changed At</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td>{{ $log->id }}</td>
                                <td>{{ $log->product_name ?? '' }}</td>
                                <td>{{ $log->variant_name ?? '' }}</td>
                                <td>{{ $log->quantity_before }}</td>
                                <td>{{ $log->quantity_after }}</td>
                                <td>{{ $log->stock_status_before }}</td>
                                <td>{{ $log->stock_status_after }}</td>
                                <td>{{ $log->changed_by_name ?? '' }}</td>
{{--                                <td>{{ $log->reason }}</td>--}}
                                <td>{{ $log->changed_at }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
