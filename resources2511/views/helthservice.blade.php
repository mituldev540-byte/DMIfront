@extends('front-section.app')
@section('main-content')
<style type="text/css">
.help-block strong { color:#a94442; font-size:15px; font-weight:normal; margin-left:28px; }
.help-block { color:#a94442; }
#residential-error { position:absolute; top:-18px; }
.navbar.slider-from-navbar { opacity:0; pointer-events:none; min-height:auto; }
.step-box { border-top:0; }
.slider-from { margin: 20px 0 60px; }
.slider-from-tab { float:left; width:100%; padding:14px 10px 10px 10px; }
.resi { display: none;} 
.commmerical { display:none;}
.plus { font-size:25px !important; padding: 3px 0 0 10px !important; }
.create_my { margin:0 auto; width:100%; float:left; text-align:center; }
.create_my_btn { 
        margin-bottom: -57px;
    z-index: 1000;
    margin-top: 0px;
    margin-right: 0px;
    position: relative;
    padding: 7px 12px;}
    .description {
  padding-left: 15px;
  border-left: 2px solid #000;
}
ul.breadcrumbs {
  padding: 0px;
  font-size: 0px;
  line-height: 0px;
  display: inline-block;
  width:100%;
  height: 40px;
}
ul.breadcrumbs li {
  position: relative;
    margin: 0px 0px;
    padding: 0px;
    list-style: none;
    list-style-image: none;
    display: inline-block;
    width: 33.2%;
    text-align: center;
    transition: 0.3s ease;
}
ul.breadcrumbs li.active:before {
  border-left: 10px solid #f1b306;
}
ul.breadcrumbs li:before {
  content: "";
  position: absolute;
  right: -9px;
  top: -1px;
  z-index: 20;
  border-left: 10px solid #fff;
  border-top: 22px solid transparent;
  border-bottom: 22px solid transparent;
  transition: 0.3s ease;
}
ul.breadcrumbs li:after {
  content: "";
  position: absolute;
  right: -10px;
  top: -1px;
  z-index: 10;
  border-left: 10px solid #ccc;
  border-top: 22px solid transparent;
  border-bottom: 22px solid transparent;
}
ul.breadcrumbs li.active a {
  color: #ffffff;
  background: #f1b306;
}
ul.breadcrumbs li.first {
  border-left: none;
}
ul.breadcrumbs li.first a {
  
  padding-left: 20px;
  border-radius: 5px 0px 0px 5px;
}
ul.breadcrumbs li.last:before {
  display: none;
}
ul.breadcrumbs li.last:after {
  display: none;
}
ul.breadcrumbs li.last a {
  padding-right: 20px;
  border-radius: 0px 5px 5px 0px;
}
ul.breadcrumbs li a {
  display: block;
  font-size: 18px;
  line-height: 40px;
  color: #757575;
  padding: 0px 15px 0px 25px;
  text-decoration: none;
  background: #fff;
  border: 1px solid #ddd;
  white-space: nowrap;
  overflow: hidden;
  transition: 0.3s ease;
}
.login-heading h4{
    color:#ffffff;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css">
  <?php 
   $getcompany=DB::Table('insurancecompany')->where('homepagedisplay','1')->get();
  ?>  

    <div class="web-insurance-services">
    <div class="container">
      <div class="title">
        <h2>Show Map</h2>
        <div class="line"></div>
      </div>
      <div class="insurance-services">
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12">
           <div class="statebox">
                 <select class="form-control"  id="countryid">
                     <option value="0">Select Country</option>
                     <option value="USA">United States Of America</option>
                    <option value="IND">India</option>
                 </select>
              </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <?php
            $st=DB::Table('state')->get();
            ?>
              <div class="statebox">
                 <select class="form-control"  id="statueid">
                     <option value="0">Select State</option>
                    
                 </select>
              </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
     
              <div class="statebox">
                 <select class="form-control"  id="statenameval">
                     <option value="0">Select Product</option>
                     <option value="Individuals & Families">Individuals & Families</option>
                    <option value="Small Group">Small Group</option>
                    <option value="Medicare Advantage">Medicare Advantage</option>
                 </select>
              </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
      
              <div class="statebox">
                 <select class="form-control"  id="statenameval">
                     <option value="0">Select language</option>
                      <option value="English">English</option>
                       <option value="Español">Español</option>
                 </select>
              </div>
          </div>
         </div>
      </div>
     </div>
     </div>     

       
  <div class="web-insurance-services">
    <div class="container">
      <div class="title">
        <h2>Plans</h2>
        <div class="line">

        </div>
      </div>
      <div class="wrapper center-block">
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
              <h4 class="panel-title">
                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                  2024
                </a>
              </h4>
            </div>
            <?php 
            $getdetails=DB::Table('products')->where('industry_year','2024')->get();
            ?>
            <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
              @foreach($getdetails as $getdetail)
              <?php 
                $statename=DB::Table('product_state_master')->where('product_id',$getdetail->id)->first();
              ?>
                @if($getdetail->displayinhome=='Yes')
                  <div class="panel-body">
                  @if($getdetail->product_type=='aca') ACA (Health Care) @endif | {{$getdetail->country}} | {{$statename->state_code}} | {{$getdetail->product_subtype}} | {{$getdetail->industry_year}} 
                   @if(isset($getdetail->product_image))
                  <span style="float: right;"> <a  class="h-1gxJ9Lqbh-v28tKj4eIAMG h-1IMpwpp_cB4uMmT34FvnZS" href="{{asset('public/product_image')}}/{{$getdetail->product_image}}" target="blanck">Plan Summary Download </a></span>
                  @endif
                  @if(isset($getdetail->plan_brochure))
                   <span style="float: right;"> <a  class="h-1gxJ9Lqbh-v28tKj4eIAMG h-1IMpwpp_cB4uMmT34FvnZS" href="{{asset('public/plan_brochure')}}/{{$getdetail->plan_brochure}}" target="blanck">Plan Brochure Download |</a></span>
                   @endif
                  </div>
                @endif
             @endforeach
            </div>
          </div>

          <!--<div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingTwo">
              <h4 class="panel-title">
                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  2023
                </a>
              </h4>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
              <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
              </div>
            </div>
          </div>-->
        </div>
      </div>
    
    </div>
  </div>
  <div class="web-insurance-services">
    <div class="container">
      <div class="title">
        <h2>Network</h2>
        <div class="line">

        </div>
      </div>
      <div class="wrapper center-block">
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
              <h4 class="panel-title">
                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOnenet" aria-expanded="false" aria-controls="collapseOne">
                  2024
                </a>
              </h4>
            </div>
            <?php 
            $getdetails=DB::Table('products')->where('industry_year','2024')->get();
            ?>
            <div id="collapseOnenet" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
              @foreach($getdetails as $getdetail)
              <?php 
                $statename=DB::Table('product_state_master')->where('product_id',$getdetail->id)->first();
              ?>
                @if($getdetail->displayinhome=='Yes')
                  <div class="panel-body">
                  @if($getdetail->product_type=='aca') ACA (Health Care) @endif | {{$getdetail->country}} | {{$statename->state_code}} | {{$getdetail->product_subtype}} | {{$getdetail->industry_year}} 

                   @if(isset($getdetail->product_image))
                  <span style="float: right;"> <a  class="h-1gxJ9Lqbh-v28tKj4eIAMG h-1IMpwpp_cB4uMmT34FvnZS" href="{{asset('public/product_image')}}/{{$getdetail->product_image}}" target="blanck">Plan Summary Download </a></span>
                  @endif
                  @if(isset($getdetail->plan_brochure))
                   <span style="float: right;"> <a  class="h-1gxJ9Lqbh-v28tKj4eIAMG h-1IMpwpp_cB4uMmT34FvnZS" href="{{asset('public/plan_brochure')}}/{{$getdetail->plan_brochure}}" target="blanck">Plan Brochure Download |</a></span>
                   @endif
                  </div>
                @endif
             @endforeach
            </div>
          </div>

          <!--<div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingTwo">
              <h4 class="panel-title">
                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  2023
                </a>
              </h4>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
              <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
              </div>
            </div>
          </div>-->
        </div>
      </div>
    
    </div>
  </div>

  <link href="https://financialservicecenter.net/public/frontcss/css/jsmaps.css" rel="stylesheet" type="text/css" />

    <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>-->


<script src="https://financialservicecenter.net/public/frontcss/js/jsmaps-libs.js" type="text/javascript"></script>
   

    <script src="https://financialservicecenter.net/public/frontcss/js/jsmaps.min.js" type="text/javascript"></script>

    <script src="https://financialservicecenter.net/public/frontcss/js/usa.js" type="text/javascript"></script>
    <script type='text/javascript' src="https://financialservicecenter.net/public/dashboard/js/jquery.maskedinput.js"></script>
<script src="https://financialservicecenter.net/public/dashboard/js/jquery.maskedinput.min.js"></script>

  <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
  
  <script type="text/javascript">
    $(function() {  

      $('#usa-map').JSMaps({
        map: 'usa'
      });
    });
     $(document).on('change', '.statess', function () 
    {
        var stname =$('.statess').val();
          $.ajax({
              type : 'post',
              url : '{{route("getcompanylogo")}}', //Here you should put your query 
              data : {"_token": "{{ csrf_token() }}",'id':stname}, 
              success : function(response){
                $('.firstimeshowdata').hide();
                $('.showhtmldataajax').show();
                $('.showhtmldataajax').html('');
                $(response.result).each(function(i,v)
                  {   
                       $('.showhtmldataajax').append(v);
                  });
              }
          });
      });
      $(document).on('click', '.jsmaps', function () 
      {
          var stname =$('.statess').val();
          $.ajax({
                type : 'post',
                url : '{{route("getcompanylogo")}}', //Here you should put your query 
                data : {"_token": "{{ csrf_token() }}",'id':stname}, 
                success : function(response){
                  $('.firstimeshowdata').hide();
                  $('.showhtmldataajax').show();
                  $('.showhtmldataajax').html('');
                 $(response.result).each(function(i,v)
                  {   
                       $('.showhtmldataajax').append(v);
                  });
                }
            });
      });
      $(document).on('change', '#countryid', function () 
      {
          var stname =$('#countryid').val();
          $.ajax({
                type : 'post',
                url : '{{route("getstatusname")}}', //Here you should put your query 
                data : {"_token": "{{ csrf_token() }}",'id':stname}, 
                success : function(response){
                  $(response.result).each(function(i,v)
                  {   
                       $('#statueid').append(v);
                  });
                 
                }
            });
      });
     
  </script>


<script>
    $('.panel-collapse').on('show.bs.collapse', function () {
    $(this).siblings('.panel-heading').addClass('active');
  });

  $('.panel-collapse').on('hide.bs.collapse', function () {
    $(this).siblings('.panel-heading').removeClass('active');
  });
</script>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">



<style>
@media(max-width:992px){
 .wrapper{
  width:100%;
} 
}
.panel-heading {
  padding: 0;
	border:0;
}
.panel-title>a, .panel-title>a:active{
	display:block;
	padding:15px;
  color:#555;
  font-size:16px;
  font-weight:bold;
	text-transform:uppercase;
	letter-spacing:1px;
  word-spacing:3px;
	text-decoration:none;
}
.panel-heading  a:before {
   font-family: 'Glyphicons Halflings';
   content: "\e114";
   float: right;
   transition: all 0.5s;
}
.panel-heading.active a:before {
	-webkit-transform: rotate(180deg);
	-moz-transform: rotate(180deg);
	transform: rotate(180deg);
} 
</style>

@endsection