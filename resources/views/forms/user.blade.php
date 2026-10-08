@if ( $segment == 'edit' )
    {{ Form::open(array('url' => 'memberships/users/accounts/update/'.$users->first()->id, 'name' => 'user_form', 'method' => 'PUT')) }} {{-- users_id --}}
@else
    {{ Form::open(array('url' => 'memberships/users/accounts/store', 'name' => 'user_form', 'method' => 'POST')) }}
@endif
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header row ml-0">
                    <div class="col-10 text-left">
                        <div class="row">
                            <h5 class="card-title ">User Basic Information </h5>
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
                            <span class="m-form__help text-danger"></span>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group m-form__group required">
                                {{ Form::label('code', 'Code', ['class' => '']) }}
                                {{ 
                                    Form::text($name = 'code', $value = !empty($users->first()->code) ? $users->first()->code : '', 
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
                        <div class="col-md-3">
                            <div class="form-group m-form__group required">
                                {{ Form::label('name', 'Name', ['class' => '']) }}
                                {{ 
                                    Form::text($name = 'name', $value = !empty($users->first()->name) ? $users->first()->name : '', 
                                    $attributes = array(
                                        'id' => 'name',
                                        'class' => 'form-control',
                                        'placeholder' => 'Name'
                                    )) 
                                }}
                                <span class="m-form__help text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                {{ Form::label('mobile_number', 'Mobile Number', ['class' => '']) }}
                                {{ 
                                    Form::number($name = 'mobile_number', $value = !empty($users->first()->mobile_number) ? $users->first()->mobile_number : '', 
                                    $attributes = array(
                                        'id' => 'mobile_number',
                                        'class' => 'form-control',
                                        'placeholder' => 'Mobile Number'
                                    )) 
                                }}
                                <span class="m-form__help text-danger"></span>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group m-form__group required">
                                {{ Form::label('email', 'Email', ['class' => '']) }}
                                {{ 
                                    Form::text($name = 'email', $value = !empty($users->first()->email) ? $users->first()->email : '', 
                                    $attributes = array(
                                        'id' => 'email',
                                        'class' => 'form-control',
                                        'placeholder' => 'Email'
                                    )) 
                                }}
                                <span class="m-form__help text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group required">
                                {{ Form::label('username', 'Username', ['class' => '']) }}
                                {{ 
                                    Form::text($name = 'username', $value = !empty($users->first()->username) ? $users->first()->username : '', 
                                    $attributes = array(
                                        'id' => 'username',
                                        'class' => 'form-control',
                                        'placeholder' => 'Username'
                                    )) 
                                }}
                                <span class="m-form__help text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group required">
                                {{ Form::label('password', 'Password', ['class' => '']) }}
                                <input type="password" value="{{ !empty($users->first()->password) ? $users->first()->password : '' }}" id="password" name="password" class="form-control" placeholder="Password">
                                <span class="m-form__help text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group required">
                                {{ Form::label('type', 'Type', ['class' => '']) }}
                                {{
                                    Form::select('type', $roles, $value = !empty($users->first()->type) ? $users->first()->type : '', 
                                        [
                                            'class' => 'form-control selectpicker',
                                            'data-live-search' => 'true'
                                        ])
                                }}
                                <span class="m-form__help text-danger"></span>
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