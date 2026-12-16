<div class="clearfix"></div>
		<footer>
			<div class="container-fluid">
				<p class="copyright">&copy; 2018 <a href="#" target="_blank">Do My Insurance</a>. All Rights Reserved.</p>
			</div>
		</footer>
		
<!-- jQuery 3 -->
		
			</div>
 <script>
        //When the page has loaded.
        $( document ).ready(function(){
            $('.alert-success').fadeIn('slow', function(){
               $('.alert-success').delay(5000).fadeOut(); 
            });
        });
</script>

<script>
        //When the page has loaded.
        $( document ).ready(function(){
            $('.alert-danger').fadeIn('slow', function(){
               $('.alert-danger').delay(5000).fadeOut(); 
            });
        });
        
        
   
</script>


<script type="text/javascript">

    $(document).ready(function() {
    $('#sampleTable3').DataTable( {
        dom: 'Bfrtip',
        
        buttons: [
            {
                extend:    'copyHtml5',
                text:      '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',
                titleAttr: 'Copy'
            },
            {
                extend:    'excelHtml5',
                text:      '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                titleAttr: 'Excel'
            },
            {
                extend:    'csvHtml5',
                text:      '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                titleAttr: 'CSV'
            },
            {
                extend:    'pdfHtml5',
                text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',
                titleAttr: 'PDF'
            },
            {
                extend:    'print',
                text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',
                titleAttr: 'Print'
            }
        ]

    } );
} );

</script>

</body>
</html>