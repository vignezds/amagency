@extends('layouts.admin')

@section('title', 'Edit category')
@section('heading', 'Edit category')

@section('content')
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Categories</p>
        <h2 class="text-2xl font-extrabold tracking-tight text-green-950">Edit {{ $category->category_name }}</h2>
        <p class="mt-1 text-sm font-medium text-green-700">Update the category details and availability.</p>
    </div>

    <section class="max-w-3xl rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        @include('admin.categories._form', ['category' => $category])
    </section>
@endsection
