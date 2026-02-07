@extends('layouts.market')
@section('title', 'Профиль пользователя')
@section('content')
<a href="{{ route('users.index') }}" style='text-decoration:none;width: fit-content;'>
    <h1 class="more" style="margin-left:60px;">Вернуться назад</h1>
</a>
<h1 class="more center">Профиль пользователя: {{ $user->name }}</h1>
<h1 class="more center">Информация о пользователе: {{ $user->email }}</h1>
@if (empty($posts))
<h1 style="margin: 15px auto;">Нет постов</h1>
@else
@foreach($posts as $post)
<div class="block">
    <div class="card q">
        <div class="img">
            <img src="{{ asset('/storage/' . $post->image) }}" alt="" width="300px" height="300px">
        </div>
        <h1 style="margin: 15px auto;">{{$post->user->name}}</h1>
        <h1 style="margin: 15px auto;">{{$post->text}}</h1>
        @auth
        <div class="likes">
            <span>{{ $post->likes()->count() }}</span>
            <form action="{{ route('post.like', $post->id) }}" method="post" class="like">
                @csrf
                <button type="submit" style="border:0; background:none; cursor: pointer;">
                    @if ($post->likedByUser(Auth::user()))
                    <i class="fa-solid fa-heart fa-2xl" style="color: #6370f4;"></i>
                    @else
                    <i class="fa-regular fa-heart fa-2xl" style="color: #6370f4;"></i>
                    @endif
                </button>
            </form>
        </div>
        <form action="{{ route('posts.destroy', $post->id) }}" method="post">
            @csrf
            @method('DELETE')
            <button type="submit" class="butt" style="margin-top: 20px;">Удалить</button>
        </form>
        <div class="comm">
            <form action="{{ route('comment.store') }}" method='post'>
                @csrf
                <input hidden type="text" name="post_id" value="{{ $post->id }}">
                <input hidden type="text" name="user_id" value="{{ isset(auth()->user()->id) ? auth()->user()->id : 'none' }}">
                <input type="text" name="comment" placeholder="Напишите комментарий" class="inp">
                <button type="submit" class="butt">Отправить</button>
            </form>
            @if($post->comments->isEmpty())
            <p class="more">У этого поста пока нет комментария</p>
            @else
            @foreach ($post->comments as $comment)
            <h1 class="more" style="margin: 15px auto 0;">{{$comment->user->name}}</h1>
            <p class="more">{{$comment->comment}}</p>
            <p class="more">{{$comment->created_at->format("d.m.Y H::i")}}</p>
            @if(auth()->user())
            @if(auth()->user()->id == $comment->user_id)
            <form action="{{ route('comment.destroy', ['comment'=>$comment->id]) }}" method='post'>
                @csrf
                @method('DELETE')
                <button type="submit" class="butt">Удалить</button>
            </form>
            @endif
            @endif
            @endforeach
            @endif
        </div>
        @else
        <p>Авторизуйтесь, чтобы поставить лайк.</p> <!-- Сообщение для неавторизованных пользователей -->
        @endauth
    </div>
</div>
@endforeach
@endif
@endsection