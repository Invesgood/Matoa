@if (session('status'))
    <div role="status" data-flash class="mb-6 flex items-center gap-3 rounded-2xl border border-success/30 bg-success-soft px-5 py-4 font-semibold text-success">
        <x-icon name="check" class="size-5" />
        <span>{{ session('status') }}</span>
    </div>
@endif
