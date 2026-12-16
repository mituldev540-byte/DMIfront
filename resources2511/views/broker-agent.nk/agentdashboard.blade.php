@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<!-- MAIN -->
		
		<div class="main">
			<!-- MAIN CONTENT -->
			<div class="main-content">
				<div class="container-fluid">
					<!-- OVERVIEW -->
					<div class="panel panel-headline">
						<div class="panel-heading">
							<h3 class="panel-title">Broker-Agent</h3>
						</div>
						<div class="panel-body">
							<div class="row">
								<div class="col-md-3">
									<div class="metric color1">
										<span class="icon"><i class="fa fa-users"></i></span>
										<p>
											<span class="number">1,252</span>
											<span class="title">Employee / User</span>
										</p>
									</div>
								</div>
								<div class="col-md-3">
									<div class="metric color2">
										<span class="icon"><i class="fa fa-tasks"></i></span>
										<p>
											<span class="number">203</span>
											<span class="title">Lead</span>
										</p>
									</div>
								</div>
								<div class="col-md-3">
									<div class="metric color3">
										<span class="icon"><i class="fa fa-info-circle"></i></span>
										<p>
											<span class="number">274,678</span>
											<span class="title">Policy</span>
										</p>
									</div>
								</div>
								<div class="col-md-3">
									<div class="metric color4">
										<span class="icon"><i class="fa fa-repeat"></i></span>
										<p>
											<span class="number">35%</span>
											<span class="title">Renewal</span>
										</p>
									</div>
								</div>
							</div>
							
						</div>
					</div>
					
				</div>
			</div>
			<!-- END MAIN CONTENT -->
		</div>
		<!-- END MAIN -->
		<div class="clearfix"></div>


		<script>
		$(document).ready(function(){
			$(".collapse").on('show.bs.collapse', function(e){
				$(".collapse").collapse("hide");
			});
		});
	</script>
		
@endsection()		