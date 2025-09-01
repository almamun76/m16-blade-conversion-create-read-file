@extends('layout.layout')
@section('title', 'user input')
@section("body")

<body class="d-flex flex-column">
    <main class="flex-shrink-0">
        @include("partials.nav")
        <!-- Page content-->
        <section class="py-1">
            <div class="container px-5">
                <!-- Contact form-->
                <div class="bg-light rounded-4 py-1 px-4 px-md-5">
                    <div class="text-center mb-1">
                        <p class="lead fw-normal text-primary mb-0">Task-3: Form Submission + Response</p>
                        <p class="lead fw-normal text-primary mb-0">Task-4: Cookie + File Upload</p>
                    </div>
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-8 col-xl-6">
                            
                            @if(session('success'))
                                <div class="alert alert-success  alert-dismissible" role="alert">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow rounded">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                    @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                    @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" required>
                                    @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Message</label>
                                    <textarea name="message" class="form-control" rows="4" required></textarea>
                                    @error('message') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Upload Image</label>
                                    <input type="file" name="image" class="form-control" required>
                                    @error('image') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @include("partials.footer")
    @include("partials.js")
</body>
@endsection