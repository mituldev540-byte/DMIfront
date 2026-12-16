<style>
    .modal-footer {
    border: none;
}
</style>
<div class="curency curency_ref" id="div">
    <?php 
    $noterelatedarray=[];
     foreach($notes_sheet as $sheetlist)
     {
         $noterelatedarray[]=$sheetlist->noterelated;   
     }
    ?>
   <div class="col-md-12 col-sm-12 col-xs-12">

        <div class="table-responsive">

            <table class="table table-bordered" id="brokernotetable">
                <thead>
                    <tr>
                        <th>Notes Related</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
            @foreach($notesRelated1 as $cur)
            <?php 
                $check = DB::table('notes_sheet')->where('noterelated',$cur->notesrelated)->get()->count();
            ?>
            <tr>
                        <td>
                            <div id="notesrelated{{$cur->id}}_container">
                                <span id="notesrelated{{$cur->id}}_text">{{$cur->notesrelated}}</span>
                    <form action="" method="post" name="typeofcommercialbond_ajax"  >
                            {{ csrf_field() }}
                            <div class="input-container" id="editInput_{{$cur->id}}" style="display: none;">
                                <input type="hidden" id="positionid" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                <input type="text" id="notesrelated{{$cur->id}}" name="notesrelated" value="{{ $cur->notesrelated }}" placeholder="Edit something...">
                                <input type="submit" name="submit" class="brokerupdateaprofileagent" data-id="{{ $cur->id }}" value="Save">
                            </div>
                         </form>
                            </div>
                        </td>
                        <td>
                        <a class="btn-action btn-view-edit mb-g">
                                <span><i class="fa fa-edit removeButton" data-id="{{$cur->id}}" style="cursor: pointer;"></i></span>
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
                            <a class="deletenotes1" style="color:#000;" id="{{$cur->id}}">
                                
                                <span><i class="fa fa-trash btn btn-danger" style="text-align:center;padding:6px!important;background: transparent;"></i></span>
                                <?php } ?>
                                
                            </a>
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
				<button type="button" class="close notesmodaldelete"  aria-label="Close" style="position: absolute; top: 0; right: 8px;">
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
$(document).on('click', '.notesmodaldelete', function() {
    // Optional alert for testing
    
    
    // Close the modal with ID
    $('#UserrightsModaldelete11').modal('hide');
});
</script>
<script>
$(document).ready(function() {
    var table = $('#brokernotetable').DataTable( {
        dom: 'frtlip',
    "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": 0
        } ],
        "order": [[ 0, 'asc' ]],
        
            } );

        } );
</script>    
  
<!-- <script type="text/javascript">             
$(document).ready(function() {
    $(".brokerupdateaprofileagent").click(function(e) {
        e.preventDefault(); // Prevent default form submission

        var id = $(this).attr("data-id");
        var name = $('#notesrelated' + id).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: "GET", // Ensure method matches your Laravel route
            url: "{{ route('brokerupdatearalatednamesnote') }}",
            data: { name: name, id: id },
            success: function(response) {
                alert('Successfully Updated');

                $('#basicExampleModal4').modal('hide');
                // Wait for 1 second before updating the displayed text
                setTimeout(function() {
                    $('#notesrelated' + id + '_text').text(response.updatedName).show(); // Update the span text
                    $('#editInput_' + id).hide(); // Hide input field after update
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
        $('#notesrelated' + id + '_text').hide(); // Hide span text while editing
    });
});
</script> -->

<!-- Load jQuery first -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript">             
$(document).ready(function() {

    // Save updated value
    $(document).on("click", ".brokerupdateaprofileagent", function(e) {
        e.preventDefault(); 

        var id = $(this).data("id");
        var name = $('#notesrelated' + id).val();

        $.ajax({
            url: "{{ route('brokerupdatearalatednamesnote') }}", 
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                name: name
            },
            success: function(response) {
                $('#notesrelated' + id + '_text').text(response.updatedName).show();
                $('#editInput_' + id).hide(); 
                $('#basicExampleModal4').modal('hide'); // Close modal
            },
            error: function(xhr) {
                alert('Error updating. Please try again.');
                console.log(xhr.responseText);
            }
        });
    });

    // Show edit input field
    $(document).on('click', '.removeButton', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#editInput_' + id).show();
        $('#notesrelated' + id + '_text').hide();
    });

});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>