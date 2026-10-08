@inject('systems_histories_controller', 'App\Http\Controllers\SystemHistoryController')

@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('js/datatables/system_history.js') }}" type="text/javascript"></script>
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
                        <div class="table-responsive systems_histories-datatables">
                            <table id="systems_histories-datatables" class="table" style="width:100%">
                                <thead class="text-primary">
                                    <tr>
                                        <th>User</th>
                                        <th>Action</th>
                                        <th>When</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-systems_histories-datatables">
                                    @foreach($systems_histories as $system_history)  
                                        <tr>
                                            <td>{{$system_history->users_name}}</td>
                                            <td>{{$system_history->description}}</td>
                                            <td>{{$system_history->created_at}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card-footer ">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection