@extends('employee.employeelayouts.app')

@section('main-content')

<!-- MAIN -->

<style>
    .box-header {
        color: #444;
        display: block;
        padding: 0px;
        position: relative;
    }
    .tab-pane {
        padding: 15px 15px 10px 15px;
    }

    .error {

        color: #fb3b37 !important;

        font-weight: 700 !important;

        text-align: left !important;

    }

    .error.form-control {

        border-color: #fb3b37;

    }

@media (max-width:991px) {
    .form-tab label{padding-left: 15px;}
}
@media (max-width: 480px) {
  .form-tab {
    margin-bottom: 0px;
  }
}

</style>


<section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('/employee/empcountry')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Country Add</h3>
            </div>
        </div>
    </section>

<div class="main">

    <!-- MAIN CONTENT -->

    <div class="main-content">

    <div class="container-fluid">
          
          <div class="panel">

              <div class="panel-body">

                  <div class="panel-body-form">

                    <div id="exTab2" class="tab-form box-header">

                    <div class="col-md-12">


                        <!--                                 <ul class="nav nav-tabs nav-justified">

                                    <li class="active"><a href="#1" data-toggle="tab">Bank Info</a></li>

                                    <li><a href="#2" data-toggle="tab">Branch Info</a></li>

                                 </ul>-->



                        <form role="form" method="post" id="saveBank" action="{{route('empcountry.store')}}">

                            {{csrf_field()}}

                            <div class="tab-content">

                                <input type="hidden" class="form-control" name="random" value="{{time().'-'.rand(9999,1000)}}">



                                <div class="form-tab {{ $errors->has('name') ? ' has-error' : '' }}">

                                    <label class="col-md-4">Name : <span class="star-required"></span></label>

                                    <div class="col-md-6">

                                        <div class="row">

                                            <div class="col-md-8">

                                                <input type="text" class="form-control name1" name="name" required>

                                                @if ($errors->has('name'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('name') }}</strong>

                                                </span>

                                                @endif

                                            </div>

                                            <div class="col-lg-1 purchase_estimate_date-asteriskname1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                        </div>

                                    </div>

                                </div>



                                <div class="form-tab {{ $errors->has('code') ? ' has-error' : '' }}">

                                    <label class="col-md-4">Code : <span class="star-required"></span></label>

                                    <div class="col-md-6">

                                        <div class="row">

                                            <div class="col-md-8">

                                                <input type="text" class="form-control name2" name="code" required>

                                                @if ($errors->has('code'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('code') }}</strong>

                                                </span>

                                                @endif

                                            </div>

                                            <div class="col-lg-1 purchase_estimate_date-asteriskname2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                        </div>

                                    </div>

                                </div>

                                <!--<div class="form-tab {{ $errors->has('countryid') ? ' has-error' : '' }} {{ $errors->has('countryid') ? ' has-error' : '' }}">-->

                                <!--   <label class="col-md-3">Country ID : <span class="star-required">*</span></label>-->

                                <!--   <div class="col-md-7">-->

                                <!--      <div class="row">-->

                                <!--         <div class="col-md-4">-->

                                <!--             <input type="tel" class="form-control fsc-input routingnumber"  id="countryid"  name="countryid" maxlength="15">-->

                                <!--            @if ($errors->has('routingnumber'))-->

                                <!--            <span class="help-block">-->

                                <!--            <strong>{{ $errors->first('routingnumber') }}</strong>-->

                                <!--            </span>-->

                                <!--            @endif-->

                                <!--            <div class="telError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>-->

                                <!--         </div>-->

                                <!--      </div>-->

                                <!--   </div>-->

                                <!--</div>-->









                            </div>

                            </div>
                                    
                            <div class="modal-footer">

                                <div class="col-xs-12">

                                    <div class="btn-box">
                                        <ul>
                                            <li><button type="submit" class="primary1 btn-primary1 btn_new_save" id="primary1" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                            <li><a href="{{url('/employee/empcountry')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                                   

                        </form>



                    </div>



                </div>



            </div>

        </div>

    </div>



</div>





<script>
    //$("#routingnumber").mask("(999) 999-9999");

    //$("#contactnumber").mask("(999) 999-9999");

    //$("#ext1").mask("99999");

    //$("#ext2").mask("99999");

    //$("#zip").mask("99999");

    $("#cont_telephone_number1").mask("(999) 999-9999");

    $("#cont_telephone_number2").mask("(999) 999-9999");

    $("#cont_telephone_ext1").mask("99999");

    $("#cont_telephone_ext2").mask("99999");
</script>



