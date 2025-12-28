@extends('layouts.app')

@section('content')
    <div class="container p-3">

        <p class="text-white fs-3">Student Table</p>
        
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

        <a href="{{ route('student.create') }}" class="btn btn-outline-secondary mb-3">
            <i class="fa fa-plus" aria-hidden="true"></i> Add New Student
        </a>

        {{-- Show student count --}}
        <div>
            <span class="badge rounded-pill bg-info fs-6 mb-3">{{ count($students) }}</span>
        </div>

        <table class="table table-responsive table-dark table-bordered table-hover table-striped-columns">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>
                            <a href="{{ route('student.viewDetails', $item->id) }}" class="btn btn-sm btn-warning">View</a>
                            <a href="{{ route('student.editDetails', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            
                            <button type="button" class="btn btn-sm btn-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal{{ $item->id }}">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="alert alert-secondary">No Record Found</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $students->links() }}

    </div>

    @foreach ($students as $item)
        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true" data-bs-theme="dark">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-light">
                    <!-- Modal Header -->
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">
                            <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                            Confirm Delete
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="modal-body">
                        <p class="mb-3">Are you sure you want to delete this student?</p>
                        <div class="alert alert-warning bg-dark border-warning text-light" role="alert">
                            <strong>{{ $item->name }}</strong><br>
                            <small class="text-muted">{{ $item->email }}</small>
                        </div>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            This action cannot be undone
                        </p>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>
                            Cancel
                        </button>
                        
                        <form action="{{ route('student.delete', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                Delete Student
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection

@section('scripts')
    <script>
        // Your custom JavaScript here
    </script>
@endsection