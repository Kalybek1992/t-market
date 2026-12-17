<?php

namespace App\Http\Controllers;


use App\Project\LogicManagerTg\SupportMassageLM;
use App\Project\Models\BuyerUsers;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function support(Request $request)
    {
        $user = BuyerUsers::$user;
        $userPhone = null;

        if ($user) {
            $phone = $user->phone;
            if (is_string($phone) && trim($phone) !== '') {
                $userPhone = trim($phone);
            }
        }

        return view('Support.support', [
            'user_phone' => $userPhone,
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
