<?php
namespace App\Http\Controllers\Insecure;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller {
    public function create($postId, Request $r){
        // stored XSS: body inserted verbatim
        DB::insert("INSERT INTO comments (post_id,user_id,body,created_at,updated_at) VALUES ({$postId}, {$r->user()->id}, '{$r->body}', datetime('now'), datetime('now'))");
        return back();
    }
}
