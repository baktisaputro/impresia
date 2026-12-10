<?php

namespace App\Models;

use App\Enums\MessageStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Pesan dari formulir kontak. Data hanya untuk tindak lanjut (UU PDP 27/2022). */
class Message extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'company', 'email', 'phone', 'service', 'budget', 'body', 'status', 'note', 'ip', 'user_agent'];

    protected function casts(): array
    {
        return ['status' => MessageStatus::class];
    }
}
