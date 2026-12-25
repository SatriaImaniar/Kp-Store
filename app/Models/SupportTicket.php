<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupportTicket extends Model
{
    protected $fillable = ['ticket_code', 'buyer_name', 'discord_tag', 'email', 'category', 'subject', 'message', 'status', 'admin_reply', 'resolved_at'];
    protected $casts = ['resolved_at' => 'datetime'];
}