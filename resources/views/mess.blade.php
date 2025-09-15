@extends('layouts.app')

@section('title')
    Все сообщение
@endsection

@section('content')
    <h1>Все сообщение</h1>

    @foreach($data as $el)
        <div class="alert alert-info">
            <h3>{{$el->name}}</h3>
            <h3>{{$el->email}}</h3>
            <p>{{$el->subject}}</p>
            <p>{{$el->created_at}}</p>
            <a href="{{route('one.message', $el->id)}}"><button class="btn btn-warning">Детальнее</button></a>
        </div>
    @endforeach

@endsection