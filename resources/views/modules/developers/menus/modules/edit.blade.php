@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.module')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/module.js') }}" type="text/javascript"></script>
@endpush