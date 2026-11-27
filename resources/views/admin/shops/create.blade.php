@extends('layouts.admin')

@section('title', 'Add shop')
@section('heading', 'Add shop')

@section('content')
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Shops</p>
        <h2 class="text-2xl font-extrabold tracking-tight text-green-950">Add shop</h2>
        <p class="mt-1 text-sm font-medium text-green-700">Create a retailer shop record.</p>
    </div>

    <section class="max-w-3xl rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        @include('admin.shops._form')
    </section>
@endsection
