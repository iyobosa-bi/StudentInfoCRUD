@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6 offset-3">

                <h1 class="text-white">Student Details</h1>
                <div class="card bg-dark text-white mt-4">
                    <div class="card-body border border-success rounded">
                        <h5 class="card-title"><strong>Name:</strong>{{ $student->name }}</h5>
                        <p class="card-text"><strong>Email:</strong>{{ $student->email }}</p>
                        <p class="card-text"><strong>Phone:</strong>{{ $student->phone }}</p>
                        <a href="{{ route('student.show')}}" class="btn btn-secondary">Back</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
