!function($) {
    "use strict";

    var milk_feeding = function() {
        this.$body = $("body");
    };

    var $required = 0; var files = []; var filesName = [];

    milk_feeding.prototype.validate = function($form, $required)
    {   
        $required = 0;

        $.each(this.$body.find("input[type='date'], input[type='text'], select, textarea"), function(){
               
            if (!($(this).attr("name") === undefined || $(this).attr("name") === null)) {
                if($(this).hasClass("required")){
                    if($(this).is("[multiple]")){
                        if( !$(this).val() || $(this).find('option:selected').length <= 0 ){
                            $(this).closest(".form-group").find(".m-form__help").text("this field is required.");
                            $required++;
                        }
                    } else if($(this).val()=="" || $(this).val()=="0"){
                        if(!$(this).is("select")) {
                            $(this).closest(".form-group").find(".m-form__help").text("this field is required.");
                            $required++;
                        } else {
                            $(this).closest(".form-group").find(".m-form__help").text("this field is required.");
                            $required++;                                          
                        }
                    } 
                }
            }
        });

        return $required;
    },

    milk_feeding.prototype.required_fields = function() {
        
        $.each(this.$body.find(".form-group"), function(){
            if ($(this).hasClass('required')) {       
                var $input = $(this).find("input[type='date'], input[type='text'], select, textarea");
                if ($input.val() == '') {
                    $(this).find('.m-form__help').text('this field is required.');       
                }
                $input.addClass('required');
            } else {
                $(this).find("input[type='text'], select, textarea").removeClass('required');
            } 
        });

    },

    milk_feeding.prototype.do_uploads = function($id) {
        var data = new FormData();
        $.each(files, function(key, value)
        {   
            data.append(key, value);
        }); 
        
        console.log(data);
        $.ajax({
            type: "POST",
            url: base_url + 'applications/uploads?files=copyrights&id=' + $id,
            data: data,
            cache: false,
            processData: false,
            contentType: false,
            success: function (data) {
                console.log(data);                       
            }
        });

        return true;
    },

    milk_feeding.prototype.init = function()
    {   
        /*
        | ---------------------------------
        | # select, input, and textarea on change or keyup remove error
        | ---------------------------------
        */
        this.$body.on('keypress', '.numeric-double', function (event) {
            var $this = $(this);
            if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
                ((event.which < 48 || event.which > 57) &&
                    (event.which != 0 && event.which != 8))) {
                event.preventDefault();
            }
    
            var text = $(this).val();
            if ((event.which == 46) && (text.indexOf('.') == -1)) {
                setTimeout(function () {
                    if ($this.val().substring($this.val().indexOf('.')).length > 3) {
                        $this.val($this.val().substring(0, $this.val().indexOf('.') + 3));
                    }
                }, 1);
            }
    
            if ((text.indexOf('.') != -1) &&
                (text.substring(text.indexOf('.')).length > 2) &&
                (event.which != 0 && event.which != 8) &&
                ($(this)[0].selectionStart >= text.length - 2)) {
                event.preventDefault();
            }
        });

        this.$body.on('change', 'select, input', function (e) {
            e.preventDefault();
            var self = $(this);
            self.closest(".form-group").find(".m-form__help").text("");
        });
        this.$body.on('dp.change', '.date-picker, .time-picker', function (e){
            e.preventDefault();
            var self = $(this);
            $(this).closest(".form-group").find(".m-form__help").text("");
        });
        this.$body.on('keyup', 'input, textarea', function (e) {
            e.preventDefault();
            var self = $(this);
            $(this).closest(".form-group").find(".m-form__help").text("");
        });
        this.$body.on('blur', 'input, textarea, select', function (e) {
            e.preventDefault();
            var self = $(this);
            self.closest(".form-group").find(".m-form__help").text("");
        });
        this.$body.on('changeDate', 'input[type="date"]', function (e){
            e.preventDefault();
            var self = $(this);
            self.closest(".form-group").find(".m-form__help").text("");
        });

        this.$body.on('click', '.toggle-crud', function (e){
            e.preventDefault();
            var $self = $(this);
            var $icon = $self.find('i.la');
            var $parent = $self.closest('.m-checkbox-list');
                $icon.toggleClass("la-plus la-minus");
                $parent.find('.toggle-crud-info').toggleClass('hidden display');   
        });

        this.$body.on('click', '.submit-btn', function (e){
            e.preventDefault();
            var $self = $(this);
            var $form = $('form[name="milk_feeding_form"]');
            var $error = $.milk_feeding.validate($form, 0);

            if ($error != 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong!',
                    confirmButtonColor: '#51bcda',
                    confirmButtonClass: "btn btn-info btn-focus m-btn m-btn--pill m-btn--air m-btn--custom",
                    buttonsStyling: true
                })
                window.onkeydown = null;
                window.onfocus = null;   
                $.milk_feeding.required_fields();
            } else {
                $self.prop('disabled', true).html('wait.....').addClass('m-btn--custom m-loader m-loader--light m-loader--right');
                $.ajax({
                    type: $form.attr('method'),
                    url: $form.attr('action'),
                    data: $form.serialize(),
                    success: function(response) {
                        var data = $.parseJSON(response);   
                        console.log(data);
                        if (data.icon == 'success') {
                            setTimeout(function () {
                                $self.html('<i class="la la-save"></i> Save Changes').removeClass('m-loader m-loader--right m-loader--light').attr('disabled', false);
                                Swal.fire({
                                    icon: data.icon,
                                    title: data.title,
                                    text: data.text,
                                    confirmButtonColor: data.btncolor,
                                    confirmButtonClass: "btn " + data.class + " btn-focus m-btn m-btn--pill m-btn--air m-btn--custom",
                                    buttonsStyling: true,
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        if ($form.find("input[name='method']").val() == 'add') {
                                            //window.location.replace(base_url + 'memberships/users/roles');
                                        }
                                    }
                                });
                            }, 500 + 300 * (Math.random() * 5));
                        } else {
                            $self.html('<i class="la la-save"></i> Save Changes').removeClass('m-loader m-loader--right m-loader--light').attr('disabled', false);
                            Swal.fire({
                                icon: data.icon,
                                title: data.title,
                                text: data.text,
                                showCancelButton: false,
                                closeOnConfirm: true,
                                confirmButtonColor: data.btncolor,
                                buttonsStyling: true,
                                confirmButtonClass: "btn " + data.class + " btn-focus m-btn m-btn--pill m-btn--air m-btn--custom",
                            });
                        }
                    }, 
                    complete: function() {
                        window.onkeydown = null;
                        window.onfocus = null;
                    }
                });
            }
        });

        this.$body.on('change', '.regCode', function (e){
            e.preventDefault();
            var self = $(this).val(); //regCode not region_id
            
            if (self != '') {
                $.milk_feeding.reload_province(self);
                $.milk_feeding.reload_municipality();
                $.milk_feeding.reload_barangay();
                var formGroup = $('#provCode').closest('.form-group');
                    formGroup.find('select').prop('disabled', false);
                    formGroup.find('select').val('').attr('selected','selected');
            }
        });

        //selectpicker province
        this.$body.on('change', '.provCode', function (e){
            e.preventDefault();
            var self = $(this).val(); //provCode not province_id
            
            if (self != '') {
                $.milk_feeding.reload_municipality(self);
                var formGroup = $('#citymunCode').closest('.form-group');
                    formGroup.find('select').prop('disabled', false);
                    formGroup.find('select').val('').attr('selected','selected');
            }
        });

        //selectpicker municipality
        this.$body.on('change', '.citymunCode', function (e){
            e.preventDefault();
            var self = $(this).val(); //citymunCode not municipality_id
            
            if (self != '') {
                $.milk_feeding.reload_barangay(self);
                var formGroup = $('#brgyCode').closest('.form-group');
                    formGroup.find('select').prop('disabled', false);
                    formGroup.find('select').val('').attr('selected','selected');
            }
        });

        this.$body.on('click', 'input[type="checkbox"][name="headers[]"]', function (e){
            var self = $(this);
            var parent = self.parents('.m-accordion__item');

            if (self.is(":checked")) {
                parent.find('input[type="checkbox"]').prop('checked', true);
            } else {
                parent.find('input[type="checkbox"]').prop('checked', false);
            }
        });

        this.$body.on('click', 'input[type="checkbox"][name="modules[]"]', function (e){
            var self = $(this);
            var submodules = $('input[type="checkbox"][module="' + self.val() + '"]');
            
            if (self.is(":checked")) {
                $.each(submodules, function(){
                    var submodule = $(this);
                    submodule.prop('checked', true);
                    $('input[type="checkbox"][submodule="' + submodule.val() + '"]').prop('checked', true);
                });
            } else {
                $.each(submodules, function(){
                    var submodule = $(this);
                    submodule.prop('checked', false);
                    $('input[type="checkbox"][submodule="' + submodule.val() + '"]').prop('checked', false);
                });
            }
        });
        
        this.$body.on('click', 'input[type="checkbox"][name="sub_modules[]"]', function (e){
            var self = $(this);

            if (self.is(":checked")) {
                $('input[type="checkbox"][submodule="' + self.val() + '"]').prop('checked', true);
            } else {
                $('input[type="checkbox"][submodule="' + self.val() + '"]').prop('checked', false);
            }
        });

        this.$body.on('change', '#number_beneficiaries, #number_feedings_days', updateMilkVolume);

        this.$body.on('change', '#number_beneficiaries, #number_feedings_days, #milk_price', updateMilkFund);

        //this.$body.on('input', '#milk_funds', updateAdminFee);
    }

    milk_feeding.prototype.reload_province = function($regCode) 
    {   
        var $province = $('#provCode');
            $province.find('option').remove();

        $.ajax({
            type: "GET",
            url: base_url + 'systems/programs/milk-feedings/reload-province/' + $regCode,
            success: function(response) {
                var data = JSON.parse(response);
                console.log(data);
                $province.append('<option value="0">No selected</option>');
                $.each(data.provinces, function(i, item) {
                    $province.append('<option value="' + item.provCode + '">' + item.provDesc + '</option>');  
                });
                $province.selectpicker('refresh');
            } 
        });
        $.milk_feeding.required_fields();
    },

    milk_feeding.prototype.reload_municipality = function($provCode) 
    {   
        var $municipality = $('#citymunCode');
            $municipality.find('option').remove();
        $.ajax({
            type: "GET",
            url: base_url + 'systems/programs/milk-feedings/reload-municipality/' + $provCode,
            success: function(response) {
                var data = JSON.parse(response);
                console.log(data);
                $municipality.append('<option value="0">No selected</option>');
                $.each(data.municipalities, function(i, item) {
                    $municipality.append('<option value="' + item.citymunCode + '">' + item.citymunDesc + '</option>');  
                }); 
                $municipality.selectpicker('refresh');
            } 
        });
        $.milk_feeding.required_fields();
    },

    milk_feeding.prototype.reload_barangay = function($citymunCode) 
    {   
        var $barangay = $('#brgyCode');
            $barangay.find('option').remove();
        $.ajax({
            type: "GET",
            url: base_url + 'systems/programs/milk-feedings/reload-barangay/' + $citymunCode,
            success: function(response) {
                var data = JSON.parse(response);
                console.log(data);
                $barangay.append('<option value="0">No selected</option>');
                $.each(data.barangays, function(i, item) {
                    $barangay.append('<option value="' + item.brgyCode + '">' + item.brgyDesc + '</option>');  
                });
                $barangay.selectpicker('refresh');
            } 
        });
        $.milk_feeding.required_fields();
    },

    //init milk_feeding
    $.milk_feeding = new milk_feeding, $.milk_feeding.Constructor = milk_feeding

}(window.jQuery),

