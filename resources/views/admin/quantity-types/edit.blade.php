@extends('layouts.admin')

@section('title', 'Edit quantity type')
@section('heading', 'Edit quantity type')

@section('content')
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Quantity types</p>
        <h2 class="text-2xl font-extrabold tracking-tight text-green-950">Edit {{ $quantityType->quantity_type_name }}</h2>
        <p class="mt-1 text-sm font-medium text-green-700">Update the quantity type details and availability.</p>
    </div>

    <section class="max-w-3xl rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        @include('admin.quantity-types._form', ['quantityType' => $quantityType])
    </section>
@endsection
