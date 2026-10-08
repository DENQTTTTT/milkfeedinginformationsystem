@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('js/datatables/role.js') }}" type="text/javascript"></script>
@endpush

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-header row ml-0">
                        <div class="col-10 text-left">
                            <div class="row">
                                <h5 class="card-title">{{ ucfirst(Request::segment(3)) }} </h5>
                            </div>
                            <div class="row">
                                <p class="card-category">
                                    <a title="move to active {{ strtolower(Request::segment(2)) }}" href="{{ url('/'.Request::segment(1).'/'.Request::segment(2).'/'.Request::segment(3)) }}" class="pull- moves m--font-danger">
                                        All Active {{ ucfirst(Request::segment(3)) }} |
                                    </a>
                                    Inactive {{ strtolower(Request::segment(3)) }} <i class="la la-angle-double-right"></i>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive roles-datatables">
                            <table id="roles-datatables" class="table" style="width:100%">
                                <thead class="text-primary">
                                    <tr>
                                        <th>Actions</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-roles-datatables">
                                    @foreach($roles as $role)  
                                        <tr>
                                            <td>
                                                <a data-row-id="{{$role->id}}" action="Active" href="javascript:;" class="btn btn-sm btn-info toggle-status" title="activate this">
                                                    <i class="bi bi-arrow-90deg-left"></i>
                                                </a>
                                            </td>
                                            <td>{{$role->name}}</td>
                                            <td>{{$role->code}}</td>
                                            <td>{{$role->description}}</td>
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