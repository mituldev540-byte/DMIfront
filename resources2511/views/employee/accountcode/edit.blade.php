@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>
	.select2-container--default .select2-selection--single {height: 30px !important;}
	.select2-container--default .select2-selection--single .select2-selection__arrow {top: 0px !important;}
	@media (max-width:991px) {
		section.content-header.page-title h1 {text-align: center;width: 100%;}
	}
.modal {
    overflow-y: auto !important;
}


</style>

<div class="main">
    
    <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/empaccountcode')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Edit Account Code</h3>
            </div>
        </div>
    </section>
    <section class="main-content">
        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body">

                    <div class="row">
                        <div class="col-xs-12">
                            <div class="box box-success">
                                <div class="box-header">
                            <div class="box-tools pull-right">
                            </div>
                            </div>
                                <div class="col-xs-12" style="padding-bottom: 15px;">
                                    <form method="post" action="{{route('empaccountcode.update',$accountcode->id)}}" class="form-horizontal" enctype="multipart/form-data">
                                        {{csrf_field()}} {{method_field('PATCH')}}
                                        
                                        <div class="form-group {{ $errors->has('accountcode') ? ' has-error' : '' }}">
                                            <label class="control-label col-lg-4 col-md-3">Account # : </label>
                                            <div class="col-lg-6 col-md-8">
                                                <input class="form-control" id="accountcode" name="accountcode" value="{{$accountcode->accountcode}}">
                                                @if ($errors->has('accountcode'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('accountcode') }}</strong>
                                                        </span>
                                                    @endif
                                            </div>
                                        </div>
                                        <div class="form-group {{ $errors->has('account_name') ? ' has-error' : '' }}">
                                            <label class="control-label col-lg-4 col-md-3">Account Code Name : </label>
                                            <div class="col-lg-6 col-md-8">
                                                <input name="account_name" type="text" id="account_name" class="form-control p-l-10" value="{{$accountcode->account_name}}" />                                                            
                                                @if ($errors->has('account_name'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('account_name') }}</strong>
                                                        </span>
                                                    @endif
                                            </div>
                                        </div>
                                        <?php $typeofaccount = DB::table('typeofaccount')->orderby('name','ASC')->get(); ?>
                                        <div class="form-group {{ $errors->has('account_belongs_to') ? ' has-error' : '' }}">
                                            <label class="control-label col-lg-4 col-md-3">Type Of Account: </label>
                                            <div class="col-lg-6 col-md-6  col-xs-6">
                                                <select class="form-control" name="account_belongs_to" id="account_belongs_to">
                                                    <option value="">Select</option>
                                                    @foreach ($typeofaccount as $account)
                                                    <option value="{{ $account->name }}" @if($accountcode->account_belongs_to==$account->name) selected @endif id="pername_{{$account->id}}" >{{ $account->name }}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('account_belongs_to'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('account_belongs_to') }}</strong>
                                                        </span>
                                                    @endif
                                            </div>
                                            <div class="col-md-2 col-xs-2 pm-btn" style="display: flex;">
                                                <a href="#" data-toggle="modal" data-target="#addaccounttype" class="redius btn btn-primary" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
                                                <a href="#" data-toggle="modal" data-target="#listaccounttype" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>      
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="col-xs-12">								
                                                <div class="btn-box">
                                                    <ul>
                                                        <li><input class="btn_new_save" type="submit" name="submit" value="Save" style="margin:0px;"></li>
                                                        <li><a class="btn_new_cancel" href="{{url('employee/empaccountcode')}}" style="margin:0px;">Cancel</a> </li>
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
        </div>
	</section>
<!--</div>-->

<div class="modal fade" id="addaccounttype" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="addmonthdpayment">Type Of Account </h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="accounttype_ajax" >

                {{ csrf_field() }}
                <div class="modal-body" style="width: 100%;">
                
                  <div class="col-xs-12">
                      <input type="text"  name="name" id="name" class="form-control"
                          placeholder="Type Of Account"  style="text-align: left;margin-left: 2px;">
                  </div>               
                
                </div>
                <div class="modal-footer">
                  <div class="col-xs-12">
                    <div class="btn-box">
                      <ul>
                        <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li>
                      </ul>
                    </div>
                  </div>
                </div>
            </form>
        </div>
    </div>