<script>
    $(document).ready(function()

        {

            $(document).on('change', '.countryId', function()

                {

                    var id = $(this).val();

                    if (id == 'USA')

                    {

                        $(".phone").mask("(999)-999-9999");



                        $("#routingnumber").mask("(999)-999-9999");

                        $("#contactnumber").mask("(999)-999-9999");



                        $("#fax").mask("(999)-999-9999");

                        $("#zip").mask("99999");

                        $("#ext1").mask("99999");

                        $("#ext2").mask("99999");





                    } else if (id == 'IND')

                    {

                        $("#routingnumber").mask("99999 99999");

                        $("#contactnumber").mask("99999 99999");



                        $("#fax").mask("99999 99999");

                        $("#zip").mask("999999");

                        $("#ext1").mask("999999");

                        $("#ext2").mask("999999");

                    }

                });

        });





    var dat2 = $('#ext1').val();

    $('#telephone_type1').on('change', function() {

        if (this.value == 'Office')

        {

            document.getElementById('ext1').removeAttribute('readonly');

            $('#ext1').val();

        } else

        {

            document.getElementById('ext1').readOnly = true;

            $('#ext1').val('');

        }

    });
</script>

<script>
    var dat2 = $('#ext2').val();

    $('#telephone_type2').on('change', function()

        {

            if (this.value == 'Office')

            {

                document.getElementById('ext2').removeAttribute('readonly');

                $('#ext2').val();

            } else

            {

                document.getElementById('ext2').readOnly = true;

                $('#ext2').val('');

            }

        });
</script>



<script>
    var dat2 = $('#cont_telephone_ext1').val();

    $('#cont_telephone_type1').on('change', function()

        {

            if (this.value == 'Office')

            {

                document.getElementById('cont_telephone_ext1').removeAttribute('readonly');

                $('#cont_telephone_ext1').val();

            } else

            {

                document.getElementById('cont_telephone_ext1').readOnly = true;

                $('#cont_telephone_ext1').val('');

            }

        });
</script>

<script>
    var dat2 = $('#cont_telephone_ext2').val();

    $('#cont_telephone_type2').on('change', function()

        {

            if (this.value == 'Office')

            {

                document.getElementById('cont_telephone_ext2').removeAttribute('readonly');

                $('#cont_telephone_ext2').val();

            } else

            {

                document.getElementById('cont_telephone_ext2').readOnly = true;

                $('#cont_telephone_ext2').val('');

            }

        });
</script>



<script type="text/javascript">
    $(document).ready(function() {

        var maxField = 5;

        //Input fields increment limitation

        var addButton = $('#add_row1');

        //Add button selector

        var wrapper = $('.comm_tabs_main');

        //Input field wrapper

        var fieldHTML = "<div class='comm_tabs'><div class='comm_tab comm_state_main'><label>State</label><select name='bond_state[]' id='bond_state2' class='form-control' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='comm_tab comm_type'><label>Type of Bond</label><input type='text' name='type_of_bond[]' id='type_of_bond2' class='form-control-insu' placeholder='Type of Bond'></div><div class='comm_tab comm_obilgee_name'><label>Obilgee Name</label><input type='text' name='obilgee_name[]' id='obilgee_name2' class='form-control-insu' placeholder='Obilgee Name'></div><div class='comm_tab comm_commission'><label>Commission Rate</label><input type='text' class='form-control-insu'  name='commission_rate[]' id='commission_rate2' placeholder='Commission Rate'></div><div class='comm_remove'><input name='insid[] value='' type='hidden' placeholder='' id='insid' class='textonly form-control' /><button type='button' id='delete_row1' class='comm_removebtn btn-danger'>Remove</button></div>";

        //New input field html 

        var x = 1;

        //Initial field counter is 1

        $(addButton).click(function() {

                //Once add button is clicked

                if (x < maxField) {

                    //Check maximum number of input fields

                    x++;

                    //Increment field counter

                    $(wrapper).append(fieldHTML);

                    // Add field html

                }

            }

        );

        $(wrapper).on('click', '#delete_row1', function(e) {

                //Once remove button is clicked

                e.preventDefault();

                $(this).parent().parent('div').remove();

                //Remove field html

                // $(this).parent().parent('div').remove();

                x--;

                //Decrement field counter

            }

        );

    });
</script>

