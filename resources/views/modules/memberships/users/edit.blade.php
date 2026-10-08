@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@section('content')
    <div class="content">
        @include('forms.user')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/forms/user.js') }}" type="text/javascript"></script>
@endpush