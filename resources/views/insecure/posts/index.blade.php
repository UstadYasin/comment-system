@extends('layouts.app')
@section('title','Insecure - Posts')
@section('content')
<h2>Insecure App — Posts (vulnerable)</h2>
<div class="form-group floating-label">
<form method="POST" action="/insecure/post/create" >
  @csrf
  <input name="title" placeholder="title">
  <textarea name="body" placeholder="body (text only)"></textarea>
  <button class="btn">Create (insecure)</button>
</form>
</div>

@foreach($posts as $p)
  <article class="post">
    <h3>{!! $p->title !!}</h3> <!-- vulnerable: unescaped -->
    <p>by {!! $p->name !!}</p>
    <p>{!! $p->body !!}</p> <!-- stored XSS vulnerable -->
    <a href="/insecure/post/{{ $p->id }}">View</a>
    <form method="POST" action="/insecure/post/{{ $p->id }}/delete">@csrf <button>Delete (no auth)</button></form>
  </article>
@endforeach
@endsection
