<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Manajemen Book</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
<div class="container">
    <h1>MANAJEMEN DATA BUKU </h1>
    @if (Auth::check())
    <div style="text-align: center;margin-buttom:10px;">
       <h4> <p style="margin-buttom: 10px;">login sebagai: <strong>{{ Auth::user()->email }}</strong></p></h4>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit" class="tombol">Logout</button>
        </form>
    </div>
    @endif
    <div class="nav">
        <ul>
            <li><a href="/kategori">KATEGORI</a></li>
            <li><a href="/penerbit">PENERBIT</a></li>
            <li><a href="/buku">BUKU</a></li>
        </ul>
    </div>