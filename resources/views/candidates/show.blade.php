@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="bg-base-100 shadow-base-300/20 w-full space-y-6 rounded-xl p-6 shadow-md lg:p-8">
            <div>
                <h3 class="text-base-content mb-1.5 text-2xl font-semibold">Candidate Details</h3>
                <p class="text-base-content/80">Show the details of the candidate for the course </p>
            </div>

            <div class="flex justify-between gap-10">
                <div class="w-8/12 space-y-5">
                    <div>
                        <p>Name</p>
                        <div class="card p-3">
                            {{ $candidate->name }}
                        </div>
                    </div>
                    <div class="flex justify-between gap-5 ">
                        <div class="w-full">
                            <p>Email</p>
                            <div class="card p-3">
                                {{ $candidate->email }}
                            </div>
                        </div>
                        <div class="w-full">
                            <p>Phone</p>
                            <div class="card p-3">
                                {{ $candidate->phone }}
                            </div>
                        </div>
                    </div>
                    <div>
                        <p>Student Number</p>
                        <div class="card p-3">
                            {{ $candidate->student_number ?? 'N/A' }}
                        </div>
                    </div>
                    <div>
                        <p>Major</p>
                        <div class="card p-3">
                            {{ $candidate->major ?? 'N/A' }}
                        </div>
                    </div>
                </div>
                <div class="w-4/12">
                    <h2 class="font-bold">Registered Courses</h2>

                    @if ($candidate->courses->count() === 0)
                        <p class="card px-2 py-3 text-red-500">No Courses Registered</p>
                    @else

                        <div class="overflow-x-auto">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Receipt</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($candidate->courses as $course)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ \Carbon\Carbon::parse($course->date)->format('d-m-Y h:i') }}</td>
                                            <td>
                                                <a href="{{ $course->pivot->receipt_path }}">
                                                    <span class="icon-[tabler--world-download] size-5"></span>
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
            <div class="flex items-center gap-3 pt-2">

                <a href="{{ route('candidates.index') }}" class="btn btn-lg btn-primary btn-gradient">
                    <span class="icon-[tabler--file-arrow-left] size-5"></span>
                    Back
                </a>
            </div>
        </div>
    </div>
@endsection