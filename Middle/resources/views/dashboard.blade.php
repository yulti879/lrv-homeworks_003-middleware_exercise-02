@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Профиль пользователя</h1>
    <ul>
        <li><strong>ID:</strong> {{ $id }}</li>
        <li><strong>Имя:</strong> {{ $name }}</li>
        <li><strong>Email:</strong> {{ $email }}</li>
    </ul>
</div>
@endsection