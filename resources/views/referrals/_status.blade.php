<x-badge :tone="match ($referral->status) { 'selesai' => 'success', 'dijadwalkan' => 'brand', default => 'accent' }">
    <x-icon :name="match ($referral->status) { 'selesai' => 'check', 'dijadwalkan' => 'calendar', default => 'clock' }" class="size-3.5" />
    {{ $referral->statusLabel() }}
</x-badge>
