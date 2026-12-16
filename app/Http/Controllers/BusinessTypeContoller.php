<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\BusinessType;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Response;

class BusinessTypeContoller extends Controller
{
    public function addBusinessType(Request $request)
    {
        $businessName = $request->input('business_name');

        $businessType = new BusinessType();
        $businessType->business_name = $businessName;
        $businessType->save();

        return response()->json(['success' => true, 'message' => 'Business type added successfully']);
    }

    public function addBusinessTypeother(Request $request)
    {
        $businessName = $request->input('businesstype');

       $lastInsertedId =  DB::table('other_businesstypes')->insert([
            'businesstype' => $businessName,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return Response::json(['status' => 'success','id'=>$lastInsertedId]);
    }

    public function destroy($id)
{
    DB::table('business_type')->where('id', '=',$id)->delete();
    return redirect()->back()->with('success','Successfully Deleted Business type'); 
}

    public function getBusinessOptions(Request $request)
    {
        $businessName = $request->input('business_name');
        $options = BusinessType::where('business_name', $request->input('businessName'))->get();

        return response()->json(['options' => $options]);
    }
    public function update(Request $request)
    {
        $businessId = $request->input('businessId');
        $newBusinessName = $request->input('newBusinessName');

        $businessType = DB::table('business_type')->where('id',$businessId)->first();

         if ($businessType) {
        // Update the lendertype attribute directly in the query
        DB::table('business_type')
            ->where('id', $businessId)
            ->update(['business_name' => $newBusinessName]);

        // Return the updated business name in the response
        return response()->json(['success' => true, 'updatedBusinessName' => $newBusinessName]);
    } else {
        return response()->json(['success' => false, 'message' => 'Business type not found']);
    }
        
    }   

    public function otherupdate(Request $request)
    {
        $businessId = $request->input('businessId');
        $newBusinessName = $request->input('newBusinessName');

        $businessType = DB::table('other_businesstypes')->where('id',$businessId)->first();

         if ($businessType) {
        // Update the lendertype attribute directly in the query
        DB::table('other_businesstypes')
            ->where('id', $businessId)
            ->update(['businesstype' => $newBusinessName]);

        // Return the updated business name in the response
        return response()->json(['success' => true, 'updatedBusinessName' => $newBusinessName]);
    } else {
        return response()->json(['success' => false, 'message' => 'Business type not found']);
    }
        
    } 
    
    public function deleteBusinessType(Request $request) 
    {
        $BusinessothertypeId = $request->input('id');
    
        if (!$BusinessothertypeId) {
            return response()->json(['status' => 'error', 'message' => 'Invalid ID'], 400);
        }
    
        // Delete the record from the database
        $deleted = DB::table('other_businesstypes')->where('id', $BusinessothertypeId)->delete();
    
        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Record not found'], 404);
        }
    }

    public function otherdelete($id)
    {
        DB::table('other_businesstypes')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Business type'); 
    }

}
