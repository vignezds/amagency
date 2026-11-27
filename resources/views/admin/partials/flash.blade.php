@if (session('status'))
    <div class="mb-5 rounded-2xl border border-green-200 bg-green-100 px-4 py-3 text-sm font-semibold text-green-900" role="status">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <p class="font-bold">Please fix the following:</p>
        <ul class="mt-1 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
