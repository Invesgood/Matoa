<?php

namespace App\Models;

use Database\Factories\ReferralFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'counselor_id', 'source', 'topic', 'message', 'preferred_contact', 'status', 'counselor_note', 'scheduled_at'])]
class Referral extends Model
{
    /** @use HasFactory<ReferralFactory> */
    use HasFactory;

    public const STATUSES = [
        'menunggu' => 'Menunggu tanggapan',
        'dijadwalkan' => 'Dijadwalkan',
        'selesai' => 'Selesai',
    ];

    /**
     * Statuses offered as filter chips on the referral pages. Scheduled meetings are managed
     * from the Jadwal Bimbingan page instead, and still appear under "Semua".
     *
     * @var array<string, string>
     */
    public const FILTER_STATUSES = [
        'menunggu' => 'Menunggu tanggapan',
        'selesai' => 'Selesai',
    ];

    /**
     * Statuses a guru BK can set when responding; "menunggu" is only the initial state.
     *
     * @var array<string, string>
     */
    public const RESPONSE_STATUSES = [
        'dijadwalkan' => 'Dijadwalkan',
        'selesai' => 'Selesai',
    ];

    public const SOURCES = [
        'manual' => 'Diajukan langsung',
        'asesmen' => 'Dari hasil asesmen',
        'konsultasi' => 'Dari konsultasi AI',
        'perbandingan' => 'Dari perbandingan jurusan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function sourceLabel(): string
    {
        return self::SOURCES[$this->source] ?? $this->source;
    }
}
