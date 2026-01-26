<?php

namespace App\Http\Controllers;


use App\Project\LogicManagerTg\SupportMassageLM;
use App\Project\Models\BuyerUsers;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function support(Request $request)
    {
        return view('Support.support', [
            'user_phone' => BuyerUsers::$user->phone ?? null,
        ]);
    }

    public function supportMessage(Request $request)
    {
        $phone = $request->input('phone');
        $message = $request->input('message');


        SupportMassageLM::supportMassage($phone, $message);


        return response()->json(['success' => 'ок']);
    }


}