<script type="text/javascript">
    $(document).ready(function() {

        var maxField = 5;

        //Input fields increment limitation

        var addButton = $('#add_row');

        //Add button selector

        var wrapper = $('.insu_tabs');

        //Input field wrapper

        var fieldHTML = "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";

        //New input field html 

        var x = 1;

        //Initial field counter is 1

        $(addButton).click(function() {

                //Once add button is clicked

                if (x < maxField) {

                    //Check maximum number of input fields

                    x++;

                    //Increment field counter

                    $(wrapper).append(fieldHTML);

                    // Add field html

                }

            }

        );

        $(wrapper).on('click', '#delete_row', function(e) {

                //Once remove button is clicked

                e.preventDefault();

                $(this).parent().parent('div').remove();

                //Remove field html

                // $(this).parent().parent('div').remove();

                x--;

                //Decrement field counter

            }

        );

    });
</script>











<script>
    $('select').on('change', function() {

        $('#text1').val(this.value);

    });

    jQuery(function($) {

        var input = $('input,textarea,select');

        input.on('keydown', function() {

            var key = event.keyCode || event.charCode || event.which;



            if (key == 8 || key == 46) {

                $('#text1').val(key);

            } else {

                $('#text1').val(key);

            }

        });

    });

    $(document).ready(function() {

        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {

            var currentTab = $(e.target).text(); // get current tab

            var vf = $('#text1').val(); //alert(vf);

            var current_tab = e.target;

            var previousTab = $(e.relatedTarget).text();

            var target = $(e.relatedTarget).attr("href");

            $('.no-button').eq(0).attr('href', target);

            var href = $('.no-button').attr('href');



            if (target == href) {

                if (vf)

                { // alert('2');

                    $("#alerts").modal({

                        //		show: true,

                    });



                } else

                {



                }

            } else

            {

            }



        });

    });



    $(function() {

        $('#login-form-link').click(function(e) {

            $("#login-form").delay(100).fadeIn(100);

            $("#register-form").fadeOut(100);

            $('#register-form-link').removeClass('active');

            $(this).addClass('active');

            e.preventDefault();

        });

        $('#register-form-link').click(function(e) {

            $("#register-form").delay(100).fadeIn(100);

            $("#login-form").fadeOut(100);

            $('#login-form-link').removeClass('active');

            $(this).addClass('active');

            e.preventDefault();

        });



    });

    $(document).on('click', '.no-button', function() {

        var href = $(this).attr('href');

        var $link = $('li.active a[data-toggle="tab"]');

        $link.parent().removeClass('active');

        var tabLink = $link.attr('href'); //alert(tabLink);

        $('#alerts').modal('hide');

        $('#exTab2 a[href="' + href + '"]').tab('show');



    });
</script>



<script>
    $(function() {

        $('.primary1').click(function() { //alert(newopt);

            $.ajax({

                type: "post",

                url: "{{route('insurance.store')}}",

                dataType: "json",

                data: $('#adminform').serialize(),

                success: function(data) {

                    $('#alerts').modal('hide');

                    //            $('#alertss').modal('show');

                    var vf = $('#text1').val('');

                    // $("#adminform").load(" #adminform > *");

                },

                error: function(data) {

                    $('#alerts').modal('hide');

                    //            $('#alertss1').modal('show');

                }

            });



            //$('#myModal2').modal('hide');

        });

    });
</script>

<script type="text/javascript">
    $(document).ready(function() {

        $("#button").click(function() {

            location.reload(true);

        });

    });

    $("input[name='contactnumber']").keyup(function() {

        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    });
</script>



<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>



<script type="text/javascript">
    $(document).ready(function()

        {

            $('#saveBank').validate({ // initialize the plugin

                rules: {

                    bankname: {

                        required: true,

                    },

                    bankaddress: {

                        required: true,

                    },

                    routingnumber: {

                        required: true,

                        number: true,

                    },

                    bankwebsite: {

                        required: true,

                    },

                    contactnumber: {

                        required: true,

                    },

                },

                messages: {

                    bankname: {

                        required: "The bankname field is required.",

                    },

                    bankaddress: {

                        required: "The bankaddress field is required.",

                    },

                    routingnumber: {

                        required: "The routingnumber field is required.",

                        pattern: "Please enter numbers only",

                    },

                    bankwebsite: {

                        required: "The bankwebsite field is required.",

                    },

                    contactnumber: {

                        required: "The contactnumber field is required.",

                    },

                },

            });

        });
</script>

<script type="text/javascript">
    function isNumberKey(evt) {

        var charCode = (evt.which) ? evt.which : event.keyCode

        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;

        return true;

    }

 $('.name1').keyup(function(e) {
        $('.purchase_estimate_date-asteriskname1').hide();
    });
    $('.name2').keyup(function(e) {
        $('.purchase_estimate_date-asteriskname2').hide();
    });   
</script>

@endsection()