@extends('layouts.layout')

@section('title', 'Contact-Confirmation')

@section('content')
    <!-- Page content-->
    <section class="py-5">
        <div class="container px-5">
            <h1>Thank You!</h1>
            <p><strong>Name:</strong> {{ $formData['name'] }}</p>
            <p><strong>Email:</strong> {{ $formData['email'] }}</p>
            <p><strong>Message:</strong> {{ $formData['message'] }}</p>

            @if(isset($formData['file_path']))
                <p><strong>File Uploaded:</strong> {{ $formData['file_path'] }}</p>
            @endif

            @if(Cookie::get('file_uploaded'))
                <div class="alert alert-primary" role="alert">
                    <h6>You uploaded a file during submission. click to</h6>
                    @if(isset($formData['file_path']))
                        <a href="{{ asset('storage/' . $formData['file_path']) }}" target="_blank">download or view</a>
                        <p>the file, if you like</p>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection