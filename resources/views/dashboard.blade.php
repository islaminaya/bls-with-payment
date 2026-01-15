@extends('layouts.app')

@section('content')
    <!-- Stats -->
    <div class="shadow-base-300/10 rounded-box bg-base-100 flex gap-4 p-6 shadow-md max-xl:flex-col ">
        <a href="{{ route('candidates.index') }}" 
            class="flex flex-1 gap-4 max-sm:flex-col"
        >
            <div class="flex flex-1 flex-col gap-4">
                <div class="text-base-content flex items-center justify-center gap-2">
                    <div class="avatar avatar-placeholder">
                        <div class="bg-base-200 rounded-field size-9">
                            <span class="icon-[tabler--user-dollar] size-4.5"></span>
                        </div>
                    </div>
                    <h5 class="text-center text-lg font-medium">Candidates</h5>
                </div>
                <div>
                    <div class="text-center text-3xl font-semibold text-green-700">{{ $candidates }}</div>
                </div>
            </div>
        </a>
        <div class="divider xl:divider-horizontal"></div>
        <div class="flex flex-1 gap-4 max-sm:flex-col">
            <div class="flex flex-1 flex-col gap-4">
                <div class="text-base-content flex justify-center items-center gap-2">
                    <div class="avatar avatar-placeholder">
                        <div class="bg-base-200 rounded-field size-9">
                            <span class="icon-[tabler--certificate] size-6"></span>
                        </div>
                    </div>
                    <h5 class="text-lg font-medium">Courses</h5>
                </div>
                <div>
                    <div class="text-center text-3xl font-semibold text-blue-700">{{ $courses }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
