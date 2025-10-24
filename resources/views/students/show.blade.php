@extends('layouts.app')

@section('title', $student->name)

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-6">
        <div>
            <a href="{{ route('students.index') }}" class="btn btn-light btn-sm d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-arrow-left"></i>
                Back to Students
            </a>
            <h1 class="h3 fw-semibold text-dark mb-2">{{ $student->name }}</h1>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-primary bg-opacity-10 text-primary border-0">
                    {{ $student->class }}
                </span>
                <span class="text-muted">ID: {{ $student->id }}</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <!-- Profile Section -->
                    <div class="text-center mb-5">
                        @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}"
                             alt="{{ $student->name }}"
                             class="rounded-circle object-fit-cover mb-3"
                             width="120" height="120">
                        @else
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person text-muted" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                    </div>

                    <!-- Information Grid -->
                    <div class="row g-4">
                        <!-- Contact Info -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded">
                                <h6 class="fw-semibold text-dark mb-3">Contact Information</h6>
                                <div class="space-y-2">
                                    @if($student->email)
                                    <div class="d-flex align-items-center gap-2 text-muted">
                                        <i class="bi bi-envelope"></i>
                                        <span>{{ $student->email }}</span>
                                    </div>
                                    @endif

                                    @if($student->phone)
                                    <div class="d-flex align-items-center gap-2 text-muted">
                                        <i class="bi bi-telephone"></i>
                                        <span>{{ $student->phone }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Class Info -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded">
                                <h6 class="fw-semibold text-dark mb-3">Academic Information</h6>
                                <div class="space-y-2">
                                    <div class="d-flex align-items-center gap-2 text-muted">
                                        <i class="bi bi-book"></i>
                                        <span>{{ $student->class }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 text-muted">
                                        <i class="bi bi-calendar"></i>
                                        <span>Joined {{ $student->created_at->format('M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="col-12">
                            <div class="p-3 border rounded">
                                <h6 class="fw-semibold text-dark mb-3">Address</h6>
                                <p class="text-muted mb-0">{{ $student->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-semibold text-dark mb-3">Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('students.edit', $student->id) }}"
                           class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-pencil"></i>
                            Edit Profile
                        </a>
                        @if($student->email)
                        <a href="mailto:{{ $student->email }}"
                           class="btn btn-outline-dark d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-envelope"></i>
                            Send Email
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-semibold text-dark mb-3">System Information</h6>
                    <div class="space-y-3">
                        <div>
                            <small class="text-muted">Created</small>
                            <p class="mb-0 fw-medium">{{ $student->created_at->format('M j, Y') }}</p>
                        </div>
                        <div>
                            <small class="text-muted">Last Updated</small>
                            <p class="mb-0 fw-medium">{{ $student->updated_at->format('M j, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Button -->
            <div class="mt-4">
                <form action="{{ route('students.destroy', $student->id) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete {{ $student->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-trash"></i>
                        Delete Student
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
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
.border {
    border-color: #f0f0f0 !important;
}
.space-y-2 > * + * {
    margin-top: 0.5rem;
}
.space-y-3 > * + * {
    margin-top: 0.75rem;
}
</style>
@endsection
