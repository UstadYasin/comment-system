<?php
namespace App\Http\Controllers\Insecure;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Models\Like;

class PostController extends Controller {
    public function index(){
        // vulnerable raw query (SQL injection possible if query param used)
        $posts = DB::select("SELECT p.*, u.name FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
        return view('insecure.posts.index', compact('posts'));
    }

    public function show($id){
        // IDOR: no authorization check
        $post = DB::select("SELECT p.*, u.name FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = {$id}")[0] ?? null;
        $comments = DB::select("SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = {$id} ORDER BY c.created_at");
        return view('insecure.posts.show', compact('post','comments'));
    }

    public function create(Request $r){
        // mass assignment & no validation/sanitization
        DB::insert("INSERT INTO posts (user_id,title,body,created_at,updated_at) VALUES ({$r->user()->id}, '{$r->title}', '{$r->body}', datetime('now'), datetime('now'))");
        return redirect('/insecure');
    }

    public function like($id, Request $r){
        // naive toggle, no checks
        $exists = DB::select("SELECT * FROM likes WHERE post_id = {$id} AND user_id = {$r->user()->id}");
        if($exists){
            DB::delete("DELETE FROM likes WHERE post_id = {$id} AND user_id = {$r->user()->id}");
        } else {
            DB::insert("INSERT INTO likes (post_id,user_id,is_like,created_at,updated_at) VALUES ({$id}, {$r->user()->id}, 1, datetime('now'), datetime('now'))");
        }
        return back();
    }

    public function delete($id, Request $r){
        // no authorization check -> anyone can delete any post
        DB::delete("DELETE FROM posts WHERE id = {$id}");
        return redirect('/insecure');
    }
}
