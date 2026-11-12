@if ($errors->any())
    <div role="alert" tabindex="-1" autofocus class="mb-6 rounded-lg border border-danger bg-card px-4 py-3 text-danger">
        <h2 class="font-semibold">Ada {{ $errors->count() }} isian yang perlu diperbaiki:</h2>
        <ul class="mt-2 list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
