<?php

namespace App\Models;

use Database\Factories\ServicePlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'school_name', 'topic', 'service_type', 'class_level', 'duration_minutes', 'method', 'notes', 'content'])]
class ServicePlan extends Model
{
    /** @use HasFactory<ServicePlanFactory> */
    use HasFactory;

    public const SERVICE_TYPES = [
        'informasi' => 'Layanan Informasi',
        'orientasi' => 'Layanan Orientasi',
        'konseling_individual' => 'Konseling Individual',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function serviceTypeLabel(): string
    {
        return self::SERVICE_TYPES[$this->service_type] ?? $this->service_type;
    }
}
