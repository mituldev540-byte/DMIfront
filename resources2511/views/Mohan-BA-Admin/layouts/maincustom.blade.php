<?php
use Illuminate\Support\Facades\DB;
header("Content-type: text/css; charset: UTF-8");
$saveButtonColor = DB::table('general_settings')->first();
?>
<style>

    /*-- Button -- Size / Color ---  */

    .btn_new_save {
        width: <?php echo  $saveButtonColor->Save_ButtoN_Size ;?> !important;
        height: 26px !important;
        color: #fff;
        padding:0px !important; 
        border-radius:7px !important;
        margin: 0 !important;
        background-color: <?php echo $saveButtonColor->Save_Button_Color ?: '#ffffff'; ?> !important;
    }
    .btn_new_cancel{
        width: 78px !important;
        height: 26px !important;
        color: #fff;
        padding:0px !important; 
        border-radius:7px !important;
        margin: 0 !important;
        background:<?php echo  $saveButtonColor->Cancel_Button_Color ;?> !important;

    }

    .send_btn{
        color: #fff;
        padding: 0px !important;
        width: 78px !important;
        height: 26px !important;
        border-radius: 7px !important;
        display: inline-block;
        text-align: center;
        font-weight: bold;
        background:<?php echo  $saveButtonColor->Send_Button_Color ;?> !important;
    }

    .button-box > ul,.btn-box > ul{
        display: flex;
        justify-content: center;
        align-items: center;
        column-gap: <?php echo  $saveButtonColor->Save_and_Cancel_between_space ;?> !important;
        list-style: none;
        padding: 0;
        margin-top: 10px;
    }
    .add_client{
        color: #fff;
        border: none;
        font-weight: 400;
        text-align: center;
        line-height: 30px;
        display: inline-block;
        background:<?php echo  $saveButtonColor->Add_client_Color ;?> !important;
        width:<?php echo  $saveButtonColor->Add_client_Size ;?>px  !important;
        height:<?php echo  $saveButtonColor->Add_client_height ;?>px  !important;
    }

    .next_btn{
        <?php echo  $saveButtonColor->nextbuttoncss ;?> 
    }

    .prev_btn{
        <?php echo  $saveButtonColor->previousbuttoncss ;?> 
    }

    .reset_btn{
        height: 30px !important;
        color: #fff !important;
        border: none;
        font-weight: 400;
        text-align: center;
        line-height: 30px;
        display: inline-block;
        background:<?php echo  $saveButtonColor->resetbutton_Color ;?> !important;
        width:<?php echo  $saveButtonColor->Reset_Size ;?>px !important;

    }
    .refresh_btn{
        padding: 4px 15px;
        width: 40px;
        display: inline-block;
        color: #fff;
        background:<?php echo  $saveButtonColor->Refreshbutton_Color ;?> !important;

    }
    .static_btn{
        padding: 4px 15px;
        width: 40px;
        display: inline-block;
        color: #fff;
        background:<?php echo  $saveButtonColor->staticcolor ;?> !important;

    }

    /*--  Priority Color ---  */

    .v_urgant_btn{
        background:<?php echo  $saveButtonColor->veryurgent ;?> !important;
        width: 120px !important;
        height: 26px !important;
        border: none;
        font-weight: 400;
        text-align: center;
        display: inline-block;
        color:#000;
        font-size: 15px;
        line-height: 14px;
        border-radius: 7px;
        margin-bottom: 0px;
    }
    .urgant_btn{
        background:<?php echo  $saveButtonColor->Urgent ;?> !important;
        width: 120px !important;
        height: 26px !important;
        border: none;
        font-weight: 400;
        text-align: center;
        display: inline-block;
        color:#000;
        font-size: 15px;
        line-height: 14px;
        border-radius: 7px;
        margin-bottom: 0px;
    }
    .regular_btn{
        background:<?php echo  $saveButtonColor->Regular ;?> !important;
        width: 120px !important;
        height: 26px !important;
        border: none;
        font-weight: 400;
        text-align: center;
        display: inline-block;
        color:#000;
        font-size: 15px;
        line-height: 14px;
        border-radius: 7px;
        margin-bottom: 0px;
    }
    .ppt_btn{
        background:<?php echo  $saveButtonColor->PPT_color ;?> !important;
        width: 120px !important;
        height: 26px !important;
        border: none;
        font-weight: 400;
        text-align: center;
        display: inline-block;
        color:#fff;
        font-size: 15px;
        line-height: 14px;
        border-radius: 7px;
        margin-bottom: 0px;
    }
    .bitr_btn{
        background:<?php echo  $saveButtonColor->BITR_color ;?> !important;
        width: 120px !important;
        height: 26px !important;
        border: none;
        font-weight: 400;
        text-align: center;
        display: inline-block;
        color:#fff;
        font-size: 15px;
        line-height: 14px;
        border-radius: 7px;
        margin-bottom: 0px;
    }
    .Corp_btn{
        background:<?php echo  $saveButtonColor->Corp_ren_color ;?> !important;
        width: auto !important;
        height: 26px !important;
        border: none;
        font-weight: 400;
        text-align: center;
        display: inline-block;
        color:#fff;
        font-size: 15px;
        line-height: 14px;
        border-radius: 7px;
        margin-bottom: 0px;
    }

    body{
        font-size: <?php echo  $saveButtonColor->fontsize ;?> !important;
    }

    /*--  Icon Color ---  */

    a i.fa.fa-edit, button i.fa.fa-edit{
        color:<?php echo  $saveButtonColor->Edit_icon_Color ;?> !important;
        border: 1px solid <?php echo  $saveButtonColor->Edit_icon_Color ;?> !important;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }
    a i.fa.fa-edit:hover, button i.fa.fa-edit:hover{
        background: <?php echo  $saveButtonColor->Edit_icon_Color ;?> !important;
        color: #fff !important;
    }

    a i.fa.fa-trash, button i.fa.fa-trash{
        color:<?php echo  $saveButtonColor->Delete_Icon_Color ;?> !important;
        border: 1px solid <?php echo  $saveButtonColor->Delete_Icon_Color ;?> !important;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }
    a i.fa.fa-trash:hover, button i.fa.fa-trash:hover{
        background: <?php echo  $saveButtonColor->Delete_Icon_Color ;?> !important;
        color: #fff !important;
    }

    a i.fa.fa-eye, button i.fa.fa-eye{
        color:<?php echo  $saveButtonColor->views_Icon_Color ;?> !important;
        border: 1px solid <?php echo  $saveButtonColor->views_Icon_Color ;?> !important;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }
    a i.fa.fa-eye:hover, button i.fa.fa-eye:hover{
        background: <?php echo  $saveButtonColor->views_Icon_Color ;?> !important;
        color: #fff !important;
    }

    a i.fa.fa-envelope, button i.fa.fa-envelope{
        color:#3db0e1 !important;
        border: 1px solid #3db0e1 !important;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }
    a i.fa.fa-envelope:hover, button i.fa.fa-envelope:hover{
        background: #3db0e1 !important;
        color: #fff !important;
    }


    /*--  Link / Jump --- Size / Color ---  */

    .jump-btn{
        height: 20px !important; 
        margin-top: 6px;
    }

    /*--  Sign --- Size / Color ---  */

    .plus-btn{
        display: inline-block;
        font-size: 14px; 
        color: #FFF !important; 
        padding: 2px 15px 2px; 
        border: 1px solid #333;
        background: <?php echo $saveButtonColor->signplus_Color; ?>;
        cursor: pointer;
        
    }
    .minus-btn{
        display: inline-block;
        font-size: 14px; 
        color: #FFF !important; 
        padding: 2px 15px 2px; 
        border: 1px solid #333;
        background: <?php echo $saveButtonColor->signminus_Color; ?>;
        cursor: pointer;
    }


</style>