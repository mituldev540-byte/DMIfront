<div class="curency curency_ref" id="div">

         @foreach($companies as $cur)

          <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;">

              <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">

                <?php $check = DB::table('ins_rating_info')->where('rating_company',$cur->company_name)->get();
                if(count($check))
                {  ?>  
                  <a href="#" data-toggle="modal" style="color:#000;" data-target="#UserrightsModaldelete1">{{$cur->company_name}}
              <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
              <?php } else { ?>
              <a class="deleteratingcompany" style="color:#000;" id="{{$cur->id}}" data-name="{{$cur->company_name}}">{{$cur->company_name}}
              <span class="pull-right"><i class="fa fa-trash" style="padding:6px!important;background: transparent !important; color:red;margin-bottom:0px;"></i></span></a>
              <?php } ?>
              </div>

          </div>

          @endforeach  

          </div>