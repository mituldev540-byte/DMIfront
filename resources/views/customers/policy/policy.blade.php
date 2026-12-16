@extends('customers.layouts.app')



@section('main-content')



<!-- MAIN -->



<style>



#insurance_info {

    padding-top: 0px;

    margin-left: 439px;

    margin-bottom: 0 !important;

}



div.dataTables_wrapper div.dataTables_paginate {

    margin: 0px;

    white-space: nowrap;

    text-align: right;

    margin-top: 10px;

}



div.dataTables_wrapper div.dataTables_filter label{display: flex; align-items: center;}



a i.fa.fa-edit, button i.fa.fa-edit {

    color: #3db0e1 !important;

    border: 2px solid #3db0e1 !important;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    display: flex

;

    justify-content: center;

    align-items: center;

    cursor: pointer;

}

td .btn-view-edit > i {

    border: 1px solid #3db0e1;

    color: #3db0e1;

    height: 27px;

    width: 27px;

    line-height: 1.5;

    transition: all 0.2s;

    border-radius: 3px;

    text-align: center;

    margin: 0;

    background: none;

    /* vertical-align: middle; */

}



a i.fa.fa-trash, button i.fa.fa-trash {

    color: #d00b0b !important;

    border: 1px solid #d00b0b !important;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    display: flex

;

    justify-content: center;

    align-items: center;

    cursor: pointer;

}

td .btn-delete > i {

    border: 1px solid #da0206;

    color: #da0206;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    text-align: center;

    margin: 0;

    background: none;

}



.btn-delete {

    background: #fffefe;

}





td .btn-view-edit, td .view-btn, td .btn-delete {

    /* background: none !important; */

    display: inline-block;

}



    .add-btns {

        position: absolute;

        right: 28px;

        top: 2px;}



    @media (max-width: 600px) {

        .add-btns {

            position: unset;float: none;

            margin-right: 15px;

            display: flex;

            justify-content: end;

            width: 100%;

            padding-top: 10px;

        }

        .add-btns > a{display: inline-block; max-width: 150px ;}

    }



    .btn-delete {

    background: #ffffff;

}



        /* .dataTables_length, .dataTables_info {

            width: 26% !important;

            display: inline-block;

        } */



    .howtodopopup .form-group{margin-bottom:10px!important; display:block!important;}

    .howtodopopup .form-group .form-control{width:100%;}

    label{float:left;}

    .box-tools{

        position:absolute !important;

        margin-top: 7px !important;

        /*margin-right: 150px !important;*/

    }

    .page-title {

        display: -ms-flexbox;

        -ms-flex-align: center;

        align-items: center;

        -ms-flex-pack: justify;

        justify-content: space-between;

        -ms-flex-direction: row;

        flex-direction: row;

        padding: 8px 18px !important;

        box-shadow: 0 1px 2px rgba(0,0,0,.1);

        background-color: #D6EBFA !important;

        text-align: center;

    }



 .table-title a{margin-right: 7px !important;}

 

 .fa{

    font-size: 16px !important;

}

.content-header.page-title h2 {

    margin: 0;

    font-size: 22px!important;

    font-weight: 600!important;

    color: #222!important;

}

@media only screen and (max-width: 991px){

    .table-title a {

        margin-top: 0px !important; 

        margin-right: -10px !important;

    }

}

@media only screen and (max-width: 860px){

    .box-header>.box-tools{

        position: relative !important;

        /*margin-right: 5px !important;*/

        margin-top: 0px !important;

    }

}

@media only screen and (max-width: 490px){

    div.dataTables_wrapper div.dataTables_filter{

        width: 98%;

        display: flex;

    }

    div.dataTables_wrapper div.dataTables_filter label{

        width: 84%;

    }

    .table-title a {

        margin-top: -34px !important;

        margin-right: 10px !important;

    }

    .box-header>.box-tools {

        position: relative !important;

        margin-top: 30px !important;

        /*margin-right: 120px !important;*/

    }

    .box-header {

        padding: 10px !important;

    }



    .table-title{ width: 100%;text-align: center;}

    .table-title a {

    margin-top: 4px !important;

    margin-right: 10px !important;

    float: none;

    text-align: center;

    display: inline-block;

}

}

div#work_to_do_table_paginate {

    display: block !important;

}

.pull-right-add {



    left: 51% !important;



    padding-left:134px;



}



/* ===== */



#exampleletter_info {

    padding-top: 2px;

    margin-left: 20px;

    margin-bottom: 0 !important;

}

.text-center.ac-td {

    white-space: nowrap;

    text-align: center;

}

.text-center.ac-td a {

    display: inline-block;

    width: 30px;

    margin-right: 5px !important;

}

.dt-buttons img {width: 25px;}

.table-responsive {width: 100%;}

