@extends('layouts.admin')
@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])
@section('content')

<div class="row justify-content-center">
    <p>{{$viewData['content']}}</p>
</div>

@endsection

