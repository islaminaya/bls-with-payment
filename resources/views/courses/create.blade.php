@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="bg-base-100 shadow-base-300/20 w-full space-y-6 rounded-xl p-6 shadow-md lg:p-8">
            <div>
                <h3 class="text-base-content mb-1.5 text-2xl font-semibold">Add a course</h3>
                <p class="text-base-content/80">Add a course with its details</p>
            </div>

            <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
                @csrf
                @method('POST')

                <div>
                    <label class="label-text text-red-500" for="date">Course Date*</label>
                    <input type="text" class="input max-w-sm" placeholder="YYYY-MM-DD HH:MM" id="flatpickr-date-time" name="date" />
                    @error('date')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="label-text" for="instructor">Instructor</label>
                    <input type="text" name="instructor" placeholder="Enter the istructor name"
                        class="input @error('instructor') input-error @enderror" id="instructor"
                        value="{{ old('instructor') }}" />
                    @error('instructor')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn btn-lg btn-primary btn-gradient">
                        Create Course
                    </button>

                    <a href="{{ route('courses.index') }}" class="btn btn-lg btn-outline">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script>
        window.addEventListener('load', function () {
            // Date Time
            flatpickr('#flatpickr-date-time', {
                enableTime: true,
                dateFormat: 'Y-m-d H:i'
            })
        })
    </script>
@endsection