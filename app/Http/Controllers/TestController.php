<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function __invoke(Request $request)
    {
        $samples = Sample::all();

        // If request is API / JSON
      //
            // return response()->json([
            //     'status' => true,
            //     'count'  => $samples->count(),
            //     'data'   => $samples,
            // ], 200);
        //}

        // Otherwise web request
        dd($samples);
        // echo "------------------------------------------------------------------------------------------------";
        // echo "<pre>";
        // echo  $samples;
        // echo "------------------------------------------------------------------------------------------------";
        // print_r(json_encode($samples));
       return view('demo.test', compact('samples'));
    }
}
