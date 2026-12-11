@extends('layouts.admin')

@section('page-title', 'Edit Skema')

@section('content')
    <div class="space-y-6">

        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-800">Edit Skema</h1>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi skema.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <form action="{{ route('admin.skema.update', ['skema' => $skema->id]) }}" method="POST">
                @include('admin.skema._form')
            </form>
        </div>

    </div>
@endsection
