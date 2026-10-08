@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.milk_feeding')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/milk_feeding.js') }}" type="text/javascript"></script>
@endpush