@extends('layouts.admin')

@section('title', 'Add product')
@section('heading', 'Add product')

@section('content')
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Products</p>
        <h2 class="text-2xl font-extrabold tracking-tight text-green-950">Add product</h2>
        <p class="mt-1 text-sm font-medium text-green-700">Add a product to the master catalog.</p>
    </div>

    <section class="max-w-3xl rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        @include('admin.products._form')
    </section>
@endsection
