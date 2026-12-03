<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function commentstore(Request $request){
        $request->validate([
            'comment'=>['required'],
            'post_id'=>['required']
        ]);

        $id=DB::table('comments')->insertGetId($request->all());

        return response()->json([
            'message'=>'Comment created'
        ]);
    }
}
