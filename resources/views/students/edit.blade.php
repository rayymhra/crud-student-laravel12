@extends('layouts.app')

@section('title', 'Edit ' . $student->name)

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-6">
        <div>
            <a href="{{ route('students.index') }}" class="btn btn-light btn-sm d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-arrow-left"></i>
                Back to Students
            </a>
            <h1 class="h3 fw-semibold text-dark mb-2">Edit Student</h1>
            <p class="text-muted">Update {{ $student->name }}'s information</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Current Photo -->
                        @if($student->photo)
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/' . $student->photo) }}"
                                 alt="{{ $student->name }}"
                                 class="rounded-circle object-fit-cover mb-3"
                                 width="100" height="100">
                            <div class="form-check d-inline-flex align-items-center gap-2">
                                <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo">
                                <label class="form-check-label text-muted small" for="remove_photo">
                                    Remove current photo
                                </label>
                            </div>
                        </div>
                        @endif

                        <!-- Basic Information -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium">Full Name *</label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $student->name) }}"
                                       placeholder="Enter full name"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="class" class="form-label fw-medium">Class *</label>
                                <input type="text"
                                       class="form-control @error('class') is-invalid @enderror"
                                       id="class"
                                       name="class"
                                       value="{{ old('class', $student->class) }}"
                                       placeholder="Enter class"
                                       required>
                                @error('class')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $student->email) }}"
                                       placeholder="student@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium">Phone Number</label>
                                <input type="tel"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $student->phone) }}"
                                       placeholder="+62 812-3456-7890">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="form-label fw-medium">Address *</label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      id="address"
                                      name="address"
                                      rows="3"
                                      placeholder="Enter complete address"
                                      required>{{ old('address', $student->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Photo Upload -->
                        <div class="mb-4">
                            <label for="photo" class="form-label fw-medium">Update Photo</label>
                            <input type="file"
                                   class="form-control @error('photo') is-invalid @enderror"
                                   id="photo"
                                   name="photo"
                                   accept="image/*">
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted">Max file size: 2MB. Allowed formats: JPEG, PNG, JPG, GIF</div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between pt-3 border-top">
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-light">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                                <i class="bi bi-check-lg"></i>
                                Update Student
                            </button>
                        </div>
                    </form>
                </div>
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
.form-control {
    border-radius: 6px;
    border: 1px solid #e0e0e0;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}
</style>
@endsection
