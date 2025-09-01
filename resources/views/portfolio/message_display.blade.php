@extends('layout.layout')
@section('title', 'submitted message')
@section("body")
<body class="d-flex flex-column h-100">
<main class="flex-shrink-0">
        @include("partials.nav")
<div class="container mt-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">{{ session('success') }}</div>
    @endif
    
    <h2 class="mb-4">Submitted Message</h2>

    <div class="card p-4 shadow rounded">
        <p><strong>Name:</strong> {{ $savedMessage->name }}</p>
        <p><strong>Email:</strong> {{ $savedMessage->email }}</p>
        <p><strong>Phone:</strong> {{ $savedMessage->phone }}</p>
        <p><strong>Message:</strong> {{ $savedMessage->message }}</p>
        <p><strong>Photo of the message sender:</strong></p>
        <img src="{{ asset($savedMessage->image_path) }}" alt="Uploaded Image" width="100" class="rounded>
    </div>
</div>
</main>
@include("partials.footer")
@include("partials.js")
</body>
@endsection
