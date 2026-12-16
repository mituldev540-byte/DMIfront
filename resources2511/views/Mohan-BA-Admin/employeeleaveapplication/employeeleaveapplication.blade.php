@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style>
/*.content-wrapper{
    margin-top: 30px !important;
}*/

.btn-block {
  width: 72% !important;
}
.pull-right-add {
  left: 64% !important;
}
</style>
<div class="main">
   <!-- MAIN CONTENT -->
   <section class="content-header">
    <h1 class="panel-title">View Leave Application</h1>
 </section>
 <div class="main-content">
    <div class="container-fluid">
     <div class="panel">
      <div class="panel-body">
       <div class="panel-body-form">

        <div class="col-md-12">

         <div class="row">
              @if ( session()->has('success') )
             <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
             @endif
             @if ( session()->has('error') )
             <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
             @endif 
         </div>

      </div>

      <div class="col-md-12">
         <div class="table-responsive">
          <table class="table table-bordered" id="sampleTable3">
            <div class="col-md-3 pull-right-add">
             
           </div>
           <thead>
            <tr>
             <th style="text-align:center">Date / Time</th>
             <th style="text-align:center;">Name</th>
             <th style="text-align:center;">Email</th>
             <th style="text-align:center;" class="noExport">Action</th>
          </tr>
       </thead>   
       <tbody>
    
          @foreach($contact_inquiry as $inquiry)
          <?php 
               $bannedemail = DB::table('banned_emails')->where('email','=',$inquiry->email)->count();

               ?>
          <tr>    
             <td>{{$inquiry->created_at}}</td>
             <td>{{$inquiry->fullname}}</td>
             <td>{{$inquiry->email}}</td>
             <td style="text-align:center; display: flex;">
                 <?php
                      if ($bannedemail>0) {

                       ?>
                       <a onclick="return confirm('Are you sure to Un bann this Email?')" class="on-default view-row btn btn-sm btn-danger" style="min-width:0px !important"  href="{{route('contactus.bannedcontact',[$inquiry->id,'unban',$inquiry->email])}}">
                          <i class="fa fa-lock" title="Banned" ></i>
                      </a>
                      <?php
                  }
                  else{
                      ?>
                      <a onclick="return confirm('Are you sure to bann this Email?')" class="on-default view-row btn btn-sm btn-success" style="min-width:0px !important" href="{{route('contactus.bannedcontact',[$inquiry->id,'ban',$inquiry->email])}}">
                          <i class="fa fa-unlock"  title="Un Banned"></i>
                      </a>
                      <?php
                  }
                  ?>
              <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
              {event.preventDefault();document.getElementById('delete-id-{{$inquiry->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$inquiry->id)}}"><i class="fa fa-trash"></i></a>
              <form action="{{ route('insurance.destroy',$inquiry->id) }}" method="post" style="display:none" id="delete-id-{{$inquiry->id}}">
                 {{csrf_field()}} {{method_field('DELETE')}}
              </form>



           </td>
        </tr>
        @endforeach


     </tbody>
  </table>
</div>
</div>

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

