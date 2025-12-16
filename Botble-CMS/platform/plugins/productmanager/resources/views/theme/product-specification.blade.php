{{-- platform/plugins/ecommerce/resources/views/themes/includes/product-specification.blade.php --}}

<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-11">
        <div class="table-responsive">
            <table class="table table-specification">
                <tbody>
                @foreach($specifications as $spec)
                    <tr>
                        <td>
                            {{ $spec->attribute->name }}
                        </td>
                        <td>
                            @if($spec->attribute->type === 'checkbox')
                                @if($spec->value)
                                    <x-core::icon name="ti ti-check" class="text-success" style="font-size: 1.5rem;" />
                                @else
                                    <x-core::icon name="ti ti-x" class="text-danger" style="font-size: 1.5rem;" />
                                @endif
                            @else
                                {{ $spec->value }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{--<style>--}}
{{--    .table-specification {--}}
{{--        border: none;--}}
{{--        margin-bottom: 0;--}}
{{--    }--}}
{{--    .table-specification tr {--}}
{{--        border-bottom: 1px solid #eee;--}}
{{--    }--}}
{{--    .table-specification tr:last-child {--}}
{{--        border-bottom: none;--}}
{{--    }--}}
{{--    .table-specification td {--}}
{{--        padding: 14px 20px;--}}
{{--        vertical-align: middle;--}}
{{--        background: transparent;--}}
{{--    }--}}
{{--    .table-specification .spec-label {--}}
{{--        width: 35%;--}}
{{--        font-weight: 600;--}}
{{--        color: #333;--}}
{{--        background-color: #f8f9fa;--}}
{{--        border-right: 1px solid #eee;--}}
{{--    }--}}
{{--    .table-specification .spec-value {--}}
{{--        color: #555;--}}
{{--        font-weight: 500;--}}
{{--    }--}}
{{--    @media (max-width: 768px) {--}}
{{--        .table-specification .spec-label,--}}
{{--        .table-specification .spec-value {--}}
{{--            display: block;--}}
{{--            width: 100%;--}}
{{--        }--}}
{{--        .table-specification .spec-label {--}}
{{--            border-right: none;--}}
{{--            border-bottom: none;--}}
{{--            padding-bottom: 5px;--}}
{{--            background-color: transparent;--}}
{{--            font-weight: 500;--}}
{{--            color: #666;--}}
{{--        }--}}
{{--        .table-specification .spec-value {--}}
{{--            padding-top: 0;--}}
{{--            padding-bottom: 20px;--}}
{{--            border-bottom: 1px solid #eee;--}}
{{--        }--}}
{{--        .table-specification tr:last-child .spec-value {--}}
{{--            border-bottom: none;--}}
{{--        }--}}
{{--    }--}}
{{--</style>--}}
