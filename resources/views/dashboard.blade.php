@extends('layouts.app')

@section('title', $user->isAdmin() ? 'Dashboard Admin - SIPINJAM' : 'Dashboard Peminjam - SIPINJAM')

@section('content')
    @if ($user->isAdmin())
        @include('dashboard._admin')
    @else
        @include('dashboard._borrower')
    @endif
@endsection
