@if ( $segment == 'edit' )
    {{ Form::open(array('url' => 'systems/programs/milk-feedings/update/'.$milkfeedings->first()->id, 'name' => 'milk_feeding_form', 'method' => 'PUT')) }} {{-- milk_feeding_id --}}
@else
    {{ Form::open(array('url' => 'systems/programs/milk-feedings/store/', 'name' => 'milk_feeding_form', 'method' => 'POST')) }}
@endif
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header row ml-0">
                    <div class="col-10 text-left">
                        <div class="row">
                            <h5 class="card-title ">Milk Feeding Basic Information </h5>
                        </div>
                        <div class="row">
                            <p class="card-category">
                                <a title="manage {{ strtolower(Request::segment(2)) }}" href="{{ url('/'.Request::segment(1).'/'.Request::segment(2).'/'.Request::segment(3)) }}" class="pull- moves m--font-danger">
                                    <span class="la la-home"></span>Manage {{ strtolower(Request::segment(3)) }} <i class="la la-angle-double-right"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12" hidden>
                            {{ 
                                Form::text($name = 'method', $value = ($segment == 'edit') ? 'edit' : 'add', 
                                $attributes = array(
                                    'id' => 'method',
                                    'class' => 'form-control',
                                    'placeholder' => 'method'
                                )) 
                            }}
                        </div>

                        <div class="col-md-6">
                            <div class="form-group m-form__group required">
                                {{ Form::label('agency_id', 'Agencies', ['class' => '']) }}
                                {{
                                        Form::select('agency_id', $agencies, $value = ($segment == 'edit') ? $milkfeedings->first()->agency_id : (!empty($agency_iden) ? $agency_iden : ''),
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group required">
                                {{ Form::label('supplier_id', 'Suppliers', ['class' => '']) }}
                                {{
                                    Form::select('supplier_id', $suppliers, $value = !empty($milkfeedings->first()->supplier_id) ? $milkfeedings->first()->supplier_id : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('regCode', 'Region', ['class' => 'regCode']) }}
                                    {{  
                                        Form::select('regCode', $regions, $value = !empty($milkfeedings->first()->regCode) ? $milkfeedings->first()->regCode : '', 
                                        [
                                            'id' => 'regCode',
                                            'data-live-search' => 'true', 
                                            'class' => 'regCode form-control selectpicker'
                                        ])
                                    }}
                                    <span class="m-form__help text-danger">
                                    </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group ">
                                {{ Form::label('provCode', 'Province', ['class' => 'provCode']) }}
                                    {{  
                                        Form::select('provCode', $provinces, $value = !empty($milkfeedings->first()->provCode) ? $milkfeedings->first()->provCode : '', 
                                        [
                                            'id' => 'provCode',
                                            'data-live-search' => 'true', 
                                            'class' => 'provCode form-control selectpicker', 
                                            'disabled' => 'disabled'   
                                        ])
                                    }}
                                    <span class="m-form__help text-danger">
                                    </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('citymunCode', 'Municipality', ['class' => 'citymunCode']) }}
                                    {{  
                                        Form::select('citymunCode', $municipalities, $value = !empty($milkfeedings->first()->citymunCode) ? $milkfeedings->first()->citymunCode : '', 
                                        [
                                            'id' => 'citymunCode',
                                            'data-live-search' => 'true', 
                                            'class' => 'citymunCode form-control selectpicker', 
                                            'disabled' => 'disabled'    
                                        ])
                                    }}
                                    <span class="m-form__help text-danger">
                                    </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('brgyCode', 'Barangay', ['class' => '']) }}
                                    {{  
                                        Form::select('brgyCode', $barangays, $value = !empty($milkfeedings->first()->brgyCode) ? $milkfeedings->first()->brgyCode : '', 
                                        [
                                            'id' => 'brgyCode', 
                                            'data-live-search' => 'true', 
                                            'class' => 'brgyCode form-control selectpicker',
                                            'disabled' => 'disabled'    
                                        ])
                                    }}
                                    <span class="m-form__help text-danger">
                                    </span>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('year', 'Year', ['class' => '']) }}
                                {{ 
                                    Form::select('year', array_combine($years, $years), $value = !empty($milkfeedings->first()->year) ? $milkfeedings->first()->year : '', 
                                        [
                                            'id' => 'year', 
                                            'data-live-search' => 'true', 
                                            'class' => 'year form-control selectpicker'
                                        ]) 
                                }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_beneficiaries', 'Number of Beneficiaries', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_beneficiaries', $value = !empty($milkfeedings->first()->number_beneficiaries) ? $milkfeedings->first()->number_beneficiaries : '', 
                                    $attributes = array(
                                        'id' => 'number_beneficiaries',
                                        'class' => 'form-control',
                                        'min' => 0,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_feedings_days', 'Number of Feeding days', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_feedings_days', $value = !empty($milkfeedings->first()->number_feedings_days) ? $milkfeedings->first()->number_feedings_days : '', 
                                    $attributes = array(
                                        'id' => 'number_feedings_days',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('milk_price', 'Milk Price (₱)', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'milk_price', $value = !empty($milkfeedings->first()->milk_price) ? $milkfeedings->first()->milk_price : '', 
                                    $attributes = array(
                                        'id' => 'milk_price',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 99999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('milk_volume', 'Milk Volume (L)', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'milk_volume', $value = !empty($milkfeedings->first()->milk_volume) ? $milkfeedings->first()->milk_volume : '', 
                                    $attributes = array(
                                        'id' => 'milk_volume',
                                        'class' => 'form-control',
                                        'min' => 0,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('milk_funds', 'Milk Funds (₱)', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'milk_funds', $value = !empty($milkfeedings->first()->milk_funds) ? $milkfeedings->first()->milk_funds : '', 
                                    $attributes = array(
                                        'id' => 'milk_funds',
                                        'class' => 'form-control',
                                        'min' => 0,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('admin_fee', 'Admin Fee (₱)', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'admin_fee', $value = !empty($milkfeedings->first()->admin_fee) ? $milkfeedings->first()->admin_fee : '', 
                                    $attributes = array(
                                        'id' => 'admin_fee',
                                        'class' => 'form-control',
                                        'min' => 0,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('total_funds', 'Total Funds (₱)', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'total_funds', $value = !empty($milkfeedings->first()->total_funds) ? $milkfeedings->first()->total_funds : '', 
                                    $attributes = array(
                                        'id' => 'total_funds',
                                        'class' => 'form-control',
                                        'min' => 0,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                <hr>

                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="submit-btn btn btn-success pull-right">{{ __('Save Changes') }}</button>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
{{ Form::close() }}