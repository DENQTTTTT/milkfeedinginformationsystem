@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.supplier')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/supplier.js') }}" type="text/javascript"></script>
@endpush