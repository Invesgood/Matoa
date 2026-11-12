{{-- Status filter chips shared by the student and guru BK referral pages. --}}
<nav aria-label="Saring status" class="mb-6">
    <ul class="flex flex-wrap gap-2">
        @foreach (['' => 'Semua'] + \App\Models\Referral::FILTER_STATUSES as $value => $label)
            @php($isActive = ($status ?? '') === $value)
            <li>
                <a href="{{ route('referrals.index', $value ? ['status' => $value] : []) }}" @if ($isActive) aria-current="page" @endif
                    @class(['inline-flex min-h-10 items-center rounded-full border px-4 text-sm font-bold transition-colors', 'border-brand bg-brand text-brand-ink' => $isActive, 'border-line bg-card text-muted hover:border-brand hover:text-brand' => ! $isActive])>{{ $label }}</a>
            </li>
        @endforeach
    </ul>
</nav>
