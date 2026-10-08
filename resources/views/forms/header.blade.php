@if ( $segment == 'edit' )
    {{ Form::open(array('url' => 'developers/menus/headers/update/'.$headers->first()->id, 'name' => 'header_form', 'method' => 'PUT')) }} {{-- headers_id --}}
@else
    {{ Form::open(array('url' => 'developers/menus/headers/store', 'name' => 'header_form', 'method' => 'POST')) }}
@endif
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header row ml-0">
                    <div class="col-10 text-left">
                        <div class="row">
                            <h5 class="card-title ">Header Basic Information </h5>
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
                                    Form::text($name = 'code', $value = !empty($headers->first()->code) ? $headers->first()->code : '', 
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
                                    Form::text($name = 'name', $value = !empty($headers->first()->name) ? $headers->first()->name : '', 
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
                        <div class="col-md-12">
                            <div class="form-group m-form__group required">
                                {{ Form::label('description', 'Description', ['class' => '']) }}
                                {{ 
                                    Form::textarea($name = 'description', $value =  !empty($headers->first()->description) ? $headers->first()->description : '', 
                                    $attributes = array(
                                        'id' => 'description',
                                        'class' => 'form-control',
                                        'placeholder' => 'Description',
                                        'rows' => 5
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