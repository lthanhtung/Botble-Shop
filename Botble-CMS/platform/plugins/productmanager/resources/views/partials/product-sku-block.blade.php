<div class="card meta-boxes">
    <div class="card-header">
        <h4 class="card-title">
            <label for="sku_field" class="form-label required">{{ __('SKU') }}</label>
        </h4>
    </div>
    <div class="card-body">
        <input class="form-control" id="sku_field" name="sku" type="text" value="{{ $sku }}" required readonly>

        <div class="form-check mt-2">
            <input type="checkbox" class="form-check-input" id="manual_sku_checkbox">
            <label class="form-check-label" for="manual_sku_checkbox">{{ __('Edit SKU manually') }}</label>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const skuField = document.querySelector("#sku_field");
        const manualCheckbox = document.querySelector("#manual_sku_checkbox");

        const defaultSku = "{{ $sku }}";

        if (manualCheckbox && skuField) {
            manualCheckbox.addEventListener("change", function() {
                if (this.checked) {
                    skuField.readOnly = false;
                } else {
                    skuField.readOnly = true;
                    skuField.value = defaultSku;
                }
            });
        }
    });
</script>
