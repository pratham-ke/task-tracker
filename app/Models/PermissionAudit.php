<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermissionAudit extends Model
{
    protected $fillable = [
        'user_id',
        'changed_by',
        'action',
        'role_or_permission',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public static function log(int $userId, string $action, ?string $roleOrPermission = null, ?string $description = null): void
    {
        self::create([
            'user_id' => $userId,
            'changed_by' => auth()->id(),
            'action' => $action,
            'role_or_permission' => $roleOrPermission,
            'description' => $description,
        ]);
    }
}
