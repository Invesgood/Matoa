@props(['icon' => 'info', 'title'])

<div {{ $attributes->class(['rounded-2xl border border-dashed border-line bg-card px-6 py-12 text-center']) }}>
    <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-brand-soft text-brand">
        <x-icon :name="$icon" class="size-7" />
    </span>
    <h2 class="mt-4 text-lg font-bold">{{ $title }}</h2>
    <div class="mx-auto mt-1 max-w-md text-muted">{{ $slot }}</div>
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
