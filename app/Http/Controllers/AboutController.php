<?php

namespace App\Http\Controllers;



use App\Project\LogicPdoModel\ProductCategoriesLM;
use App\Project\LogicPdoModel\ProductsLM;
use Illuminate\Http\Request;

class AboutController extends Controller
{

    public function about(Request $request)
    {
        Log:
        info('Webhook:', [$request]);


        return view('About.about');
    }


    public function webhook(Request $request)
    {
        Log:
        info('Webhook:', [$request]);


        return view('About.about');
    }


}
