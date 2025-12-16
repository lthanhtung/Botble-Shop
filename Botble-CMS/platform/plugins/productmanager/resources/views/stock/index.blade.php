@extends('core/base::layouts.master')

@section('content')
    <div class="table-responsive">
        {!! $table->renderTable(); !!}
    </div>
@endsection
