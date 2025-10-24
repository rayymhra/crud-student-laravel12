@extends('layouts.app')

@section('title', 'Deleted Students')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-trash"></i> Deleted Students</h4>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Active Students
                </a>
            </div>
            <div class="card-body">
                @if($students->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th>Email</th>
                                    <th>Deleted At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $index => $student)
                                <tr>
                                    <td>{{ $students->firstItem() + $index }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->class }}</td>
                                    <td>{{ $student->email ?? '-' }}</td>
                                    <td>{{ $student->deleted_at->format('d/m/Y H:i:s') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <form action="{{ route('students.restore', $student->id) }}"
                                                  method="POST"
                                                  style="display: inline;">
                                                @csrf
                                                @method('GET')
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="bi bi-arrow-clockwise"></i> Restore
                                                </button>
                                            </form>
                                            <form action="{{ route('students.force-delete', $student->id) }}"
                                                  method="POST"
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Are you sure you want to permanently delete this student? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash-fill"></i> Permanent Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $students->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-trash display-1 text-muted"></i>
                        <p class="text-muted mt-3">No deleted student records found.</p>
                        <a href="{{ route('students.index') }}" class="btn btn-primary">
                            Back to Active Students
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
