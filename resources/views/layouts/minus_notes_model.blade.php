<div class="curency curency_ref" id="div">
         @foreach($notesRelated1 as $cur)
          <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">
              <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">
                  
              <a class="deletenotes" style="color:#000;" id="{{$cur->id}}">{{$cur->notesrelated}}
              
              <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;"></i></span></a>
              </div>
          </div>
          @endforeach  
          </div>