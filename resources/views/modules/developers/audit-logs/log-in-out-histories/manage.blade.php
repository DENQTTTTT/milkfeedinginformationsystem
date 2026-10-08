@inject('logs_histories_controller', 'App\Http\Controllers\LogInOutHistoryController')

@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('js/datatables/log_in_out.js') }}" type="text/javascript"></script>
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
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive log_ins_outs-datatables">
                            <table id="log_ins_outs-datatables" class="table" style="width:100%">
                                <thead class="text-primary">
                                    <tr>
                                        <th>Log</th>
                                        <th>Description</th>
                                        <th>Created by</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-log_ins_outs-datatables">
                                    @foreach($log_ins_outs as $log_in_out)  
                                        <tr>
                                            <td>{{$log_in_out->log}}</td>
                                            <td>{{$log_in_out->description}}</td>
                                            <td>
                                                @php  $log_in_out = $logs_histories_controller->get_user($log_in_out->created_by) @endphp
                                                {{$log_in_out}}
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