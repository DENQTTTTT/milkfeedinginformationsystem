@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.delivery_vehicle')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/delivery_vehicle.js') }}" type="text/javascript"></script>
@endpush