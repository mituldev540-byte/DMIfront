@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')

    <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Mohan-BA-Admin/task')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Task</h3>
      </div>
   </div>
</section>

<!-- MAIN -->
      <div class="content">
       <div class="row">
      <div class="col-md-12">
         <div class="box box-success">
             <div class="box-header">
              
            </div>
            <div class="card-body">
               <form method="post" action="{{route('hiring.update',$insurance->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">
                {{csrf_field()}} {{method_field('PATCH')}} 
                  
               <div class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Employee :</label>
                     <div class="col-md-8">
                        <div class="">
                           <select name="employee" id="employee" class="form-control fsc-input">
                              <option value="">Select Employee</option>
                              
                           </select>
                        </div>
                        @if ($errors->has('employee'))
                        <span class="help-block">
                        <strong>{{ $errors->first('employee') }}</strong>
                        </span>
                        @endif	
                     </div>
                  </div>
                  <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Title :</label>
                     <div class="col-md-8">
                        <div class="">
                           <input type="text" value="{{$task->title}}" name="title" id="title" class="form-control fsc-input">
                            <input type="hidden" value="{{$task->admin_id}}" name="admin_id" id="admin_id" class="form-control fsc-input">
                            
                        </div>
                        @if ($errors->has('title'))
                        <span class="help-block">
                        <strong>{{ $errors->first('title') }}</strong>
                        </span>
                        @endif	
                     </div>
                  </div>
                  
                  <div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Description :</label>
                     <div class="col-md-8">
                        <div class="">
                           <textarea id="editor1" name="description" rows="10" cols="80">{!!$task->content!!}</textarea>
                        </div>
                        @if ($errors->has('description'))
                        <span class="help-block">
                        <strong>{{ $errors->first('description') }}</strong>
                        </span>
                        @endif	
                     </div>
                  </div>
                  
                  <div class="card-footer">
					 <div class="col-md-2 col-md-offset-3">
                     <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save">
                     </div>
                     <div class="col-md-2 row">
                     <a class="btn_new_cancel" href="{{url('Mohan-BA-Admin/task')}}">Cancel</a> 
                     </div>
				</div>
               </form>
            </div>
         </div>
      </div>
   </div>
                  
            </div>
        






<!--<script>
   $(document).ready(function() {
  var dateInput = $('input[name="date"]'); 
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date())
  });

  $('#date').datepicker('setStartDate', truncateDate(new Date())); 
});

function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}
</script>-->
@endsection()