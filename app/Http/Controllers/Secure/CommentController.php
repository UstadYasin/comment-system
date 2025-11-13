<?php
namespace App\Http\Controllers\Secure;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller {
    public function create($postId, Request $r){
        $r->validate(['body'=>'required|max:1000']);
        $post = Post::findOrFail($postId);
        Comment::create([
            'post_id'=>$post->id,
            'user_id'=>$r->user()->id,
            'body'=>$r->body,
        ]);
        return back();
    }
}