.add-btns {float: right;margin-bottom: -32px;position: relative;z-index: 1;}

.dt-buttons {

    float: right;

    margin-bottom: 10px;

}

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}

div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}





@media(max-width: 767px) {

    .table-responsive {

        overflow: auto !important;

        border: none !important;

    }

}



@media (max-width:550px) {

    .dataTables_filter {width: 100% !important;}

}



@media (max-width:400px) {

    .add-btns {margin-bottom: 10px;}

    .dt-buttons {margin-right: 0px;}

    

}





.dt-button {
    width: auto !important;
    border: none;
    background: none;
}

</style>

@php

    $activeColor = DB::table('general_settings')->first();

@endphp

<div class="main">

    

    <!-- Content Header (Page header) -->



       <section class="content-header">



              <h1 class="panel-title">Insurance Policy<span style="float:right;">Add / View / Edit</span></h1>



      </section>

   

   <!-- Main content -->

   <section class="main-content">



        <div class="container-fluid">



            <div class="panel">



                <div class="panel-body">



                    <div class="panel-body-form">



      <div class="col-md-12">

        

     @if ( session()->has('success') )

     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

     @endif

     @if ( session()->has('error') )

     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

     @endif  

    <div class="add-btns">

    <!-- <a href="{{route('memberpolicy.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important; min-width:120px">Add Policy</a> -->

    </div>

        <?php $comericialline = DB::table('cust_commricial_ind')->where('customer_id',Auth::user()->id)->get();

        $bondline = DB::table('cust_commricial_bond')->where('customer_id',Auth::user()->id)->get();

        $healthline = DB::table('cust_commricial_health')->where('customer_id',Auth::user()->id)->get();

        $lifeline = DB::table('cust_commricial_life')->where('customer_id',Auth::user()->id)->get();

        $annuityline = DB::table('cust_commricial_annuity')->where('customer_id',Auth::user()->id)->get(); ?>

     <div class="col-md-3 cs1" style="position: absolute;left: 281px;top: 0px; display: flex;align-items: center;">

        <label style="margin-top: 2px;margin-right:10px;  white-space: nowrap;">Filter : </label>

        <select name="choice" style="margin-left: 0px;" id="choice" class="form-control">

            <option value="All">All</option>

            <option value="Active">Active</option>

            <option value="Expire">Expire</option>

        </select>

    </div>

    

     <div class="table-responsive">

      <table class="table table-hover table-bordered" id="insurance">

       <thead>

        <tr>

         <th style="width:5%; min-width:60px;">ID</th>

         <th style="width:10%; min-width:150px;">Member ID</th>

         <th style="width:10%; min-width:150px;">Member Name</th>

         <th style="width:15%; min-width:150px;">Type Of Policy</th>

         <th style="width:10%; min-width:150px;">Policy Status</th>

         <th style="width:12%;">Action </th>

     </tr>

 </thead>

 <tbody>

@foreach($comericialline as $com)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$com->customer_id)->first();

           ?>

     <td> <a href="{{ url('customers/memberprofile') }}"  target="_blank">{{ $cus->filename ?? '' }}</a> </td>

     <td> <a href="{{ url('customers/memberprofile') }}"  target="_blank">{{ $cus->company_name ?? '' }} </a></td>

     <td>{{$com->ind_name}}</td>

     <?php $commer = DB::table('commercial_industry')->where('comm_id',$com->id)->where('member_id',$com->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            } 

            if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            ?>

 

      <td  class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

    <td style="width:128px;" class="text-center ac-td"> <a href="{{ url('customers/memberprofile') }}" title="Member" target="_blank" style="display: inline-block;">

      <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>  

    </td>

</tr>



@endforeach

@foreach($bondline as $bond)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$bond->customer_id)->first();

           ?>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank"> {{ $cus->filename ?? '' }} </a></td>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank"> {{ $cus->company_name ?? '' }}</a></td>

     <td>{{$bond->ind_name}}</td>

     <?php $commer = DB::table('commercial_bond')->where('comm_id',$bond->id)->where('member_id',$bond->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

            }

            if(isset($expiryDateTime)){

                $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

                $status = '';

            } 

            if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            ?>

     <td class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

     <td style="width:128px;" class="text-center ac-td">

     <a href="{{ url('customers/memberprofile') }}" title="Member" target="_blank" style="display: inline-block;">

      <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>  

    </td>

</tr>



@endforeach

@foreach($healthline as $health)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$health->customer_id)->first();

           ?>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank">{{ $cus->filename ?? '' }}</a></td>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank">{{ $cus->company_name ?? '' }}</a></td>

     <td>{{$health->ind_name}}</td>

     <?php $commer = DB::table('commercial_health')->where('comm_id',$health->id)->where('member_id',$health->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            }

             if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

             ?>

     <td  class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

     <td style="width:128px;" class="text-center ac-td">

     <a href="{{ url('customers/memberprofile') }}" title="Member" target="_blank" style="display: inline-block;">

      <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>  

    </td>

</tr>



@endforeach

@foreach($lifeline as $life)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$life->customer_id)->first();

           ?>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank">{{ $cus->filename ?? '' }}</a></td>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank">{{ $cus->company_name ?? '' }}</a></td>

     <td>{{$life->ind_name}}</td>

     <?php $commer = DB::table('commercial_life')->where('comm_id',$life->id)->where('member_id',$life->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            } 

             if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            ?>

     <td class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

     <td style="width:128px;" class="text-center ac-td">

     <a href="{{ url('customers/memberprofile') }}" title="Member" target="_blank" style="display: inline-block;">

      <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>  

    </td>

</tr>



@endforeach

@foreach($annuityline as $annuity)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$annuity->customer_id)->first();

           ?>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank">{{ $cus->filename ?? '' }}</a></td>

     <td><a href="{{ url('customers/memberprofile') }}" target="_blank">{{ $cus->company_name ?? '' }}</a> </td>

     <td>{{$annuity->ind_name}}</td>

     <?php $commer = DB::table('commercial_anuity')->where('comm_id',$annuity->id)->where('member_id',$annuity->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            } 

             if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            

            ?>

     <td class="text-center" style="color: white;text-align:center;background-color: {{ $color }};" >{{$status}} </td>

     <td style="width:128px;" class="text-center ac-td">

     <a href="{{ url('customers/memberprofile') }}" title="Member" target="_blank" style="display: inline-block;">

      <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>  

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

</section>      

<!--</div>-->





<!-- Modal -->



<script>







    var table = $('#insurance').DataTable({



                dom: 'Bfrtlip',



                "columnDefs": [{



                    "searchable": true,



                    "orderable": true,



                    "targets": [1,2]



                },



                {



                    "searchable": false,



                    "orderable": false,



                    "targets": [0,3]



                },



                ],



                "order": [



                    [1, 'asc']



                ],



                buttons: [

                    {

                        extend: 'copyHtml5',

                        text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',

                        titleAttr: 'Copy',

                        exportOptions: {

                            columns: "thead th:not(.noExport)"

                        }

                    },

                    {

                        extend: 'excelHtml5',

                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',

                        titleAttr: 'Excel',

                        exportOptions: {

                            columns: "thead th:not(.noExport)"

                        }

                    },

                    {

                        extend: 'csvHtml5',

                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',

                        titleAttr: 'CSV',

                        exportOptions: {

                            columns: "thead th:not(.noExport)"

                        }

                    },

                    {

                        extend: 'pdfHtml5',

                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',

                        titleAttr: 'PDF',

                        exportOptions: {

                            columns: "thead th:not(.noExport)"

                        }

                    },

                    {

                        extend: 'print',

                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',

                        titleAttr: 'Print',

                        exportOptions: {

                            columns: "thead th:not(.noExport)"

                        }

                    }

                ]



            });



            $('input.column_filter').on( 'keyup click', function () {



        filterColumn( $(this).parents('tr').attr('data-column') );



    } );



$('input.global_filter').on( 'keyup click', function () {



        filterGlobal();



    } );



 



    $('input.column_filter').on( 'keyup click', function () {



        filterColumn( $(this).parents('tr').attr('data-column') );



    } );



  table.on( 'order.dt search.dt', function () {



       table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {



          cell.innerHTML = i + 1;



          table.cell(cell).invalidate('dom'); 



       } );



    } ).draw();



       table.columns(8)



        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)



        .draw();



    $("#choice").on("change",function(){



   var _val = $(this).val();

 //alert(_val);

 if(_val == 'Active'){   

    table.columns(4).search(_val).draw();

}

else if(_val == 'Expire'){   

    table.columns(4).search(_val).draw();

}



  else{



        table



        .columns()



        .search('')



        .draw(); 



  }



  })







    







    



function filterGlobal () {



    $('#work_to_do_table').DataTable().search(



        $('#global_filter').val(),



        $('#global_regex').prop('checked'),



        $('#global_smart').prop('checked')



    ).draw();



}



 



function filterColumn ( i ) {



    $('#work_to_do_table').DataTable().column( i ).search(



        $('#col'+i+'_filter').val(),



        $('#col'+i+'_regex').prop('checked'),



        $('#col'+i+'_smart').prop('checked')



    ).draw();



}



$( "#types" ).on('change',function() {



  // For unique choice



  var selVal = $( "#types option:selected" ).val(); 



 



  if(selVal=='Createddate')  



  {



      $('#filter_global').hide();



      $('#filter_col3').hide();



      $('#filter_col4').hide();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col2').show();



  }



  



  else if(selVal=='Priority')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col4').hide();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col3').show();



  }



  else if(selVal=='Clientid')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col4').show();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col3').hide();



  }



    else if(selVal=='Clientname')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col3').hide();



      $('#filter_col5').show();



      $('#filter_col6').hide();



      $('#filter_col4').hide();



  }



   else if(selVal=='Category')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col3').hide();



      $('#filter_col4').hide();



      $('#filter_col6').show();



      $('#filter_col5').hide();



  }



 



  else{



      $('#filter_global').show();



       $('#filter_col3').hide();



      $('#filter_col4').hide();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col2').hide();



  }



}); 







function gedtdtabyid(id,filename){



  var filename= filename;



  $('.modalmy_worktitle').text(filename);



  recordId=id;



  $.ajax({



    url: '/Mohan-BA-Admin/get-record/' + recordId,



    type: 'GET',



    success: function(response) {



        console.log(response);



        $('.selectclientid').val(response.clientid);



        $('#details').val(response.regarding);



        $('#worktodoid').val(response.id);



        $('#emp_id').val(response.emp_id);



        $('#employeeid').val(response.employee_id);



        var dateParts = response.worknew_duedate.split("-");

        var formattedDate = dateParts[1] + "/" + dateParts[2] + "/" + dateParts[0];

        $('#mywork_due_date').val(formattedDate);



    },



    error: function(xhr) {



        console.log(xhr.responseText); 



    }



});



}



$(document).ready(function() {



     var thisss = $('#work_relation').val();



     if (thisss == 'Client') {



         $('.work_clientid').show();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').hide();



         $('#work_bankid').hide();



         $('.type_of_works').hide();



         $('#work_otherid').hide();



     } else if (thisss == 'EE/User') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').show();



         $('.type_of_works').show();



         $('#work_vendorid').hide();



         $('#work_bankid').hide();



         $('#work_otherid').hide();



     } else if (thisss == 'Vendor') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').show();



         $('.type_of_works').show();



         $('#work_bankid').hide();



         $('#work_otherid').hide();



     } else if (thisss == 'Bank') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').hide();



         $('#work_bankid').show();



         $('.type_of_works').show();



         $('#work_otherid').hide();



     } else if (thisss == 'Other') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').hide();



         $('#work_bankid').hide();



         $('#work_otherid').show();



         $('.type_of_works').show();



     }















 var id = $('#servicetype').val();







  $.get('{!!URL::to('myworkservicetype')!!}?id='+id, function(data)



      {  



        



        $('#serviceslists').empty();



        $('#serviceslists').append('<option value="">Select</option>');



      



        $.each(data, function(index, subcatobj)



        {



          if(subcatobj.servicename=="Tax-Form Preparation Service"){



            var selected = "selected";



          }else{



                var selected = "";



          }







         $('#serviceslists').append('<option value="'+subcatobj.servicename+'" '+selected+'>'+subcatobj.servicename+'</option>');



      



     })







    });







 });











  $(document).on('change','#servicetype', function()



    {



        //console.log('htm');



        var id = $(this).val();











    



      $.get('{!!URL::to('myworkservicetype')!!}?id='+id, function(data)



      {  



        



        $('#serviceslists').empty();



        $('#serviceslists').append('<option value="">Select</option>');



      



        $.each(data, function(index, subcatobj)



        {



         $('#serviceslists').append('<option value="'+subcatobj.servicename+'">'+subcatobj.servicename+'</option>');



      



     })







    });







  });







  var date = new Date();



date.setDate(date.getDate());







$(".opendate").datepicker({



             autoclose: true,



             format: "mm/dd/yyyy",



          });







$('#new_client').on('click',function(){



          $('#search').hide();



          $('#client_name').removeAttr("readonly");



      });



      $('#already_client').on('click',function(){



         $('#search').show();



         $('#client_name').attr("readonly","readonly");



     });



      $('#work_priority').on('change',function(){



         var selectedItem = $('#work_priority').find(":selected").val();



         //alert(selectedItem);



         if( selectedItem == "Appoinment"){



             $('#mywork_due_date').removeAttr("required");



             $('#showDate').hide();



         }else if(selectedItem == "Time Sensitive" ||selectedItem == "Regular" || selectedItem == "Urgent"){



             $('#mywork_due_date').attr("required","required");



             $('#showDate').show();



         }else{



             $('#showDate').hide();



         }



     });







      $("#mywork_form").validate({



        



       



      



     });



















  // $('.selectclientid,.selectemployee,.selectvendor,.selectbank').select2();



  // $('.selectclientid,.selectemployee,.selectvendor,.selectbank').on('select2:opening select2:closing', function (event) {



  //     var $searchfield = $(this).parent().find('.select2-search__field');



  //     $searchfield.prop('disabled', true);



  // });





</script>

<style>



    .dataTables_filter{display:block;}



</style>

@endsection()