@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-6">
        <div>
            <h1 class="h3 fw-semibold text-dark mb-1">Students</h1>
            <p class="text-muted">Manage your student database</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            Add Student
        </a>
    </div>

    <!-- Stats & Search Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <form action="{{ route('students.index') }}" method="GET" class="mb-0">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="Search students by name, class, or email..."
                                   value="{{ request('search') }}"
                                   style="border-color: #e0e0e0;">
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="text-muted">
                        <span class="fw-semibold">{{ $students->total() }}</span> students
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($students->count() > 0)
        <!-- Students Grid -->
        <div class="row g-4">
            @foreach($students as $student)
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card border-0 shadow-sm h-100 hover-shadow">
                    <div class="card-body p-4">
                        <!-- Student Header -->
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <!-- Profile Image - 1:1 Ratio -->
                            <div class="flex-shrink-0">
                                @if($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}"
                                     alt="{{ $student->name }}"
                                     class="rounded-circle object-fit-cover"
                                     width="64" height="64">
                                @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 64px; height: 64px;">
                                    <i class="bi bi-person text-muted" style="font-size: 1.5rem;"></i>
                                </div>
                                @endif
                            </div>

                            <!-- Student Info -->
                            <div class="flex-grow-1">
                                <h5 class="fw-semibold text-dark mb-1">{{ $student->name }}</h5>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-book me-1"></i>{{ $student->class }}
                                    </span>
                                </div>
                                <div class="text-muted small">
                                    @if($student->email)
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <i class="bi bi-envelope"></i>
                                        <span>{{ $student->email }}</span>
                                    </div>
                                    @endif
                                    @if($student->phone)
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-telephone"></i>
                                        <span>{{ $student->phone }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        @if($student->address)
                        <div class="mb-4">
                            <p class="text-muted small mb-1">
                                <i class="bi bi-geo-alt me-1"></i>Address
                            </p>
                            <p class="text-dark small mb-0" style="line-height: 1.4;">
                                {{ Str::limit($student->address, 80) }}
                            </p>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <a href="{{ route('students.show', $student->id) }}"
                               class="btn btn-outline-dark btn-sm d-flex align-items-center gap-1 flex-grow-1 justify-content-center">
                                <i class="bi bi-eye"></i>
                                View
                            </a>
                            <a href="{{ route('students.edit', $student->id) }}"
                               class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 flex-grow-1 justify-content-center">
                                <i class="bi bi-pencil"></i>
                                Edit
                            </a>
                            <form action="{{ route('students.destroy', $student->id) }}"
                                  method="POST"
                                  class="flex-grow-1"
                                  onsubmit="return confirm('Are you sure you want to delete {{ $student->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center gap-1 justify-content-center">
                                    <i class="bi bi-trash"></i>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($students->hasPages())
        <div class="d-flex justify-content-center mt-6">
            <nav aria-label="Student pagination">
                <ul class="pagination">
                    {{-- Previous Page Link --}}
                    @if($students->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link border-0">Previous</span>
                    </li>
                    @else
                    <li class="page-item">
                        <a class="page-link border-0 text-dark" href="{{ $students->previousPageUrl() }}" rel="prev">Previous</a>
                    </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $students->currentPage() ? 'active' : '' }}">
                        <a class="page-link border-0 {{ $page == $students->currentPage() ? 'bg-primary text-white' : 'text-dark' }}"
                           href="{{ $url }}">{{ $page }}</a>
                    </li>
                    @endforeach

                    {{-- Next Page Link --}}
                    @if($students->hasMorePages())
                    <li class="page-item">
                        <a class="page-link border-0 text-dark" href="{{ $students->nextPageUrl() }}" rel="next">Next</a>
                    </li>
                    @else
                    <li class="page-item disabled">
                        <span class="page-link border-0">Next</span>
                    </li>
                    @endif
                </ul>
            </nav>
        </div>
        @endif

    @else
        <!-- Empty State -->
        <div class="text-center py-8">
            <div class="mb-4">
                <i class="bi bi-people display-1 text-muted opacity-50"></i>
            </div>
            <h3 class="h5 text-dark mb-2">No students found</h3>
            <p class="text-muted mb-4">Get started by adding your first student to the database.</p>
            <a href="{{ route('students.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                Add First Student
            </a>
        </div>
    @endif
</div>

<style>
.hover-shadow {
    transition: all 0.2s ease-in-out;
    border: 1px solid #f0f0f0;
}
.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
}
.object-fit-cover {
    object-fit: cover;
}
.card {
    border-radius: 8px;
}
.btn {
    border-radius: 6px;
    font-weight: 500;
}
.input-group-text {
    border-radius: 6px 0 0 6px;
}
.form-control {
    border-radius: 0 6px 6px 0;
}
.badge {
    border-radius: 4px;
    font-weight: 500;
}
.page-link {
    border-radius: 6px;
    margin: 0 2px;
}
.page-item.active .page-link {
    border-radius: 6px;
}
</style>
@endsection
