
@extends('layouts.app')

@section('content')
 <div class="container-fluid">
        <div class="form-container">
            <p class="text-left text-white fs-3">Edit Student</p>
            
         {{-- Success Message --}}
        @session('success')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ $value }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endsession

        {{-- Error Message --}}
        @session('error')
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ $value }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endsession

        <a href="{{ route('student.show') }}" class="btn btn-outline-warning mb-4">Back</a>

            <form action="{{ route('student.updateDetails',$student->id) }}" method="POST">
                @csrf
                @method("PUT")
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter your full name" value="{{ old('name',$student->name) }}" >
                    @error('name')
                       <p class="invalid-feedback">{{$message}}</p>
                     @enderror
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Enter your phone number" value="{{ old('phone',$student->phone) }}">
                    @error('phone')
                       <p class="invalid-feedback">{{$message}}</p>
                     @enderror
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter your email" value="{{ old('email',$student->email) }}">

                    @error('email')
                       <p class="invalid-feedback">{{$message}}</p>
                     @enderror
                </div>
                <button type="submit" class="btn btn-outline-primary col-4">Update</button>
            </form>
        </div>
    </div>
    
@endsection

