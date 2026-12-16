@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<!-- MAIN -->

<style>

    .btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.buttons-copy{

    display:none;

}

.btn-view-edit,.btn-delete {

    background: transparent;

}

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;

}

.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.buttons-copy{

    display:none;

}

.btn-view-edit,.btn-delete {

    background: transparent;

}

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;

}

</style>
<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $emp=DB::table('employees')->where('id',$employeeID)->first();
?>
 @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1>View / Edit Admin Login Screen</h1>

      </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="">

            <div class="box box-success">

              <div class="box-header">

              

                <div class="col-md-12">

                  

                  <div class="row">

                     @if ( session()->has('success') )

                     <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                     @endif

                  </div>

          <div class="row">

                  </div>

                </div>

                

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable3">

                      <thead>

                        <tr>

                          <th>Description </th>

                          <th>Image</th>

                          <th style="width:10%;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                      

                       @foreach($admin as $admscreen)

                        <tr>

                          <td>{{$admscreen->details }}</td>

                          <!--<td>{{$admscreen->photo}}</td>-->

                          <td> <img src="{{ s3_private_url('adminscreen/' . $admscreen->photo) }}" alt="img" class="main-image" style="width: 300px;"> </td>

                          <td style="text-align:center;">

                            <a class="btn-action btn-view-edit" href="{{route('empadmin.edit',$admscreen->id)}}"><i class="fa fa-edit"></i></a>


                          <form action="{{ route('empadmin.destroy',$admscreen->id) }}" method="post" style="display:none" id="delete-id-{{$admscreen->id}}">

                                        {{csrf_field()}} {{method_field('DELETE')}}

                                        </form>

                  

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

    </div>

   @else
   @if($emp->emp_view_form_rights == '1')
   <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1>View / Edit Admin Login Screen</h1>

      </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="">

            <div class="box box-success">

              <div class="box-header">

              

                <div class="col-md-12">

                  

                  <div class="row">

                     @if ( session()->has('success') )

                     <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                     @endif

                  </div>

          <div class="row">

                  </div>

                </div>

                

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable3">

                      <thead>

                        <tr>

                          <th>Description </th>

                          <th>Image</th>

                          <th style="width:10%;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                      

                       @foreach($admin as $admscreen)

                        <tr>

                          <td>{{$admscreen->details }}</td>

                          <!--<td>{{$admscreen->photo}}</td>-->

                          <td><img src="{{asset('public/adminscreen')}}/{{$admscreen->photo}}" alt="img" class="main-image" style="width: 300px;"/></td>

                          <td style="text-align:center;">
                          @if($emp->emp_edit_form_rights == '1') 
                            <a class="btn-action btn-view-edit" href="{{route('empadmin.edit',$admscreen->id)}}"><i class="fa fa-edit"></i></a>
                          @else
                          <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                          @endif

                          <form action="{{ route('empadmin.destroy',$admscreen->id) }}" method="post" style="display:none" id="delete-id-{{$admscreen->id}}">

                                        {{csrf_field()}} {{method_field('DELETE')}}

                                        </form>

                  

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

    </div>
    @else
<h3 style="text-align: center;" >You have no access. Please ask administrator.</h3>
@endif  
   @endif      
 <div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					You have not access to this tab
				</p>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">



    $(document).ready(function() {

//    $('#sampleTable3').DataTable( {

//        dom: 'Bfrtip',

//        

//        buttons: [

//            {

//                extend:    'copyHtml5',

//                text:      '<img src="{{URL::asset('admincss/img/icon_copy.png')}}">',

//                titleAttr: 'Copy'

//            },

//            {

//                extend:    'excelHtml5',

//                text:      '<img src="{{URL::asset('admincss/img/icon_xlsx.png')}}">',

//                titleAttr: 'Excel'

//            },

//            {

//                extend:    'csvHtml5',

//                text:      '<img src="{{URL::asset('admincss/img/icon_csv.png')}}">',

//                titleAttr: 'CSV'

//            },

//            {

//                extend:    'pdfHtml5',

//                text:      '<img src="{{URL::asset('admincss/img/icon_pdf.png')}}">',

//                titleAttr: 'PDF'

//            },

//            {

//                extend:    'print',

//                text:      '<img src="{{URL::asset('admincss/img/icon_print.png')}}">',

//                titleAttr: 'Print'

//            }

//        ]

//

//    } );

} );



</script>



@endsection()



