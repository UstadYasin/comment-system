@extends('layouts.app')
@section('content')
<h2>{{ $post->title }}</h2>
<p>by {{ $post->user->name }}</p>
<p>{{ $post->body }}</p>

<h3>Comments</h3>
@foreach($post->comments as $c)
  <div class="comment">
    <p><strong>{{ $c->user->name }}</strong></p>
    <p>{{ $c->body }}</p> <!-- escaped -->
  </div>
@endforeach

<form method="POST" action="/secure/post/{{ $post->id }}/comment">@csrf
  <textarea name="body"></textarea>
  <button>Add comment</button>
</form>
@endsection
