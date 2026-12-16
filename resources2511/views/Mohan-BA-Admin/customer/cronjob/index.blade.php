@extends('fac-Bhavesh-0554.layouts.app')
@section('main-content')

<style>
.howtodopopup .form-group {
    margin-bottom: 10px !important;
    display: block !important;
}

.howtodopopup .form-group .form-control {
    width: 100%;
}

label {
    float: left;
}

.box-tools {
    position: absolute !important;
    margin-top: 7px !important;
    margin-right: 7px !important;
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
    box-shadow: 0 1px 2px rgba(0, 0, 0, .1);
    background-color: #D6EBFA !important;
    text-align: center;
}

.buttons-pdf {
    font-size: 0px !important;
    border-radius: 3px;
    padding: 8px 10px !important;
    background: #fff !important;
    border-color: #c6c6c6 !important;
    color: red !important;
}

.buttons-print {
    font-size: 0px !important;
    border-radius: 3px;
    padding: 8px 10px !important;
    background: #3c8dbc !important;
    border-color: #367fa9 !important;
}

.buttons-excel {
    font-size: 0px !important;
    border-radius: 3px;
    padding: 8px 10px !important;
    background: #00a65a !important;
    border-color: #008d4c !important;
}

.buttons-excel:hover {
    background: #008d4c !important;
}

.buttons-pdf:hover {
    background: #f6f6f6 !important;
}

.buttons-print:hover {
    background: #367fa9 !important;
}

.fa {
    font-size: 16px !important;
}

.content-header.page-title h2 {
    margin: 0;
    font-size: 22px !important;
    font-weight: 600 !important;
    color: #222 !important;
}

@media only screen and (max-width: 991px) {
    .table-title a {
        margin-top: 0px !important;
        margin-right: -10px !important;
    }
}

@media only screen and (max-width: 860px) {
    .box-header>.box-tools {
        position: relative !important;
        margin-right: 5px !important;
        margin-top: 0px !important;
    }
}

@media only screen and (max-width: 490px) {
    div.dataTables_wrapper div.dataTables_filter {
        width: 98%;
        display: flex;
    }

    div.dataTables_wrapper div.dataTables_filter label {
        width: 84%;
    }

    .table-title a {
        margin-top: -34px !important;
        margin-right: 10px !important;
    }

    .box-header>.box-tools {
        position: absolute !important;
        margin-top: 51px !important;
        margin-right: 120px !important;
    }

    .box-header {
        padding: 10px !important;
    }
}

.dt-buttons {
    display: none !important;
}
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <section class="content-header page-title">
        <div>
            <div style="text-align:center;">
               <h2>Cron Job</h2>
            </div>

        </div>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">

            <div class="col-md-12">
                <div class="box box-success">
         <div class="box-header" style="padding:0px;">

          <div class="box-tools pull-right" style="position: absolute !important;margin-top: 7px !important;z-index: 1;margin-right: 150px;">
            <div class="table-title">

              <a href="{{route('cronjob.create')}}">Add Cronjob</a>
          </div>
      </div>
  </div>

  <div class="col-md-12">

     @if ( session()->has('success') )
     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
     @endif
     @if ( session()->has('error') )
     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
     @endif  
     <div class="table-responsive">
      <table class="table table-hover table-bordered" id="cronjob_table">
       <thead>
        <tr>
         <th style="width:5%; min-width:60px;">No</th>
         <th style="width:14%; min-width:150px;">Name</th>
         <th style="width:8%; min-width:150px;">Run Time</th>
         <th style="width:30%; min-width:150px;">Command</th>
         <th style="width:8%; min-width:150px;">Created</th>           
         <th style="width:8%;">Action </th>
     </tr>
 </thead>
 <tbody>
    <?php 
    $i=1;
    $alllistcronjob=DB::table('tbl_cronjob')->get();
    foreach($alllistcronjob as $alllistcr)
    {
    ?>

   <tr>
     <td  class="text-center" style="text-align:center">{{$i}}</td>
     <td>{{$alllistcr->name}}</td>
     <td>{{$alllistcr->run_time}}</td>
     <td>{{$alllistcr->path}}</td>     
     <td style="width:128px;" class="text-center"><?php 
     $date = new DateTime($alllistcr->created);
        echo $date->format('m/d/Y');
     ?></td>
     <td class="text-center"><a class="btn-action btn-view-edit" href="{{route('cronjob.edit', $alllistcr->id)}}"><i class="fa fa-edit"></i></a>
      <form action="{{ route('cronjob.destroy',$alllistcr->id) }}" method="post" style="display:none" id="delete-id-{{$alllistcr->id}}">
        {{csrf_field()}} {{method_field('DELETE')}}
    </form>
   
     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$alllistcr->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> </td>
</tr>
<?php 
$i++;
} ?>

</tbody>
</table>

</div>
</div>
            </div>
        </div>
    </section>
    <!--</div>-->
    <!-- Modal -->
   <script>
$(document).ready(function() {
    var table = $('#cronjob_table').DataTable({
        "pagingType": "input",
        dom: 'Bfrtlip',
        "columnDefs": [{
            "searchable": true,
            "orderable": true,
            "targets": 0
        }],
    })
})
    
    </script>

    @endsection()