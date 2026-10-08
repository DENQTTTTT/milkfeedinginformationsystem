@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('assets/vendors/dropzone/dropzone.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/datatables/user.js') }}" type="text/javascript"></script>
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
                        <div class="col-4 pull-right text-right">
                            <a href="{{ url('/'.Request::segment(1).'/'.Request::segment(2).'/'.Request::segment(3).'/add') }}" class="btn btn-sm btn-success">
                                <i class="tim-icons icon-simple-add"></i> Add {{Request::segment(3)}}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive users-datatables">
                            <table id="users-datatables" class="table" style="width:100%">
                                <thead class="text-primary">
                                    <tr>
                                        <th>Actions</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Username</th>
                                        <th>Type</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-users-datatables">
                                    @foreach($users as $user)  
                                        <tr>
                                            <td>
                                                <a title="edit this" class="text-dark" href="{{route('accounts.edit', ['id' => $user->id])}}"><i class="tim-icons icon-pencil"></i></a>
                                                <a title="remove this" data-row-id="{{$user->id}}" action="Remove" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="tim-icons icon-trash-simple"></i></a>
                                            </td>
                                            <td>{{$user->name}}</td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->username}}</td>
                                            <td>{{$user->role_name}}</td>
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