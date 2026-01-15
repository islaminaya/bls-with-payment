@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="bg-base-100 shadow-base-300/20 w-full space-y-6 rounded-xl p-6 shadow-md lg:p-8">
            <div>
                <h3 class="text-base-content mb-1.5 text-2xl font-semibold">Course Details</h3>
                <p class="text-base-content/80">Show the details of the course </p>
            </div>
            <div>
                <table class="table table-compact w-full">
                    <tbody>
                        <tr>
                            <td class="font-semibold">Date:</td>
                            <td>{{ $course->date->format('F j, Y h:i') }}</td>
                        </tr>
                        <tr>
                            <td class="font-semibold">Instructor:</td>
                            <td>{{ $course->instructor ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="font-semibold">Candidates:</td>
                            <td>{{ $course->candidates->count() }}</td>
                        </tr>
                        <tr>
                            <td class="font-semibold">Created At:</td>
                            <td>{{ $course->created_at->format('d-m-Y h:i:m') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @if ($course->candidates->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Student Nummber</th>
                                <th>Phone</th>
                                <th>Registered At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($course->candidates as $candidate)
                                <tr>
                                    <td>{{ $candidate->name }}</td>
                                    <td>{{ $candidate->email }}</td>
                                    <td>{{ $candidate->student_number }}</td>
                                    <td>{{ $candidate->phone }}</td>
                                    <td>{{ $candidate->created_at->format('F j, Y') }}</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $candidate->pivot->receipt_path) }}" target="_blank" class="btn btn-circle btn-text btn-sm"
                                            aria-label="Edit candidate">
                                            <span class="icon-[tabler--world-download] size-5"></span>
                                        </a>
                                        <a href="{{ route('candidates.show', $candidate) }}" class="btn btn-circle btn-text btn-sm"
                                            aria-label="Edit candidate">
                                            <span class="icon-[tabler--eye] size-5"></span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
@endsection