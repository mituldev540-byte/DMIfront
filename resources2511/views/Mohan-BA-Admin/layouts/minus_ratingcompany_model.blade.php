<div class="curency curency_ref" id="div">

         @foreach($companies as $cur)

          <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">

              <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">

                <?php $check = DB::table('ins_rating_info')->where('rating_company',$cur->company_name)->get();
                if(count($check))
                {  ?>   

                <a href="#" data-toggle="modal" style="color:#000;" data-target="#UserrightsModaldelete1">{{$cur->company_name}}
              <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>

              <?php } else { ?>
              <a class="deleteratingcompany" style="color:#000;" id="{{$cur->id}}" data-name="{{$cur->company_name}}">{{$cur->company_name}}
              <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
              <?php } ?>

              </div>

          </div>

          @endforeach  

          </div>
<div id="UserrightsModaldelete1" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModaldelete1" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">Delete Option</h5>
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