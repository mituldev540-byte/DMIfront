<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class general_setting extends Model
{
   protected $fillable = ['dateformate','Amount','Zip_Code_Format','Telephone_Format','Work_Status_ColorPlaning','Work_Status_ColorOn_Hold','Work_Status_ColorWork_Alocated','Work_Status_ColorWork_U_P','Work_Status_ColorWork_Hold','Work_Status_ColorReady_For_Test','Work_Status_ColorCorrection','Work_Status_ColorReady_fro_Final_Check','Work_Status_ColorLive_Successfully','Work_Priority_Color_CodeRegular','Work_Priority_Color_CodeUregent','Work_Priority_Color_CodeVery_Urgent','Save_ButtoN_Size','Save_Button_Color','Cancel_Button_Size','Cancel_Button_Color','Send_Button_Size','Send_Button_Color','Edit_icon_Size','Edit_icon_Color','Delete_Icon_Size','Delete_Icon_Color','Link_jump_to_Size','Link_jump_to_Color','created_at','updated_at','views_Icon_Color','effective_date','usa_date_Alignment','usa_date_note','activecolorbutton','activefinalcolor','inactivecolorbutton','inactivefinalcolor'];
}
