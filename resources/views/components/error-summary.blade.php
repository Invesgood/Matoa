@if ($errors->any())
    <div role="alert" tabindex="-1" autofocus class="mb-6 flex gap-3 rounded-2xl border border-danger/40 bg-danger-soft px-5 py-4 text-danger">
        <x-icon name="alert" class="mt-0.5 size-6" />
        <div>
            <h2 class="font-bold">Ada {{ $errors->count() }} hal yang perlu diperbaiki</h2>
            <ul class="mt-1 list-disc space-y-0.5 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
