@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.header')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/header.js') }}" type="text/javascript"></script>
@endpush