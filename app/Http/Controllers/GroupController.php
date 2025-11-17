<?php

namespace App\Http\Controllers;

use App\Models\Groups;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function groupCreate(Request $request)
    {
        dd($request);
        try {
            $data = $request->validate([
                'name' => 'required'
            ]);

            $response = Groups::create($data);

            return response()->json($response, 200);
        } catch (\Exception $exception){
            return response()->json($exception->getMessage(), 400);
        }

    }
}
