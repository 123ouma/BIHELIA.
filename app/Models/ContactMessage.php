<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message', 'status', 'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    /* scopes & helpers */
    public function scopeUnread($q)   { return $q->whereNull('read_at'); }
    public function scopeStatus($q,$s){ return $s ? $q->where('status',$s) : $q; }

    public function markAsRead(): void
    {
        if (is_null($this->read_at)) {
            $this->forceFill([
                'read_at' => now(),
                'status'  => $this->status === 'new' ? 'read' : $this->status,
            ])->save();
        }
    }
}
