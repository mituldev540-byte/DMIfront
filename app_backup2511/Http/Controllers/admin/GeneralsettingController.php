<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Requests;

use App\Models\general_setting;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class GeneralsettingController extends Controller
{
// public function __construct()
//     {
//     $this->middleware('auth:admin');
//     } 
    public function index()
    {   
        $general_setting = general_setting::get();
        return view('Mohan-BA-Admin.generalsetting.generalsetting',compact(['general_setting']));
    }
    public function create()
    {
       $general_setting = general_setting::All(); 
       return view('Mohan-BA-Admin.generalsetting/create',compact('general_setting'));
    }
    public function store(Request $request)
    {
        $position = new general_setting;
        $position->Amount= $request->Amount;
       
        $position->Zip_Code_Format = $request->Zip_Code_Format;
        $position->Telephone_Format = $request->Telephone_Format;
        $position->Work_Status_ColorPlaning = $request->Work_Status_ColorPlaning;
        $position->Work_Status_ColorPlaningsend = $request->Work_Status_ColorPlaningsend;
        $position->Work_Status_ColorPlaningreceived = $request->Work_Status_ColorPlaningreceived;
        $position->Work_Status_ColorPlaningunder_process = $request->Work_Status_ColorPlaningunder_process;
        $position->Work_Status_ColorPlaningwaiting = $request->Work_Status_ColorPlaningwaiting;
        $position->Work_Status_ColorPlaningwaitingdone = $request->Work_Status_ColorPlaningwaitingdone;
        $position->Work_Status_ColorOn_Hold = $request->Work_Status_ColorOn_Hold;
        $position->Work_Status_ColorWork_Alocated = $request->Work_Status_ColorWork_Alocated;
        $position->Work_Status_ColorWork_U_P= $request->Work_Status_ColorWork_U_P;
        $position->Work_Status_ColorWork_Hold= $request->Work_Status_ColorWork_Hold;
        $position->Work_Status_ColorReady_For_Test= $request->Work_Status_ColorReady_For_Test;
        $position->Work_Status_ColorCorrection= $request->Work_Status_ColorCorrection;
        $position->Work_Status_ColorReady_fro_Final_Check= $request->Work_Status_ColorReady_fro_Final_Check;
        $position->Work_Status_ColorLive_Successfully= $request->Work_Status_ColorLive_Successfully;
        $position->Work_Priority_Color_CodeRegular= $request->Work_Priority_Color_CodeRegular;
        $position->Work_Priority_Color_CodeUregent= $request->Work_Priority_Color_CodeUregent;
        $position->Work_Priority_Color_CodeVery_Urgent= $request->Work_Priority_Color_CodeVery_Urgent;
        $position->workexpired= $request->Work_expired_Color_CodeVery_Urgent;
        $position->Save_ButtoN_Size= $request->Save_ButtoN_Size;
        $position->Save_Button_Color= $request->Save_Button_Color;
        $position->Cancel_Button_Size= $request->Cancel_Button_Size;
        $position->	Cancel_Button_Color= $request->	Cancel_Button_Color;
        $position->Send_Button_Size= $request->Send_Button_Size;
        $position->Send_Button_Color= $request->Send_Button_Color;
        $position->Edit_icon_Size= $request->Edit_icon_Size;
        $position->Edit_icon_Color= $request->Edit_icon_Color;
        $position->Delete_Icon_Size= $request->Delete_Icon_Size;
        $position->Delete_Icon_Color= $request->Delete_Icon_Color;
        $position->views_Icon_Color= $request->views_Icon_Color;
        $position->Link_jump_to_Size= $request->Link_jump_to_Size;
        $position->Link_jump_to_Color= $request->Link_jump_to_Color;
        $position->Save_ButtoN_height= $request->Save_ButtoN_height;
        $position->Cancel_Button_height= $request->Cancel_Button_height;
        $position->Send_Button_height= $request->Send_Button_height;
        $position->effective_date= $request->effective_date;
        $position->save();
       

    return redirect('Mohan-BA-Admin/generalsetting')->with('success','Success fully add Schedule');
    }
    public function show(Schedule $schedule)
    {
        //
    }
    public function edit($id)
    { 
      $general_setting = general_setting::where('id',$id)->first();
      //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
      return View('Mohan-BA-Admin.generalsetting.edit',compact(['general_setting']));
    }
    public function generalsettingsecound(Request $request, $id)
    {   
       $position = general_setting::find($id);    
        
       
        $position->Number= $request->Number;
        $position->Telephone_no= $request->Telephone_no;
        $position->Date= $request->Date;
        $position->Client_id= $request->Client_id;
        $position->Email= $request->Email;
        $position->Width_Alignment= $request->Width_Alignment;
        $position->Action= $request->Action;
        $position->Number_width= $request->Number_width;
        $position->Number_height= $request->Number_height;
        $position->Number_Alignment= $request->Number_Alignment;
        $position->date_width= $request->date_width;
        $position->date_height= $request->date_height;
        $position->date_Alignment= $request->date_Alignment;
        $position->action_width= $request->action_width;
        $position->action_height= $request->action_height;
        $position->action_Alignment= $request->action_Alignment;
        $position->client_width= $request->client_width;
        $position->client_height= $request->client_height;
        $position->client_Alignment= $request->client_Alignment;
        $position->Telephone_width= $request->Telephone_width;
        $position->Telephone_height= $request->Telephone_height;
        $position->Telephone_Alignment= $request->Telephone_Alignment;
        $position->email_width= $request->email_width;
        $position->email_height= $request->email_height;
        $position->email_Alignment= $request->email_Alignment;
        $position->tablenote= $request->tablenote;     
           
        $position->update();
        return back();
    }
    public function update(Request $request, $id)
    {
        $position = general_setting::find($id);    
        $position->effective_date= $request->effective_date;
        $position->Amount= $request->Amount;
        $position->Amount_ind= $request->Amount_ind;
        $position->Zip_Code_Format = $request->Zip_Code_Format;
        $position->Telephone_Format = $request->Telephone_Format;
        $position->Zip_Code_Format_ind = $request->Zip_Code_Format_ind;
        $position->Telephone_Format_ind = $request->Telephone_Format_ind;
        $position->Work_Status_ColorPlaning = $request->Work_Status_ColorPlaning;
        $position->Work_Status_ColorPlaningsend = $request->Work_Status_ColorPlaningsend;
        $position->Work_Status_ColorPlaningreceived = $request->Work_Status_ColorPlaningreceived;
        $position->Work_Status_ColorPlaningunder_process = $request->Work_Status_ColorPlaningunder_process;
        $position->Work_Status_ColorPlaningwaiting = $request->Work_Status_ColorPlaningwaiting;
        $position->Work_Status_ColorPlaningwaitingdone = $request->Work_Status_ColorPlaningwaitingdone;
        $position->Work_Status_ColorOn_Hold = $request->Work_Status_ColorOn_Hold;
        $position->Work_Status_ColorWork_Alocated = $request->Work_Status_ColorWork_Alocated;
        $position->Work_Status_ColorWork_U_P= $request->Work_Status_ColorWork_U_P;
        $position->Work_Status_ColorWork_Hold= $request->Work_Status_ColorWork_Hold;
        $position->Work_Status_ColorReady_For_Test= $request->Work_Status_ColorReady_For_Test;
        $position->Work_Status_ColorCorrection= $request->Work_Status_ColorCorrection;
        $position->Work_Status_ColorReady_fro_Final_Check= $request->Work_Status_ColorReady_fro_Final_Check;
        $position->Work_Status_ColorLive_Successfully= $request->Work_Status_ColorLive_Successfully;
        $position->Work_Priority_Color_CodeRegular= $request->Work_Priority_Color_CodeRegular;
        $position->Work_Priority_Color_CodeUregent= $request->Work_Priority_Color_CodeUregent;
        $position->Work_Priority_Color_CodeVery_Urgent= $request->Work_Priority_Color_CodeVery_Urgent;
        $position->workexpired= $request->Work_expired_Color_CodeVery_Urgent;
        $position->Save_ButtoN_Size= $request->Save_ButtoN_Size;
        $position->Save_Button_Color= $request->Save_Button_Color;
        $position->Cancel_Button_Size= $request->Cancel_Button_Size;
        $position->	Cancel_Button_Color= $request->	Cancel_Button_Color;
        $position->Send_Button_Size= $request->Send_Button_Size;
        $position->Send_Button_Color= $request->Send_Button_Color;
        $position->Edit_icon_Size= $request->Edit_icon_Size;
        $position->Edit_icon_Color= $request->Edit_icon_Color;
        $position->Delete_Icon_Size= $request->Delete_Icon_Size;
        $position->Delete_Icon_Color= $request->Delete_Icon_Color;
        $position->views_Icon_Color= $request->views_Icon_Color;
        $position->Link_jump_to_Size= $request->Link_jump_to_Size;
        $position->Link_jump_to_Color= $request->Link_jump_to_Color;
           $position->Save_ButtoN_height= $request->Save_ButtoN_height;
        $position->Cancel_Button_height= $request->Cancel_Button_height;
        $position->Send_Button_height= $request->Send_Button_height;
        $position->customsavebutton= $request->customsavebutton;
        $position->customCancelbutton= $request->customCancelbutton;
        $position->Add_client_Color= $request->Add_client_Color;
        $position->Add_client_height= $request->Add_client_height;
        $position->Add_client_Size= $request->Add_client_Size;
        $position->Preview_Size= $request->Preview_Size;
        $position->Next_Size= $request->Next_Size;
        $position->Save_and_Cancel_between_space= $request->Save_and_Cancel_between_space;
        $position->nextbutton_Color= $request->nextbutton_Color;
         $position->previewbutton_Color= $request->previewbutton_Color;
         $position->signplus_to_Size= $request->signplus_to_Size;
         $position->signplus_Color= $request->signplus_Color;
         $position->signminus_to_Size= $request->signminus_to_Size;
         $position->signminus_Color= $request->signminus_Color;
         $position->BITR_color= $request->BITR_color;
         $position->Corp_ren_color= $request->Corp_ren_color;

         $position->activecolorbutton= $request->activecolorbutton;
         $position->activefinalcolor= $request->activefinalcolor;
         $position->inactivecolorbutton= $request->inactivecolorbutton;
         $position->inactivefinalcolor= $request->inactivefinalcolor;

         $position->PPT_color= $request->PPT_color;
         $position->PPTviewsfinal= $request->PPTviewsfinal;
         $position->BITRviewsfinal= $request->BITRviewsfinal;
         $position->CorpRenviewsfinal= $request->CorpRenviewsfinal;
         $position->Reset_Size= $request->Reset_Size;
         $position->resetbutton_Color= $request->resetbutton_Color;
         $position->resetfinal= $request->resetfinal;

         $position->fontsize= $request->fontsize;
        $position->fontsizefinal= $request->fontsizefinal;
        $position->fontfamily= $request->fontfamily;
        $position->fontfamilyfinal= $request->fontfamilyfinal;
        $position->notrfontfamily= $request->notrfontfamily;

         $position->refreshfinal= $request->refreshfinal;
        $position->Refreshbutton_Color= $request->Refreshbutton_Color;


        $position->staticcolor= $request->staticcolor;
        $position->staticfinal= $request->staticfinal;
        $position->nextbuttoncss= $request->nextbuttoncss;
        $position->previousbuttoncss= $request->previousbuttoncss;
        
        /*$position->Number= $request->Number;
        $position->Telephone_no= $request->Telephone_no;
        $position->Date= $request->Date;
        $position->Client_id= $request->Client_id;
        $position->Email= $request->Email;
        $position->Width_Alignment= $request->Width_Alignment;
        $position->Action= $request->Action;
        
       
        $position->Number_width= $request->Number_width;
        $position->Number_height= $request->Number_height;
        $position->Number_Alignment= $request->Number_Alignment;
        $position->date_width= $request->date_width;
        $position->date_height= $request->date_height;
        $position->date_Alignment= $request->date_Alignment;
        $position->action_width= $request->action_width;
        $position->action_height= $request->action_height;
        $position->action_Alignment= $request->action_Alignment;
        $position->client_width= $request->client_width;
        $position->client_height= $request->client_height;
        $position->client_Alignment= $request->client_Alignment;
        $position->Telephone_width= $request->Telephone_width;
        $position->Telephone_height= $request->Telephone_height;
        $position->Telephone_Alignment= $request->Telephone_Alignment;
        $position->email_width= $request->email_width;
        $position->email_height= $request->email_height;
        $position->email_Alignment= $request->email_Alignment;*/


        $position->savebuttonfinal= $request->savebuttonfinal;
        $position->cancelbuttonfinal= $request->cancelbuttonfinal;
        $position->senbuttonfinal= $request->senbuttonfinal;
        $position->iconfinal= $request->iconfinal;
        $position->deletefinal= $request->deletefinal;
        $position->viewsfinal= $request->viewsfinal;
        $position->previewsfinal= $request->previewsfinal;
        $position->nextfinal= $request->nextfinal;
        $position->addclientfinal= $request->addclientfinal;
        $position->veryurgent= $request->veryurgent;
        $position->Urgent= $request->Urgent;
        $position->Regular= $request->Regular;
        $position->Alignment_usa= $request->Alignment_usa;
        $position->Alignment_ind= $request->Alignment_ind;
        $position->update();
        return back()->with('error','Your Record Update Successfully');
//return redirect('fac-Bhavesh-0554/schedulesetup')->with('success','Success fully Update Schedule');
    }
    public function destroy($id)
    {
        general_setting::where('id',$id)->delete();
    return redirect(route('generalsetting.index'))->with('success','Success Fully Delete Record');
    }

    
    public function updatealignment(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'usa_date_Alignment' => 'required|string',
           
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->usa_date_Alignment = $request->input('usa_date_Alignment');
        $generalSettings->usa_date_note = $request->input('usa_date_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
    public function updatealignmentusaamount(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'usa_Amount_Alignment' => 'required|string',
           
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->usa_Amount_Alignment = $request->input('usa_Amount_Alignment');
        $generalSettings->usa_Amount_note = $request->input('usa_Amount_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
    public function updatealignmentusazipcode(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'usa_ZipCode_Alignment' => 'required|string',
            
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->usa_ZipCode_Alignment = $request->input('usa_ZipCode_Alignment');
        $generalSettings->usa_ZipCode_note = $request->input('usa_ZipCode_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
    public function updatealignmentusaTelephone(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'usa_Telephone_Alignment' => 'required|string',
           
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->usa_Telephone_Alignment = $request->input('usa_Telephone_Alignment');
        $generalSettings->usa_Telephone_note = $request->input('usa_Telephone_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
    public function updatealignmentind(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'ind_date_Alignment' => 'required|string',
            
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->ind_date_Alignment = $request->input('ind_date_Alignment');
        $generalSettings->ind_date_note = $request->input('ind_date_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
    public function updatealignmentindamount(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'ind_Amount_Alignment' => 'required|string',
            
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->ind_Amount_Alignment = $request->input('ind_Amount_Alignment');
        $generalSettings->ind_Amount_note = $request->input('ind_Amount_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
    public function updatealignmentindzipcode(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'ind_ZipCode_Alignment' => 'required|string',
            
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->ind_ZipCode_Alignment = $request->input('ind_ZipCode_Alignment');
        $generalSettings->ind_ZipCode_note = $request->input('ind_ZipCode_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
    public function updatealignmentindTelephone(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'ind_Telephone_Alignment' => 'required|string',
            
        ]);

        // Assuming you have a GeneralSetting model to save the settings
        $generalSettings = general_setting::first(); // Assuming you only have one row for general settings
        if (!$generalSettings) {
            $generalSettings = new general_setting();
        }
        $generalSettings->ind_Telephone_Alignment = $request->input('ind_Telephone_Alignment');
        $generalSettings->ind_Telephone_note = $request->input('ind_Telephone_note');
        $generalSettings->save();

        // Return a JSON response
        return response()->json(['success' => 'Settings updated successfully!']);
    }
}