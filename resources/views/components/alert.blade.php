
@if (session()->has('success'))
    <div class="p-4 rounded-md border border-green-300 bg-green-100 text-green-700">
        {{ session('success') }}
    </div>
@endif