</div>
@php
$typeofaccount = DB::table('typeofaccount')->orderby('name','ASC')->get();
@endphp
<div class="modal fade" id="listaccounttype" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">Type Of Account</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body" style="width: 100%;">
            <ul class="curency"  id="servs1111" style="padding: 0;">
            @foreach($typeofaccount as $account)
            
            <li id="per_{{$account->id}}" style="display: flex;justify-content: space-between;align-items: center;margin-bottom: 12px;border: 2px solid #29abe2;padding: 5px;">
              {{$account->name}}
                <div class="per_right" style="display: flex;">
                    
                  
                  <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123" class="basicExampleModal2_update123" data-id='{{$account->id}}' data-periodname='{{$account->name}}'>
                    <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>
                  <a  class="delete2" data-id="{{$account->id}}" style="margin-right: 5px;">
                    <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>
                </div>    
                
            </li>

            @endforeach
            </ul>
        </div>
        <div class="modal-footer">
          <div class="col-xs-12">
            <div class="btn-box">
              <ul>
                  <li>
                      <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom: 0;">Cancel</button>
                  </li>
              </ul>
            </div>

          </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="basicExampleModal2_update123" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Type Of Account</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_title">
            {{csrf_field()}}
            <div class="modal-body" style="width: 100%;">
               <input type="hidden" id="update_nameid" name="update_nameid"  class="form-control" value="" />
               <input type="text" id="update_names" name="update_names"  class="form-control" />
            </div>
            <div class="modal-footer">
              <div class="col-xs-12">
                <div class="button-box">
                   <ul style="margin-top: 0;display: flex;justify-content: center;gap: 10px;">
                      <li style="list-style: none;">
                         <button type="button" id="" class="addopt2_update btn_new_save" style="margin: 0;">Save</button>
                      </li>
                      <li style="list-style: none;">
                         <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: 0;">Cancel</button>
                      </li>
                   </ul>
                </div>
              </div>
            </div>
         </form>
      </div>
   </div>
</div>


<style>
.select2-container--default .select2-selection--single .select2-selection__rendered{
    font-size:16px !important;
    padding:0;
     color:#000;
}
.p-l-10{ padding-left:10px;}
.select2-container--default .select2-selection--single .select2-selection__arrow b{ border-color:#000 transparent transparent transparent; }
.select2-container--default .select2-selection--single .select2-selection__arrow{ top:6px; right:4px; }
.select2-container {
    box-sizing: border-box;
    display: inline-block;
    margin: 0;
    position: relative;
    vertical-align: middle;
    width: 100% !important;
}.select2-container--default .select2-selection--single {
    background-color: #fff;
    /* border: 1px solid #aaa; */
    border-radius: 4px;
    border: 2px solid #2fa6f2;
    height:40px;
    padding:8px;
}</style>


<script>
    $('.js-example-tags').select2({
    tags: true,
    tokenSeparators: [",", " "]
});

$(document).ready(function () {
    $('#addaccounttype').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#accounttype_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var name = $('#name').val();
        
        if(name != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('empaccname.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#account_belongs_to').append('<option value="' + name + '" id="pername_' + data.id + '">' + name + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#name').val('');

                    $('#addaccounttype').modal('hide');
                    $("#servs1111").load(" #servs1111 > *");
                } else {
                    console.error('Error adding business type');
                }
            },
            error: function (data) {
                console.error('AJAX request failed');
            }
        });
        }
    });
});
$(document).ready(function () {
    $('.addopt2_update').click(function () {
    
        var update_nameid = $('#update_nameid').val();
        var update_names = $('#update_names').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('empaccname-update') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'update_nameid': update_nameid,
                'update_names': update_names
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Account Type updated successfully!');
                        $("#servs1111").load(" #servs1111 > *");
                        $('#pername_' + update_nameid).text(update_names);

                        $('#basicExampleModal2_update123').modal('hide');
                } else {
                    console.error('Error updating method of payment');
                }
            },
            error: function () {
                console.error('AJAX request failed');
            }
        });
    });
        
});


$(document).on('click','.basicExampleModal2_update123' , function() {
    var id = $(this).attr('data-id');
    var period = $(this).attr('data-periodname');

    $('#update_nameid').val(id);
    $('#update_names').val(period);
});

$(document).ready(function () {
    $(document).on('click', '.delete2', function (e) {
        e.preventDefault();
        var Id = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('empaccname.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': Id
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#pername_' + Id).remove(); // Remove the list item from the DOM
                        $("#servs1111").load(" #servs1111 > *");
                    } else {
                        console.error('Error deleting record');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        }
    });
});

</script>

@endsection()