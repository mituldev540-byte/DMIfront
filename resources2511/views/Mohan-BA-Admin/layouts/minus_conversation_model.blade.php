 <div class="curency curency_ref" id="div">

      <?php 
        $noterelatedarray=[];
         foreach($conversation_sheet as $sheetlist)
        {
            $noterelatedarray[]=$sheetlist->conrelatedname;   
        }
      ?>

        <div class="col-md-12 col-sm-12 col-xs-12">

            <div class="table-responsive">

                <table class="table table-bordered" id="admintable">

                <thead>
                <tr>
                    <th>Name</th>
                    <th style="width: 15%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($relatedNames1 as $cur)
                <?php 
                $check = DB::table('conversation_sheet')->where('conrelatedname',$cur->relatednames)->get()->count();
                ?>
                <tr>
                    <td>
                    <div id="relatednames{{$cur->id}}_container">
                    <span id="relatednames{{$cur->id}}_text">{{$cur->relatednames}}</span>
                       
                            <form action="" method="post" name="typeofcommercialbond_ajax">
                                {{ csrf_field() }}
                                <div class="input-container" id="editInput_{{$cur->id}}" style="display: none;">
                                <input type="hidden" id="positionid" name="id" value="{{ $cur->id }}">
                                        <input type="text" id="relatednames{{$cur->id}}" name="relatednames" value="{{ $cur->relatednames }}">
                                        <input type="submit" name="submit" class="updateaprofileagent btn btn-success" data-id="{{ $cur->id }}" value="Save">
                                        
                                    </form>
                                </div>
                                
                            </td>
                            <td style="text-align: center; ">
                                <div style="display: flex;align-items: center;justify-content: center;"> 
                                    <a class="btn-action btn-view-edit mb-g">
                                        <span><i class="fa fa-edit removeButton" data-id="{{$cur->id}}" style=""></i></span>
                                        
                                    </a> 
                                    
                                
                                    <?php
                                    if($check>0)
                                    {?> 
                                    <a class="btn-action" data-toggle="modal" data-target="#UserrightsModaldelete11">
                                        <i class="fa fa-trash btn btn-danger" style="text-align:center;padding:6px!important;background: transparent;"></i>
                                    </a>
                                

                                            <?php
                                    }else{

                                    ?>
                                    <a class="deleterelated" style="color:#000;display: inline-block;" id="{{$cur->id}}" data-name="{{$cur->relatednames}}">
                                        <i class="fa fa-trash btn btn-danger" style="text-align:center;padding:6px!important;background: transparent;"></i>
                                    </a>
                                    <?php } ?>
                                </div>

                            </td>
                </tr>
                @endforeach
            </tbody>
            </table>
               
        </div>
       
    </div>

</div>
<div id="UserrightsModaldelete11" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModaldelete11" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">Delete Option</h5>
				<button type="button" class="close consheetdeletemodal"   aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					This data is already being used elsewhere. Please remove it from there first before deleting this item
				</p>
			</div>
		</div>
	</div>
</div>
<script>
$(document).on('click', '.consheetdeletemodal', function() {
    // Optional alert for testing
    
    
    // Close the modal with ID
    $('#UserrightsModaldelete11').modal('hide');
});
</script>
 <script type="text/javascript">
        $(document).ready(function() {
            var table = $('#admintable').DataTable({
                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
            });
        });
    </script>
      <script>
      $(document).ready(function() {
                /* $(document).on('click','.removeButton',function(e) {
                    var inputContainer = document.querySelector(".input-container");
                    var target = e.target;
                    var data=$(target).attr('data-id');

                    var editInput = document.getElementById("editInput_"+ data);

                    $('#editInput_'+data).show();
                }); */
            });

        $(document).ready(function() {
        $(".updateaprofileagent").click(function(e) {
            e.preventDefault();
            var id = $(this).attr("data-id");
            var name = $('#relatednames' + id).val();
            //location.reload();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

             var id = $(this).attr("data-id");
            var name = $('#relatednames'+id).val();
         
            $.ajax({
            type: "GET", 
            url: "{{ route('updatearalatednamessheet') }}",
            data: { name: name, id: id },
            success: function(response) {
                alert('Successfully Updated');
                $('#basicExampleModal3').modal('hide');
                setTimeout(function() {
                    $('#relatednames' + id + '_text').text(response.updatedName).show();
                    $('#editInput_' + id).hide(); 
                }, 1000);
            },
            error: function(xhr, status, error) {
                alert('Error updating. Please try again.');
                console.log(xhr.responseText);
            }
        });
        });
        $(document).on('click', '.removeButton', function(e) {
        var id = $(this).attr('data-id');
        $('#editInput_' + id).show();
        $('#relatednames' + id + '_text').hide(); // Hide span text while editing
    });
  
   
    });
</script>

         
