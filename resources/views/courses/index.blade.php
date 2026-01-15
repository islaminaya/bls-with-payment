@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        @session('success')
            <x-ui.alert variant="success">
                {{ $value }}
            </x-ui.alert>
        @endsession
        <a href="{{ route('courses.create') }}"  class="btn btn-soft btn-primary"><span class="icon-[tabler--plus] size-4.5"></span>Add</a>
        <div class="rounded-box shadow-base-300/10 bg-base-100 w-full pb-2 shadow-md">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Instructor</th>
                            <th>Student Count</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>{{ $course->date->format('F j, Y h:i') }}</td>
                                <td>{{ $course->instructor ?? 'N/A' }}</td>
                                <td>{{ $course->candidates_count }}</td>
                                <td>{{ $course->created_at->format('d-m-Y h:i:m') }}</td>
                                <td>
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-circle btn-text btn-sm" aria-label="Edit course">
                                        <span class="icon-[tabler--eye] size-5"></span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8">
                                    <p class="text-base-content/70">No courses found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($courses->hasPages())
            <div class="mt-4">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
@endsection