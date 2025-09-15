@extends('layouts.app')

@section('title')
    {{$data->sublect}}
@endsection

@section('content')
    <h1>$data->subject</h1>
        <div class="alert alert-info">
            <h3>$data->name</h3>
            <h3>$data->email</h3>
            <p>$data->created_at</p>
            <a href="{{route('contact.update',$data->id)}}"><button class="btn btn-primary">Редактировать</button></a>
            <a href="{{route('delete',$data->id)}}"><button class="btn btn-danger">Удалить</button></a>
        </div>

@endsection