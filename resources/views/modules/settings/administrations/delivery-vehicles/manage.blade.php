@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('js/datatables/delivery_vehicle.js') }}" type="text/javascript"></script>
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
                        <div class="table-responsive delivery_vehicles-datatables">
                            <table id="delivery_vehicles-datatables" class="table" style="width:100%">
                                <thead class="text-primary">
                                    <tr>
                                        <th>Actions</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-delivery-vehicles-datatables">
                                    @foreach($delivery_vehicles as $delivery_vehicle)  
                                        <tr>
                                            <td>
                                                <a title="edit this" class="text-dark" href="{{route('delivery-vehicles.edit', ['id' => $delivery_vehicle->id])}}"><i class="tim-icons icon-pencil"></i></a>
                                                <a title="remove this" data-row-id="{{$delivery_vehicle->id}}" action="Remove" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="tim-icons icon-trash-simple"></i></a>
                                            </td>
                                            <td>{{$delivery_vehicle->name}}</td>
                                            <td>{{$delivery_vehicle->code}}</td>
                                            <td>{{$delivery_vehicle->description}}</td>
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