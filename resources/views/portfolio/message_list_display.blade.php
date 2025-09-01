@extends('layout.layout')
@section('title', 'message list')
@section("body")

<body class="d-flex flex-column h-100">
<main class="flex-shrink-0">
        @include("partials.nav")
<div class="container mt-5">
    <h2 class="mb-4">All Messages</h2>

    <table class="table table-bordered table-striped shadow-sm bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Image</th>
                <th>Submitted At</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allMessages as $msg)
                <tr>
                    <td>{{ $msg->id }}</td>
                    <td>{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ $msg->phone }}</td>
                    <td>{{ Str::limit($msg->message, 50) }}</td>
                    <td>
                        <img src="{{ asset($msg->image_path) }}" alt="Image" width="60" class="rounded">
                    </td>
                    <td>{{ $msg->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <a href="{{ route('messages.show', $msg->id) }}" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-danger">No messages found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</main>
@include("partials.footer")
@include("partials.js")
</body>
@endsection