//initializing milk_feeding
function($) {
    "use strict";
    $.milk_feeding.required_fields();
    $.milk_feeding.init();
}(window.jQuery);

function updateMilkVolume() {
    const beneficiaries = parseInt($('#number_beneficiaries').val(), 10);
    const feedingDays = parseInt($('#number_feedings_days').val(), 10);

    if (!isNaN(beneficiaries) && !isNaN(feedingDays)) {
        const volume = beneficiaries * feedingDays * 0.2;
        $('#milk_volume').val(volume);
    } else {
        $('#milk_volume').val('');
    }
}

function updateMilkFund() {
    const beneficiaries = parseInt($('#number_beneficiaries').val(), 10);
    const feedingDays = parseInt($('#number_feedings_days').val(), 10);
    const milkPrice = parseInt($('#milk_price').val(), 10);

    if (!isNaN(beneficiaries) && !isNaN(feedingDays) && !isNaN(milkPrice)) {
        const volume = beneficiaries * feedingDays * milkPrice;
        $('#milk_funds').val(volume);
    } else {
        $('#milk_funds').val('');
    }

    updateAdminFee();
}

function updateAdminFee() {
    const milkFund = parseInt($('#milk_funds').val(), 10);

    if (!isNaN(milkFund)) {
        const volume = milkFund * 0.02;
        $('#admin_fee').val(volume);
    } else {
        $('#admin_fee').val('');
    }

    updateTotalFund();
}

function updateTotalFund() {
    const milkFund = parseInt($('#milk_funds').val(), 10);
    const adnminFee = parseInt($('#admin_fee').val(), 10);

    if (!isNaN(milkFund) && !isNaN(adnminFee)) {
        const volume = milkFund + adnminFee;
        $('#total_funds').val(volume);
    } else {
        $('#total_funds').val('');
    }
}