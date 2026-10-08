@inject('headers_controller', 'App\Http\Controllers\HeaderController')

@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('js/datatables/header.js') }}" type="text/javascript"></script>
@endpush

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-header row ml-0">
                        <div class="col-8 text-left">
                            <div class="row">
                                <h5 class="card-title">{{ ucfirst(Request::segment(3)) }} </h5>
                            </div>
                            <div class="row">
                                <p class="card-category">
                                    All Active {{ ucfirst(Request::segment(3)) }} |
                                    <a title="move to inactive {{ strtolower(Request::segment(2)) }}" href="{{ url('/'.Request::segment(1).'/'.Request::segment(2).'/'.Request::segment(3).'/inactive') }}" class="pull- moves m--font-danger">
                                        Inactive {{ strtolower(Request::segment(3)) }} <i class="la la-angle-double-right"></i>
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive headers-datatables">
                            <table id="headers-datatables" class="table" style="width:100%">
                                <thead class="text-primary">
                                    <tr>
                                        <th>Actions</th>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Slug</th>
                                        <th>Created by</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-headers-datatables">
                                    @foreach($headers as $header)  
                                        <tr>
                                            <td>
                                                <a title="edit this" class="text-dark" href="{{route('headers.edit', ['id' => $header->id])}}"><i class="bi bi-pencil"></i></a>
                                                <a title="remove this" data-row-id="{{$header->id}}" action="Remove" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="bi bi-trash"></i></a>
                                                <a title="move up this" data-row-id="{{$header->id}}" action="Up" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="fa fa-arrow-up"></i></a>
                                                <a title="move down this" data-row-id="{{$header->id}}" action="Down" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="fa fa-arrow-down"></i></a>
                                            </td>
                                            <td>{{$header->code}}</td>
                                            <td>{{$header->name}}</td>
                                            <td>{{$header->description}}</td>
                                            <td>{{$header->slug}}</td>
                                            <td>
                                                @php  $header_created_by = $headers_controller->get_user($header->created_by) @endphp
                                                {{$header_created_by}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card-footer ">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-history"></i> Updated 3 minutes ago
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection