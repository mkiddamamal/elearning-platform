<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevenueShare extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'payment_id', 'professor_id',
        'total_amount', 'prof_amount', 'admin_amount', 'calculated_at',
    ];

    protected $casts = [
        'total_amount'  => 'decimal:2',
        'prof_amount'   => 'decimal:2',
        'admin_amount'  => 'decimal:2',
        'calculated_at' => 'datetime',
    ];

    public function payment()   { return $this->belongsTo(Payment::class); }
    public function professor() { return $this->belongsTo(Professor::class); }

    public static function calculate(Payment $payment, int $professorId): self
    {
        $profShare  = config('elearning.revenue.professor_share', 0.75);
        $adminShare = config('elearning.revenue.platform_share', 0.25);

        return self::create([
            'payment_id'    => $payment->id,
            'professor_id'  => $professorId,
            'total_amount'  => $payment->amount,
            'prof_amount'   => $payment->amount * $profShare,
            'admin_amount'  => $payment->amount * $adminShare,
            'calculated_at' => now(),
        ]);
    }
}
