@extends('layouts.app')
@section('content')
<h2>{!! $post->title !!}</h2>
<p>by {!! $post->name !!}</p>
<p>{!! $post->body !!}</p>

<h3>Comments (insecure)</h3>
@foreach($comments as $c)
  <div class="comment">
    <p><strong>{!! $c->name !!}</strong></p>
    <p>{!! $c->body !!}</p> <!-- vulnerable -->
  </div>
@endforeach

<form method="POST" action="/insecure/post/{{ $post->id }}/comment">@csrf
  <textarea name="body"></textarea>
  <button>Add comment (insecure)</button>
</form>
@endsection
