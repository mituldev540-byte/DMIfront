<style>
    .modal-footer {
    border: none;
}
</style>

<div class="currency currency_ref" id="div">
    <?php 
    $noterelatedarray = [];
    foreach($conversation_sheet as $sheetlist) {
        $noterelatedarray[] = $sheetlist->conrelatedname;   
    }
    ?>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="table-responsive">
            <table class="table table-bordered" id="sampleTable3categorybond">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Actions</th>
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
                                            <input type="text" id="relatednames{{$cur->id}}" name="relatednames" value="{{ $cur->relatednames }}" placeholder="Edit something...">
                                            <input type="submit" name="submit" class="updateaprofileagent" data-id="{{ $cur->id }}" value="Save">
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
                                { ?>
                                <a href="#" data-toggle="modal" data-target="#UserrightsModaldelete1" style="color:#000;" id="{{$cur->id}}">
                                    <span>
                                        <i class="fa fa-trash btn btn-danger" style="text-align:center;padding:6px!important;background: transparent;"></i>
                                    </span>
                                </a>
                                <?php }else{
                                ?>
                                <a class="deleterelated1" style="color:#000;" id="{{$cur->id}}">
                                    <span>
                                        <i class="fa fa-trash btn btn-danger" style="text-align:center;padding:6px!important;background: transparent;"></i>
                                    </span>
                                </a>
                                <?php } ?>
                            </td>
                        </tr>
                    @endforeach 
                </tbody>
            </table>
        </div>
    </div>
</div>
<div id="UserrightsModaldelete1" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModaldelete" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">Data In Use</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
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
<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#sampleTable3categorybond').DataTable({
                dom: 'frtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
            });
        });
    </script>

<script type="text/javascript">             
$(document).ready(function() {
    $(".updateaprofileagent").click(function(e) {
        e.preventDefault(); // Prevent default form submission

        var id = $(this).attr("data-id");
        var name = $('#relatednames' + id).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: "GET", // Ensure method matches your Laravel route
            url: "{{ route('memberupdatearalatednamessheet') }}",
            data: { name: name, id: id },
            success: function(response) {
                alert('Successfully Updated');

                $('#basicExampleModal3').modal('hide');
                // Wait for 1 second before updating the displayed text
                setTimeout(function() {
                    $('#relatednames' + id + '_text').text(response.updatedName).show(); // Update the span text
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
        $('#relatednames' + id + '_text').hide(); // Hide span text while editing
    });
});
</script>

