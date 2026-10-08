@inject('modules_controller', 'App\Http\Controllers\ModuleController')

@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('js/datatables/module.js') }}" type="text/javascript"></script>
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
                        <div class="table-responsive modules-datatables">
                            <table id="modules-datatables" class="table" style="width:100%">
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
                                <tbody id="tbody-modules-datatables">
                                    @foreach($modules as $module)  
                                        <tr>
                                            <td>
                                                <a title="edit this" class="text-dark" href="{{route('modules.edit', ['id' => $module->id])}}"><i class="bi bi-pencil"></i></a>
                                                <a title="remove this" data-row-id="{{$module->id}}" action="Remove" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="bi bi-trash"></i></a>
                                                <a title="move up this" data-row-id="{{$module->id}}" action="Up" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="fa fa-arrow-up"></i></a>
                                                <a title="move down this" data-row-id="{{$module->id}}" action="Down" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="fa fa-arrow-down"></i></a>
                                            </td>
                                            <td>{{$module->code}}</td>
                                            <td>{{$module->name}}</td>
                                            <td>{{$module->description}}</td>
                                            <td>{{$module->slug}}</td>
                                            <td>
                                                @php  $module_created_by = $modules_controller->get_user($module->created_by) @endphp
                                                {{$module_created_by}}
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