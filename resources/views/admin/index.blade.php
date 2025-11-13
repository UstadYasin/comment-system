@extends('layouts.app')
@section('title','Admin')
@section('content')
<h2>Users (Admin view)</h2>
<table class="table">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Admin</th></tr></thead>
  <tbody>
    @foreach($users as $u)
      <tr><td>{{ $u->id }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->is_admin ? 'Yes' : 'No' }}</td></tr>
    @endforeach
  </tbody>
</table>
@endsection
