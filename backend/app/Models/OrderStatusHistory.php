<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    protected $fillable = ['order_id', 'status', 'note', 'changed_by'];
    protected $table = 'order_status_history'; // tên bảng không theo quy ước số nhiều

    const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['status' => 'integer'];
    }

    /** Admin thực hiện (NULL nếu do khách hoặc hệ thống) */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'changed_by');
    }
}
