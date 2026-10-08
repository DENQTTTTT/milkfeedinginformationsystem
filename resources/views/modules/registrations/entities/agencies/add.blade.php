@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.classification')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/classification.js') }}" type="text/javascript"></script>
@endpush