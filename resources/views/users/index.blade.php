@extends('layouts.market')
@section('title', 'Список пользователей')
@section('content')
<div class="ind">
    <h1 class="more center">Список пользователей</h1>
    <a href="/" style='text-decoration:none;width: fit-content;'>
        <h1 class="more">Вернуться назад</h1>
    </a>
    @foreach ($users as $user)
    <a href="{{ route('users.show', $user->id) }}" style="width: fit-content;margin: auto;" class="more center">{{ $user->name }}</a>
    @endforeach
</div>
<div class="container_slider_css">
    <img class="photo_slider_css" src="{{ asset('css/img/2036756.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/90f9d9104dca751a0917ca8f4140a926.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/b8b28275f55084a7fbadf27a87305f86_cp.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/matterhorn-mountain-zermatt-switzerland-thumb.jpg') }}" alt="">
</div>
@endsection