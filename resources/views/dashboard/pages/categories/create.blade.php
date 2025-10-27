@extends('dashboard.layouts.main')
@push('title', 'Add Category')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <x-breadcrumb title="Add Category" :items="[
            ['name' => 'Dashboard', 'url' => route('dashboard')],
            ['name' => 'Categories', 'url' => route('categories.index')],
            ['name' => 'Add Category'],
        ]" />

        <div class="space-y-5 sm:space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="p-5 border-t border-gray-100 dark:border-gray-800 sm:p-6">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 space-y-4">
                            <x-form.input name="name" label="Category Name" placeholder="Enter category name"
                                value="{{ old('name') }}" />
                            <x-form.textarea name="description" label="Description" placeholder="Enter category description"
                                value="{{ old('description') }}" />
                        </div>

                        <div class="mt-8">
                            <x-form.button label="Save" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
@endpush

@push('scripts')
@endpush
