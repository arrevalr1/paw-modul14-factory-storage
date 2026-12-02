@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>
        <div class="p-4 bg-light rounded-3 border">
            <div class="d-flex align-items-center mb-3">
                <div class="bi-person-circle me-3 fs-1"></div>
                <div>
                    <h4 class="mb-0">{{ $user->name }}</h4>
                    <span class="text-muted">{{ $user->email }}</span>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-3 fw-bold">Nama</div>
                <div class="col-md-9">: {{ $user->name }}</div>
            </div>
            <div class="row mt-2">
                <div class="col-md-3 fw-bold">Email</div>
                <div class="col-md-9">: {{ $user->email }}</div>
            </div>
        </div>
    </div>
@endsection
