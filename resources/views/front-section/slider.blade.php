@foreach($slider as $slide)
<div class="item @if ($loop->first) active @endif"><img class="img-responsive" src="{{ s3_public_url('images/slider_images/' . $slide->slider_image) }}" alt="{{$slide->slider_name}}"></div>
@endforeach	