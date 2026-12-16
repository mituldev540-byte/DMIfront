<div class="curency curency_ref" id="div">
   <?php 
    $noterelatedarray=[];
     foreach($conversation_sheet as $sheetlist)
     {
         $noterelatedarray[]=$sheetlist->conrelatedname;   
     }
    ?>
         @foreach($relatedNames1 as $cur)
          <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">
              <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">
                 <form action="" method="post" name="typeofcommercialbond_ajax"  >
                    {{ csrf_field() }}
                    <div class="input-container" id="editInput_{{$cur->id}}" style="display: none;">
                        <input type="hidden" id="positionid" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                        <input type="text" id="relatednames{{$cur->id}}" name="relatednames" value="{{ $cur->relatednames }}" placeholder="Edit something...">
                        <input type="submit" name="submit" class="updateaprofileagent" data-id="{{ $cur->id }}" value="Save">
                    </div>
                 </form>
                
              <a class="deleterelated" style="color:#000;" id="{{$cur->id}}" data-name="{{$cur->relatednames}}">{{$cur->relatednames}}
               <?php

              if (in_array($cur->relatednames, $noterelatedarray))
              {
              }else{
              ?>
              <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span>
            <?php } ?>
            </a>
            <span class="">
              
                <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$cur->id}}"  style="padding: 3px!important;cursor: pointer;font-size: 11px !important;"></i>
                </span>
              </div>
          </div>
          @endforeach  
          </div>
          <script type="text/javascript">
              $(document).ready(function() {
                $(document).on('click','.removeButton',function(e) {
                    var inputContainer = document.querySelector(".input-container");
                    var target = e.target;
                    var data=$(target).attr('data-id');

                    var editInput = document.getElementById("editInput_"+ data);

                    $('#editInput_'+data).show();
                });
            });

                 $(document).ready(function() {
        // Wait for the document to be fully loaded before attaching the click event.
        $(".updateaprofileagent").click(function(e) {
            location.reload();
            e.preventDefault(); // Prevent the default click behavior if the element is a link.

           // Display an alert to check if the event is triggered.

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

             var id = $(this).attr("data-id");
            var name = $('#relatednames'+id).val();
         
            // Make sure that the route URL is correctly defined.
            $.ajax({
                type: "get",
                url: "{{ route('memberupdatearalatednamessheet') }}",
                data: {
                    name: name,id:id
                },
                success: function(data) {
                     alert('Successfully Updated');
                     //$('#editInput_'+data.data).hide();
                }
            });
        });
    });
          </script>