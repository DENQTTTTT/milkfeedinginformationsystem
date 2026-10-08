@extends('layouts.app', [
    'class' => '',
    'pageSlug' => strtolower(Request::segment(3))
])

@push('scripts')
    <script src="{{ asset('js/forms/report.js') }}" type="text/javascript"></script>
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
                        </div>
                        <div class="col-4 pull-right text-right">
                            <a class="download-report btn btn-md btn-warning text-dark"><i class="bi bi-download"></i> Download </a>
                            <a class="preview-report btn btn-md btn-success"><i class="bi bi-eye"></i> Preview </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            
                            <div class="col-md-12" hidden>
                                {{ 
                                    Form::text($name = 'user_type', $value = $user_type, 
                                    $attributes = array(
                                        'id' => 'user_type',
                                        'class' => 'form-control form-control-lg m-input m-input--solid'
                                    )) 
                                }}
                            </div>
                            <div class="col-md-12" hidden>
                                {{ 
                                    Form::text($name = 'user_area_id', $value = $user_area_id, 
                                    $attributes = array(
                                        'id' => 'user_area_id',
                                        'class' => 'form-control form-control-lg m-input m-input--solid'
                                    )) 
                                }}
                            </div>

                            <div class="col-md-6">
                                <div class="form-group m-form__group required">
                                    {{ Form::label('report_id', 'Reports', ['class' => '']) }}
                                    {{
                                        Form::select('report_id', $reports, $value = '', 
                                            [
                                                'class' => 'form-control selectpicker',
                                                'data-live-search' => 'true',
                                                //'disabled' => ($segment == 'edit') ? (auth()->user()->type <= 2) ? false : true : false,
                                            ])
                                    }}
                                    <span class="m-form__help text-danger"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    {{ Form::label('area_id', 'Areas', ['class' => '']) }}
                                    {{
                                        Form::select('area_id', $areas, $value = '', 
                                            [
                                                'class' => 'form-control selectpicker',
                                                'data-live-search' => 'true',
                                                //'disabled' => ($segment == 'edit') ? (auth()->user()->type <= 2) ? false : true : false,
                                            ])
                                    }}
                                    <span class="m-form__help text-danger"></span>
                                </div>
                            </div>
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

        <div class="row">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-header row ml-0">
                        <div class="col-8 text-left">
                            <div class="row">
                                <h5 class="card-title"> Raw Preview </h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <i> Shows only 20 items and selected coloumns. Download the query to view all data.</i>
                                <table class="table preview-table" border=1></table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection