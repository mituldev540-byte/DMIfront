@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style>
/*.content-wrapper{
    margin-top: 30px !important;
}*/
.table>thead:first-child>tr:first-child>th,.table>tbody>tr>td{
    border: 1px solid;
        padding-left: 5px;
        text-align:center;
}
.panel .table > tbody > tr > td:first-child{
    padding:5px !important;
}
.btn{
        padding: 3px 15px!important;
}
</style>
  <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1 class="panel-title"> List of State<span style="float:right;"><a href='{{url('/Ganesh-Admin/state/create')}}' class="btn btn-primary btn-block add_new_emp">Add State</a></span></h1>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body">
              <div class="panel-body-form">
              
                <div class="col-md-12">
                  
                  <div class="row">
                     @if ( session()->has('success') )
                     <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                     @endif
                  </div>
          
                </div>
        
                 
<!--                <div class="col-md-12">-->
<!--                  <div class="table-responsive">-->
<!--                    <table class="table table-bordered" id="sampleTable3">-->
<!--                        <div class="col-md-2 pull-right-add">-->
<!--                      <a href='{{url('/Ganesh-Admin/bank/create')}}' class="btn btn-primary btn-block add_new_emp">Add Bank</a>-->
<!--                    </div>-->
<!--                      <thead>-->
<!--                        <tr>-->
<!--                          <th style="text-align:center;" ># </th>  -->
<!--                          <th style="text-align:center;">Bank Name</th>-->
<!--                          <th style="text-align:center;">Address</th>-->
<!--                          <th style="text-align:center;">Routing Number</th>-->
<!--                          <th style="text-align:center;">Contact Number</th>-->
<!--                          <th style="text-align:center;" class="noExport">Action</th>-->
<!--                        </tr>-->
<!--                      </thead>-->
<!--                      <tbody>-->
                      
<!--                       @foreach($countryaster as $bank)-->
<!--                        <tr>-->
<!--                          <td>{{$loop->index+1}}</td>    -->
<!--                          <td>{{$bank->bankname}}</td>-->
<!--                          <td>{{$bank->bankaddress}}</td>-->
<!--                          <td>{{$bank->routingnumber}}</td>-->
<!--                          <td>{{$bank->contactnumber}}</td>-->
<!--                          <td style="text-align:center; display: flex;">-->
<!--                            <a class="btn-action btn-view-edit" href="{{route('bank.edit',$bank->id)}}"><i class="fa fa-edit"></i></a>-->
<!--<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))-->
<!--                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bank->id}}').submit();} else{event.preventDefault();}" href="{{route('bank.destroy',$bank->id)}}"><i class="fa fa-trash"></i></a>-->
<!--<form action="{{ route('bank.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">-->
<!--                                        {{csrf_field()}} {{method_field('DELETE')}}-->
<!--                                        </form>-->


                  
<!--                          </td>-->
<!--                        </tr>-->
<!--                        @endforeach-->
                     
                        
<!--                      </tbody>-->
<!--                    </table>-->
<!--                  </div>-->
<!--                </div>-->
                
                  @foreach($countryaster as $bank)
                
                 <!-- code for late listing -->
                    <div class="col-md-12 col-sm-12 col-xs-12">
				    <div class="box box-success collapsed-box">
					<div class="box-header with-border">
					    <?php $statecount=DB::table('statemaster')->where('countrycode','=',$bank->code)->count(); ?>
						<h3 class="box-title"> {{$bank->name}} ({{$statecount}})</h3>
						<div class="box-tools pull-right">
							<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i> </button>
						</div>
					</div>
					
					<div class="box-body no-padding" style="display: none;">
						<div class="row">
							<div class="col-md-12 col-sm-8">
								<div class="pad">
									<div class="bs-example">
										<div class="panel-group" id="accordion2">
											<div class="panel panel-default">
											    <div class="table-responsive">
                                                    <table id="customers" class="table">
                                                    <thead>
                                                    <tr>
                                                    <th>No.</th>    
                                                    <th>State Code</th>
                                                    <th style="text-align:left !important;">State Name	</th>
                                                    <!--<th>State ID</th>-->
                                                    <th style="border-right: 5px solid !important;" class="noExport">Action</th>
                                                    <!--<th class="state-name-spaceing"></th>-->
                                                    <th>No.</th>
                                                    <th>State Code</th>
                                                    <th style="text-align:left !important;">State Name	</th>  
                                                    <!--<th>State ID</th>-->
                                                    <th style="border-right: 5px solid !important;" class="noExport">Action</th>
                                                    <!--<th class="state-name-spaceing"></th>-->
                                                    <th>No.</th>
                                                    <th>State Code</th>
                                                    <th style="text-align:left !important;">State Name	</th>  
                                                    <!--<th>State ID</th>-->
                                                    <th style="border-right: 5px solid !important;" class="noExport">Action</th>
                                                    </tr>
                                                    
                                                    </thead>
                                                    
                                                    <tbody>
                                                     
                                                    <?php 
                                                    $i=1;
                                                   
                                                    $tr_count=round($statecount/3);
                                                    // $statearray=getstatelistbycountry($element['code']);
                                                    // 	if (isset($statearray) && !empty($statearray)) {
                                                    //      foreach ($statearray as $key => $element) {  
                                                            //print_r($element);die;
                                                    $statemaster = DB::table('statemaster')->where('countrycode','=',$bank->code)->get();
                                                    ?>
                                                        @foreach($statemaster as $bank1)
                                                      
                                                        
                                                            <td>{{$loop->index+1}}</td>
                                                            <td>{{$bank1->code}}</td>
                                                            <td style="text-align:left !important;">{{$bank1->name}}</td>
                                                            <!--<td>{{$bank1->stateid}}</td>-->
                                                            <td class="action" style="padding-left: 0px;border-right: 5px solid !important;">
                                                                <span>
                                                                    <a class="" style="width:20px !important; height:20px; padding-top:0px; padding-left: 1px;" href="{{route('state.edit',$bank1->id)}}">
                                                                        <i class="fa fa-edit" style="color: #0f4cc5;"></i>
                                                                    </a>
                                                                    <a class="btn-action" style="width:20px !important; height:20px; padding-top:0px; padding-left: 1px;" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bank1->id}}').submit();} else{event.preventDefault();}" href="{{route('state.destroy',$bank1->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                                                                                  
                                                                                  <form action="{{ route('state.destroy',$bank1->id) }}" method="post" style="display:none" id="delete-id-{{$bank1->id}}">
                                                                      {{csrf_field()}} {{method_field('DELETE')}}
                                                                      </form>


                                                                    <!--<a class="btn btn-danger btnConfirm" style="width:20px !important; height:20px; padding-top:0px; padding-left: 1px;" data-url="{{ route('state.destroy',$bank1->id) }}">-->
                                                                    <!--    <i class="fa fa-trash"></i>-->
                                                                    <!--</a>-->
                                                                </span>
                                                            </td>
                                                           
                                                          
                                                        
                                                         <?php
                                                         if($i%3==0){
                                                             ?></tr><tr>
                                                             <?php
                                                         }
                                                         $i++;
                                                        //  }} 
                                                         ?>
                                                            @endforeach
                                                         </tr>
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
                                </div>
                              </div>
                            @endforeach
                
                <!--<div class="col-md-12">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="dataTables_info" id="sampleTable3_info" role="status" aria-live="polite">Showing 1 to 4 of 4 entries</div>
                    </div>
                    <div class="col-md-8">
                      <nav aria-label="Page navigation example " class="pull-right">
                        <ul class="pagination">
                          <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                          <li class="page-item"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                      </nav>
                    </div>
                  </div>
                </div>-->
                
              </div>
            </div>
          </div>
            
        </div>
      </div>
    </div>
         

@endsection()

