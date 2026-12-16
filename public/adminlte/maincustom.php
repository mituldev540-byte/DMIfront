<?php
header("Content-type: text/css; charset: UTF-8");

$saveButtonColor = DB::table('general_settings')
    ->where('name', 'Save_Button_Color')
    ->value('value');
?>



.btn_new_save {
    background-color: <?php echo $saveButtonColor ?: '#ffffff'; ?> !important; /* Default to white */
}
