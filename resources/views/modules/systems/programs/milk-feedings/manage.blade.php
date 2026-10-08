@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('assets/vendors/dropzone/dropzone.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/datatables/milk_feeding.js') }}" type="text/javascript"></script>
@endpush

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-header row ml-0">
                        <div class="col-4 text-left">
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
                        <div class="col-8 pull-right text-right">
                            <a href="javascript:;" class="btn btn-sm border-info border" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target="#import-{{ strtolower(Request::segment(3)) }}">
                                <i class="tim-icons icon-upload"></i> Import {{Request::segment(3)}}
                            </a>
                            <a href="{{ url('/'.Request::segment(1).'/'.Request::segment(2).'/'.Request::segment(3).'/add') }}" class="btn btn-sm btn-success">
                                <i class="tim-icons icon-simple-add"></i> Add {{Request::segment(3)}}
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive milk_feedings-datatables">
                            <table id="milk_feedings-datatables" class="table" style="width:100%">
                                <thead class="text-primary">
                                    <tr>
                                        <th>Actions</th>
                                        <th>Year</th>
                                        <th>Agency</th>
                                        <th>Supplier</th>
                                        <th>Beneficiaries</th>
                                        <th>Feeding Days</th>
                                        <th>Milk Price</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-milk-feedings-datatables">
                                    @foreach($milkfeedings as $milk_feeding)  
                                        <tr>
                                            <td>
                                                <a title="edit this" class="text-dark" href="{{route('milk-feedings.edit', ['id' => $milk_feeding->id])}}"><i class="tim-icons icon-pencil"></i></a>
                                                <a title="remove this" data-row-id="{{$milk_feeding->id}}" action="Remove" class="text-dark ml-2 toggle-status" href="javascript:;"><i class="tim-icons icon-trash-simple"></i></a>
                                            </td>
                                            <td>{{$milk_feeding->year}}</td>
                                            <td>{{$milk_feeding->agency->name}}</td>
                                            <td>{{$milk_feeding->supplier->name}}</td>
                                            <td>{{number_format($milk_feeding->number_beneficiaries)}}</td>
                                            <td>{{number_format($milk_feeding->number_feedings_days)}}</td>
                                            <td>{{'₱ '.number_format($milk_feeding->milk_price, 2)}}</td>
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
    @include('modals.import-milk-feeding')
@endsection