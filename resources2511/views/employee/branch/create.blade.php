@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    .main-content {
        padding: 10px 0;
    }
    .dataTables_info {
        float: unset;
        margin-bottom: 20px;
        text-align: left;
    }
    #sampleTable3categroy_filter {
        margin-bottom: 10px;
    }
    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    .main-content {
        padding: 10px 0;
    }
    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
    }

    .table-responsive {
      min-height: auto !important;
    overflow: unset !important;
}
</style>

<div class="main">
    <!-- Content Header (Page header) -->


    <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('employee/empbranch')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Branch</h3>
      </div>
   </div>
</section>
    <!-- Main content -->
    <div class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

          <div class="col-md-12">
                                <form method="post" action="{{route('empbranch.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
                                    {{csrf_field()}}
                                    <div class="form-group {{ $errors->has('branchtype') ? ' has-error' : '' }}">
                                        <label class="control-label col-md-4">Branch Type:</label>
                                        <div class="col-lg-4 col-md-6">
                                            <?php
                                            $branchtypename = DB::table('branchtypes')->get();
                                            ?>
                                            <select name="branchtype" id="branchtype" class="form-control">
                                                <option value="">---Branch Type---</option>
                                                @foreach($branchtypename as $branchtlist)
                                                <option value="{{$branchtlist->branchtype}}">{{$branchtlist->branchtype}}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('branchtype'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('branchtype') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="col-md-1 col-xs-1" style="display: flex;padding-left: 0;">
                                            <a href="#" data-toggle="modal" data-target="#basicTeamModal" class="btn btn-primary"><i class="fa fa-plus"></i></a>
                                            &nbsp;&nbsp;&nbsp; <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="btn btn-primary">
                                                <i class="fa fa-minus"></i></a>
                                        </div>
                                        <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskbranchtype error" style="color:red;padding-left: 33px;padding-right: 0;"> <i class="fa fa-asterisk "></i> </div>
                                    </div>
                                    <div class="form-group {{ $errors->has('branch') ? ' has-error' : '' }}">
                                        <label class="control-label col-md-4">Branch Name :</label>
                                        <div class="col-lg-5 col-md-7">
                                            <input name="branch" type="text" id="branch" class="form-control" value="" /> @if ($errors->has('branch'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('branch') }}</strong>
                                            </span>
                                            @endif
                                        </div>

                                        <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskbranch error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                    </div>

                                    <div class="form-group {{ $errors->has('country') ? ' has-error' : '' }}">
                                        <label class="control-label col-md-4">Country :</label>
                                        <div class="col-lg-5 col-md-7">
                                            <select name="country" id="country" class="form-control">
                                                <option value="USA">USA</option>
                                                <option value="IN">IND</option>
                                            </select>
                                            @if($errors->has('country'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('country') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group {{ $errors->has('city') ? ' has-error' : '' }}">
                                        <label class="control-label col-md-4">City :</label>
                                        <div class="col-lg-5 col-md-7">
                                            <input name="city" type="text" id="city" class="form-control" value="" />
                                            @if ($errors->has('city'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('city') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskcity error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                    </div>

                                    <div class="modal-footer" style="padding-bottom:0;">
                                    <div class="col-xs-12">
                                        <div class="btn-box">
                                            <ul>
                                                <li><input class="btn_new_save" type="submit" name="submit" value="Save"></li>
                                                <li><a class="btn_new_cancel" href="{{url('employee/empbranch')}}">Cancel</a></li>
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

    <div class="modal fade" id="basicTeamModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width:600px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel">Branch Type </h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="post" id="ajax">
                    {{ csrf_field() }}
                    <div class="modal-body" style="width: 100%;">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-11">
                                    <input type="text" id="branchtypenew" name="branchtype" class="form-control" placeholder="Branch Type" style="">
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskbranchtypenew error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-box">
                            <ul>
                                <li><button type="button" id="addopt" class="btn_new_save">Save</button></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                            </ul>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document" style="max-width:600px;">
            <div class="modal-content">
                <div class="modal-header" style="">
                    <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Branch Type </h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="width:100%">
                    <div class="curency curency_ref" id="div">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="sampleTable3categroy">
                                    <thead>
                                        <tr>
                                            <th>Branch Type</th>
                                        </tr>
                                    </thead>
                                    <?php
                                    $branchtype = DB::table('branchtypes')->get();
                                    ?>
                                    <tbody>
                                        @foreach ($branchtype as $teams)
                                        <tr>
                                            <td>
                                                <div id="cur_" class="col-md-12" style="border:1px solid;background:#e1fffc;">



                                                    <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">



                                                        <?php $team_count = DB::table('branchtypes')

                                                            ->where('branchtype', '=', $teams->id)

                                                            ->get();



                                                        if (count($team_count) > 0) {

                                                            $style = ' display: none;';
                                                        } else {

                                                            $style = '';
                                                        }



                                                        ?>
                                                        <a class="" style="color:#000; " id="{{ $teams->id }}">{{ $teams->branchtype }}</a>
                                                        <a class="edit btn-action btn-edit pull-right removeButton" 
                                                            style="color: #000;" 
                                                            data-branch-id="{{ $teams->id }}">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                        <a class="delete btn-action btn-delete pull-right" style="color:#000; <?= $style ?>" id="{{ $teams->id }}"><i class="fa fa-trash"></i></a>
                                                    </div>
                                                    <form action="{{ route('empupdatebranch') }}" 
                                                        method="post" 
                                                        class="edit-form" 
                                                        id="editForm_{{ $teams->id }}" 
                                                        style="display: none;">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="fromToId" value="{{ $teams->id }}">
                                                        <ul style="display: flex;list-style: none;margin-top: 10px;padding-left: 10px;gap: 10px;align-items: center;">
                                                            <li>
                                                                <input type="text" class="form-control" 
                                                                    name="branchtype" 
                                                                    id="editForm_value_{{ $teams->id }}" 
                                                                    value="{{ $teams->branchtype }}" 
                                                                    placeholder="Edit something...">
                                                            </li>
                                                            <li>
                                                                <button type="button" 
                                                                        class="btn primary1 btn_new_save saveEditBranch" 
                                                                        data-branch-id="{{ $teams->id }}" 
                                                                        style="margin-top:5px;">
                                                                    Save
                                                                </button>
                                                            </li>
                                                        </ul>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        @endforeach
                                    </tbody>
                                </table>


                            </div>



                        </div>





                    </div>



                </div>



            </div>
        </div>
    </div>

    <script type="text/javascript">
        $("#addopt ").on('click', function(event) {

            var newopt = $('#branchtypenew').val();
            if (newopt == '') {
                alert('Please enter something!');
                return;
            }
            //check if the option value is already in the select box

            $('#branchtype option').each(function(index) {



                if ($(this).val() == newopt) {



                    alert('Duplicate option, Please enter new!');



                }



            })



            $.ajax({



                type: "post",



                url: "{!! route('empbranchtype') !!}",



                dataType: "json",



                data: $('#ajax').serialize(),

                success: function(data) {



                    alert('Successfully Added');



                    location.reload();



                    $('#branchtype').append('<option value=' + newopt + '>' + newopt +

                        '</option>');



                    $("#div").load(" #div > *");



                    $("#branchtype").val('');



                },



                error: function(data) {



                    alert("Error")



                }



            });



            $('#basicExampleModal').modal('hide');



        });
        var table10category = $('#sampleTable3categroy').DataTable({
            dom: 'frtip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "autoWidth": false,
            "columnDefs": [{
                    "searchable": true,
                },
                {
                    "searchable": false,
                }
            ],
            "columns": [{
                    "width": '1%'
                },

            ],



        });

        $(document).on('click', '.delete', function() {



            var id = $(this).attr('id');



            if (confirm("Are you sure you want to Delete this data?"))



            {



                $.ajax({



                    url: "{!! route('empremovebrachtype') !!}",



                    mehtod: "get",



                    data: {

                        id: id

                    },



                    success: function(data)



                    {







                        location.reload();



                        $('#cur_' + id).remove();



                        $("#vendor_product").load(" #vendor_product > *");



                    }



                })



            } else



            {



                return false;



            }



        });

        $('#branchtype').change(function(e) {
        $('.purchase_estimate_date-asteriskbranchtype').hide();
    });
        $('#branch').keyup(function(e) {
        $('.purchase_estimate_date-asteriskbranch').hide();
    });
        $('#city').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcity').hide();
    });
    $('#branchtypenew').keyup(function(e) {
        $('.purchase_estimate_date-asteriskbranchtypenew').hide();
    });
    </script>

    <script>
        $(document).ready(function() {
    // Event listener for the "Edit" button click
    $(document).on('click', '.removeButton', function(e) {
        e.preventDefault();
        var dataId = $(this).data('branch-id');
        
        // Hide all other edit forms
        $('.edit-form').hide();

        // Show the current edit form
        $('#editForm_' + dataId).show();
    });

    // Handle AJAX form submission
    $(document).on('click', '.saveEditBranch', function(e) {
        e.preventDefault();
        var dataId = $(this).data('branch-id');
        var newBranchType = $('#editForm_value_' + dataId).val();
        
        $.ajax({
            url: "{{ route('empupdatebranch') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                fromToId: dataId,
                branchtype: newBranchType
            },
            success: function(response) {
                if (response.success) {
                    // Update the branch type text
                    $('#branchTypeText_' + dataId).text(newBranchType);
                    // Hide the edit form
                    $('#editForm_' + dataId).hide();
                    alert("Updated Successfully!");
                } else {
                    alert("Update Failed!");
                }
                location.reload();
            },
            error: function() {
                alert("Something went wrong!");
            }
        });
    });
});
</script>
    @endsection()