<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserPostController extends Controller
{
    public function create(){
        return view('user.post');
    }

    public function store(Request $request){

        $request->validate([
            'post_title' => 'required',
            'image' => 'required'
        ]);
        try{
            return DB::transaction(function() use($request){
                $userId = Auth::user()->id;

                $imageName = null;
                
                if($request->hasFile('image')){
                    $image = $request->image;

                    $imageName = time().'_'.$image->getClientOriginalName();

                    $image->move(public_path('post/images'),$imageName);
                }

                Post::create([
                    'user_id' => $userId,
                    'post_title' => $request->post_title,
                    'description' => $request->description,
                    'image' => $imageName,
                ]);

                return redirect()->route('dashboard.index')->with('success','Post created successfully');
            });
        }catch(\Exception $e){
            \Log::error("error",["message"=> $e->getMessage()]);
            return redirect()->back()->with('error','something went wrong');
        }
    }

    public function edit($id){
        $post = Post::where('id',$id)->first();
        return view('user.postEdit',compact('post'));
    }

    public function update(Request $request,$id){
        try{
            return DB::transaction(function() use($request,$id){

                $post = Post::findOrFail($id);

                $userId = Auth::user()->id;
                
                $imageName = $post->image; // keep old image by default

                if($request->hasFile('image')){
                    $image = $request->image;

                    $imageName = time().'_'.$image->getClientOriginalName();

                    $image->move(public_path('post/images'),$imageName);
                }

                $post->update([
                    'user_id' => $userId,
                    'post_title' => $request->post_title,
                    'description' => $request->description,
                    'image' => $imageName,
                ]);

                return redirect()->route('dashboard.index')->with('success','Post updated successfully');
            });
        }catch(\Exception $e){
            \Log::error("error",["message"=> $e->getMessage()]);
            return redirect()->back()->with('error','something went wrong');
        }
    }

    public function destroy($id){
        $post = Post::where('id',$id)->first();

        $post->delete();

        return redirect()->back()->with('success','Post Deleted successfully');
    }
}
