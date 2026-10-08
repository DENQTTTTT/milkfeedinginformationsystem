@if ( $segment == 'edit' )
    {{ Form::open(array('url' => 'registration/entities/suppliers/update/'.$suppliers->first()->id, 'name' => 'supplier_form', 'method' => 'PUT')) }} {{-- supplier_id --}}
@else
    {{ Form::open(array('url' => 'registration/entities/suppliers/store/', 'name' => 'supplier_form', 'method' => 'POST')) }}
@endif
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header row ml-0">
                    <div class="col-10 text-left">
                        <div class="row">
                            <h5 class="card-title ">Supplier Basic Information </h5>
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
                                {{ Form::label('code', 'Code', ['class' => '']) }}
                                {{ 
                                    Form::text($name = 'code', $value = !empty($suppliers->first()->code) ? $suppliers->first()->code : '', 
                                    $attributes = array(
                                        'id' => 'code',
                                        'class' => 'form-control',
                                        'placeholder' => 'Code'
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group required">
                                {{ Form::label('name', 'Name', ['class' => '']) }}
                                {{ 
                                    Form::text($name = 'name', $value = !empty($suppliers->first()->name) ? $suppliers->first()->name : '', 
                                    $attributes = array(
                                        'id' => 'name',
                                        'class' => 'form-control',
                                        'placeholder' => 'Name'
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group m-form__group">
                                {{ Form::label('classification_id', 'Classification', ['class' => '']) }}
                                {{
                                    Form::select('classification_id', $classifications, $value = !empty($suppliers->first()->classification_id) ? $suppliers->first()->classification_id : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_PhilGeps', 'Has PhilGeps', ['class' => '']) }}
                                {{
                                    Form::select('has_PhilGeps', $yes_no, $value = !empty($suppliers->first()->has_PhilGeps) ? $suppliers->first()->has_PhilGeps : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_FFEDIS', 'Has FFEEDIS', ['class' => '']) }}
                                {{
                                    Form::select('has_FFEDIS', $yes_no, $value = !empty($suppliers->first()->has_FFEDIS) ? $suppliers->first()->has_FFEDIS : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_NDALTO', 'Has NDA-LTO', ['class' => '']) }}
                                {{
                                    Form::select('has_NDALTO', $yes_no, $value = !empty($suppliers->first()->has_NDALTO) ? $suppliers->first()->has_NDALTO : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_DFALTO', 'Has DFA-LTO', ['class' => '']) }}
                                {{
                                    Form::select('has_DFALTO', $yes_no, $value = !empty($suppliers->first()->has_DFALTO) ? $suppliers->first()->has_DFALTO : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group m-form__group">
                                {{ Form::label('description', 'Description', ['class' => '']) }}
                                {{ 
                                    Form::textarea($name = 'description', $value =  !empty($suppliers->first()->description) ? $suppliers->first()->description : '', 
                                    $attributes = array(
                                        'id' => 'description',
                                        'class' => 'form-control',
                                        'placeholder' => 'Description',
                                        'rows' => 5,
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


    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <!-- Pasteurizer -->
                <div class="card-header row ml-0">
                    <i class="tim-icons icon-paper mt-1 mr-2"></i> <b>{{ Form::label('pasteurizer', 'Pasteurizer', ['class' => '']) }} </b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_pasteurizer', 'Has Pasteurizer', ['class' => '']) }}
                                {{
                                    Form::select('has_pasteurizer', $yes_no, $value = !empty($suppliers->first()->has_pasteurizer) ? $suppliers->first()->has_pasteurizer : '', 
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
                                {{ Form::label('number_pasteurizer', 'Number of Pasteurizer', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_pasteurizer', $value = !empty($suppliers->first()->number_pasteurizer) ? $suppliers->first()->number_pasteurizer : '', 
                                    $attributes = array(
                                        'id' => 'number_pasteurizer',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                {{ Form::label('pasteurizer_type_id', 'Pasteurizer Type', ['class' => '']) }}
                                {{
                                    Form::select('pasteurizer_type_id', $pasteurizer_types, $value = !empty($suppliers->first()->pasteurizer_type_id) ? $suppliers->first()->pasteurizer_type_id : '', 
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
                                {{ Form::label('number_capacity_pasteurizer', 'Capacity Pasteurizer', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_capacity_pasteurizer', $value = !empty($suppliers->first()->number_capacity_pasteurizer) ? $suppliers->first()->number_capacity_pasteurizer : '', 
                                    $attributes = array(
                                        'id' => 'number_capacity_pasteurizer',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('unit_type_id_pasteurizer', 'Unit', ['class' => '']) }}
                                {{
                                    Form::select('unit_type_id_pasteurizer', $unit_types, $value = !empty($suppliers->first()->unit_type_id_pasteurizer) ? $suppliers->first()->unit_type_id_pasteurizer : '', 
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
                                {{ Form::label('total_capacity_pasteurizer', 'Total Cap. Pasteurizer', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'total_capacity_pasteurizer', $value = !empty($suppliers->first()->total_capacity_pasteurizer) ? $suppliers->first()->total_capacity_pasteurizer : '', 
                                    $attributes = array(
                                        'id' => 'total_capacity_pasteurizer',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Homogenizer -->
                <div class="card-header row ml-0">
                    <i class="tim-icons icon-paper mt-1 mr-2"></i> <b>{{ Form::label('homogenizer', 'Homogenizer', ['class' => '']) }} </b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_homogenizer', 'Has Homogenizer', ['class' => '']) }}
                                {{
                                    Form::select('has_homogenizer', $yes_no, $value = !empty($suppliers->first()->has_homogenizer) ? $suppliers->first()->has_homogenizer : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group m-form__group">
                                {{ Form::label('kitchen_type_capacity_batch', 'Kitchen Type Capacity Batch', ['class' => '']) }}
                                {{ 
                                    Form::text($name = 'kitchen_type_capacity_batch', $value = !empty($suppliers->first()->kitchen_type_capacity_batch) ? $suppliers->first()->kitchen_type_capacity_batch : '', 
                                    $attributes = array(
                                        'id' => 'kitchen_type_capacity_batch',
                                        'class' => 'form-control',
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Seal Machine Pouch-->
                <div class="card-header row ml-0">
                    <i class="tim-icons icon-paper mt-1 mr-2"></i> <b>{{ Form::label('seal_machine', 'Seal Machine Pouch', ['class' => '']) }} </b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_seal_machine_pouch', 'Has Seal Machine Pouch', ['class' => '']) }}
                                {{
                                    Form::select('has_seal_machine_pouch', $yes_no, $value = !empty($suppliers->first()->has_seal_machine_pouch) ? $suppliers->first()->has_seal_machine_pouch : '', 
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
                            <div class="form-group m-form__group">
                                {{ Form::label('number_capacity_seal_machine_pouch', 'Capacity Seal Machine Pouch', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_capacity_seal_machine_pouch', $value = !empty($suppliers->first()->number_capacity_seal_machine_pouch) ? $suppliers->first()->number_capacity_seal_machine_pouch : '', 
                                    $attributes = array(
                                        'id' => 'number_capacity_seal_machine_pouch',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('unit_type_id_seal_machine_pouch', 'Unit', ['class' => '']) }}
                                {{
                                    Form::select('unit_type_id_seal_machine_pouch', $unit_types, $value = !empty($suppliers->first()->unit_type_id_seal_machine_pouch) ? $suppliers->first()->unit_type_id_seal_machine_pouch : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                    </div>
                </div>  

                <!-- Fill-Seal Machine Bottle-->
                <div class="card-header row ml-0">
                    <i class="tim-icons icon-paper mt-1 mr-2"></i> <b>{{ Form::label('fill_seal_machine_bottle', 'Fill-Seal Machine Bottle', ['class' => '']) }} </b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('has_seal_machine_bottle', 'Has Seal Machine Bottle', ['class' => '']) }}
                                {{
                                    Form::select('has_seal_machine_bottle', $yes_no, $value = !empty($suppliers->first()->has_seal_machine_bottle) ? $suppliers->first()->has_seal_machine_bottle : '', 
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
                            <div class="form-group m-form__group">
                                {{ Form::label('number_capacity_seal_manual', 'Capacity Seal Manual', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_capacity_seal_manual', $value = !empty($suppliers->first()->number_capacity_seal_manual) ? $suppliers->first()->number_capacity_seal_manual : '', 
                                    $attributes = array(
                                        'id' => 'number_capacity_seal_manual',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('unit_type_id_seal_manual', 'Unit', ['class' => '']) }}
                                {{
                                    Form::select('unit_type_id_seal_manual', $unit_types, $value = !empty($suppliers->first()->unit_type_id_seal_manual) ? $suppliers->first()->unit_type_id_seal_manual : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                    </div>
                </div> 

                <!-- Batches and Production-->
                <div class="card-header row ml-0">
                    <i class="tim-icons icon-paper mt-1 mr-2"></i> <b>{{ Form::label('batches_productions', 'Batches and Production', ['class' => '']) }} </b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_bacth_per_shift', 'Num. Batch per Shift', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_bacth_per_shift', $value = !empty($suppliers->first()->number_bacth_per_shift) ? $suppliers->first()->number_bacth_per_shift : '', 
                                    $attributes = array(
                                        'id' => 'number_bacth_per_shift',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 5,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_shifts_per_day', 'Num. Shifts per Day', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_shifts_per_day', $value = !empty($suppliers->first()->number_shifts_per_day) ? $suppliers->first()->number_shifts_per_day : '', 
                                    $attributes = array(
                                        'id' => 'number_shifts_per_day',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 5,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_week_production', 'Num. Week Production', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_week_production', $value = !empty($suppliers->first()->number_week_production) ? $suppliers->first()->number_week_production : '', 
                                    $attributes = array(
                                        'id' => 'number_week_production',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 7,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_quality_check_officer', 'Num. Quality Check Officer', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_quality_check_officer', $value = !empty($suppliers->first()->number_quality_check_officer) ? $suppliers->first()->number_quality_check_officer : '', 
                                    $attributes = array(
                                        'id' => 'number_quality_check_officer',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 9999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                    </div>
                </div> 

                <!-- Logistics and Milks -->
                <div class="card-header row ml-0">
                    <i class="tim-icons icon-paper mt-1 mr-2"></i> <b>{{ Form::label('logistics_milks', 'Logistics and Milks', ['class' => '']) }} </b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('delivery_vehicle_id', 'Delivery Vehicles', ['class' => '']) }}
                                {{
                                    Form::select('delivery_vehicle_id', $delivery_types, $value = !empty($suppliers->first()->delivery_vehicle_id) ? $suppliers->first()->delivery_vehicle_id : '', 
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
                                {{ Form::label('avg_raw_milk_accepted', 'Avg. Raw Milk Accepted', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'avg_raw_milk_accepted', $value = !empty($suppliers->first()->avg_raw_milk_accepted) ? $suppliers->first()->avg_raw_milk_accepted : '', 
                                    $attributes = array(
                                        'id' => 'avg_raw_milk_accepted',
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
                                {{ Form::label('avg_raw_milk_mfp_allotment', 'Avg. Raw Milk MFP Allotment', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'avg_raw_milk_mfp_allotment', $value = !empty($suppliers->first()->avg_raw_milk_mfp_allotment) ? $suppliers->first()->avg_raw_milk_mfp_allotment : '', 
                                    $attributes = array(
                                        'id' => 'avg_raw_milk_mfp_allotment',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 99999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                    </div>
                </div> 

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">

                <!-- Manpower -->
                <div class="card-header row ml-0">
                    <i class="tim-icons icon-single-02 mt-1 mr-2"></i> <b>{{ Form::label('manpower', 'Manpower', ['class' => '']) }} </b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_coop', 'Num. Coop', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_coop', $value = !empty($suppliers->first()->number_coop) ? $suppliers->first()->number_coop : '', 
                                    $attributes = array(
                                        'id' => 'number_coop',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_member', 'Num. Member', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_member', $value = !empty($suppliers->first()->number_member) ? $suppliers->first()->number_member : '', 
                                    $attributes = array(
                                        'id' => 'number_member',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_farmworker', 'Num. Farm Worker', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_farmworker', $value = !empty($suppliers->first()->number_farmworker) ? $suppliers->first()->number_farmworker : '', 
                                    $attributes = array(
                                        'id' => 'number_farmworker',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_plantworker', 'Num. Plant Worker', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_plantworker', $value = !empty($suppliers->first()->number_plantworker) ? $suppliers->first()->number_plantworker : '', 
                                    $attributes = array(
                                        'id' => 'number_plantworker',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('number_oncall', 'Num. Oncall', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'number_oncall', $value = !empty($suppliers->first()->number_oncall) ? $suppliers->first()->number_oncall : '', 
                                    $attributes = array(
                                        'id' => 'number_oncall',
                                        'class' => 'form-control',
                                        'min' => 0,
                                        'max' => 999,
                                    )) 
                                }}
                                <span class="m-form__help text-danger">
                                </span>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>

{{ Form::close() }}