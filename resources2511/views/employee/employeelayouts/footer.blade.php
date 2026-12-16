<script>
$(document).on("change", ".number_format", function () {
    //set number format script
    $(".number_format").each(function(){
        console.log('ewf');
        if($(this).val() != 'NaN' && $.isNumeric($(this).val())){
            var float_val = parseFloat($(this).val()).toFixed(2);
            $(this).val(float_val);
        }
    })
});

$(".number_format").change();
</script>

<div class="clearfix"></div>
		<footer>
			<div class="container-fluid">
				<p class="copyright">&copy; 2018 <a href="#" target="_blank">Do My Insurance</a>. All Rights Reserved.</p>
			</div>
		</footer>
	</div>
	
</body>
</html>