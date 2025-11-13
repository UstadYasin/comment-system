<?php
namespace App\Http\Controllers\Secure;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;
use Illuminate\Support\Facades\DB;

class PostController extends Controller {
    public function index(){
        // Eloquent with relations — parameterized and safe
        $posts = Post::with('user')->orderByDesc('created_at')->get();
        return view('secure.posts.index', compact('posts'));
    }

    public function show($id){
        // findOrFail and authorization when necessary
        $post = Post::with('user','comments.user')->findOrFail($id);
        return view('secure.posts.show', compact('post'));
    }

    public function create(Request $r){
        $r->validate(['title'=>'required|max:255','body'=>'required']);
        $post = Post::create([
            'user_id' => $r->user()->id,
            'title' => $r->title,
            'body' => $r->body,
        ]);
        return redirect('/secure');
    }

    public function like($id, Request $r){
        $post = Post::findOrFail($id);
        $like = Like::firstOrNew(['post_id'=>$post->id,'user_id'=>$r->user()->id]);
        if($like->exists) { $like->delete(); }
        else { $like->is_like = true; $like->save(); }
        return back();
    }

    public function delete($id, Request $r){
        $post = Post::findOrFail($id);
        // Authorization: only owner or admin can delete
        if($r->user()->id !== $post->user_id && !$r->user()->is_admin) {
            abort(403,'Forbidden');
        }
        $post->delete();
        return redirect('/secure');
    }
}
