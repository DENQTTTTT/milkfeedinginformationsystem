@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.production_type')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/production_type.js') }}" type="text/javascript"></script>
@endpush