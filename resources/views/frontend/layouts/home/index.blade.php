@extends('frontend.app')

@section('title', 'Davidmoorlooks')

@section('content')
    <img src="{{ asset('images/MockUP.jpg') }}" alt="Mockup" class="responsive-img">

    <div class="buttons">
        <a href="{{ route('loginPage') }}" class="btn btn-login">Login</a>
        <a href="{{ route('registerPage') }}" class="btn btn-register">Register</a>
    </div>
@endsection
