<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use App\Models\Comment;
use App\Models\Post;

class PostController extends Controller
{
    public function store(Request $request)
    {
        //Validation:
        $validated = $request->validateWithBag('post', [
            'title' => ['required', 'max:255'],
            'content' => ['nullable'],
            'image' => [
                'required',
                File::image()
                    ->min(4)
            ],
        ]);

        $path = $request->file('image')->store('posts', 'public');

        //Insert using ORM
        $path = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $path,
        ]);
        //Insert using query builder
        // DB::table('posts')->insert([
        //     'title' => $request->title,
        //     'content' => $request->content,
        //     'image' => $path,
        // ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created',
        ], 200);
    }

    //GET METHOD:
    public function index()
    {
        //Join using query builder
        // $posts = DB::table('posts')
        //     ->join('comments', 'posts.id', '=', 'comments.post_id')
        //     ->select('posts.*', 'comments.comment')
        //     ->get();

        // Get using ORM
        $posts = Post::with('comments')->get();
        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    // //UPDATE using query builder:
    // public function update(Request $request, $id)
    // {
    //     $post = DB::table('posts')->where('id', $id)->get(); // We need to get one record base on the id that we want to update
    //     if ($post) {
    //         DB::table('posts')->where('id', $id)->update($request->all()); //Updated
    //         // save the data that we already update to variable to display in response
    //         $post = DB::table('posts')->where('id', $id)->get();
    //         return response()->json([
    //             'success' => true,
    //             'data' => $post
    //         ]);
    //     } else {
    //         return response()->json([
    //             'message' => 'Posts not found'
    //         ], 404);
    //     }
    // }

    //Update using ORM:
    public function update(Request $request, $id)
    {
        $post = Post::find($id); // Find the record base on the ID that we want to updated

        if ($post) {
            $post->update($request->all()); // Updated

            return response()->json([
                'success' => true,
                'data' => $post
            ]);
        } else {
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }
    }

    //DELETE: 
    public function destroy($id)
    {
        DB::table('posts')->delete($id);
        return response()->json([
            'message' => 'Data Deleted'
        ]);
    }
}
