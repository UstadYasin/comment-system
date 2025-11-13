@extends('layouts.app')
@section('title','Secure - Posts')
@section('content')
<h2>Secure App — Posts (fixed)</h2>
<form method="POST" action="/secure/post/create">@csrf
  <input name="title" value="{{ old('title') }}" placeholder="title">
  <textarea name="body" placeholder="body"></textarea>
  <button class="btn">Create (secure)</button>
</form>

@foreach($posts as $p)
  <article class="post">
    <h3>{{ $p->title }}</h3> <!-- escaped -->
    <p>by {{ $p->user->name }}</p>
    <p>{{ $p->body }}</p> <!-- escaped to prevent stored XSS -->
    <a href="/secure/post/{{ $p->id }}">View</a>
    @auth
      @if(auth()->user()->id === $p->user_id || auth()->user()->is_admin)
        <form method="POST" action="/secure/post/{{ $p->id }}/delete">@csrf <button>Delete</button></form>
      @endif
    @endauth
  </article>
@endforeach
@endsection
