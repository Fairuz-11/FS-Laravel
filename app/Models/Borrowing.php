<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Borrowing extends Model
{
    use HasFactory;

    protected $primaryKey = 'borrowing_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'borrowing_id',
        'borrowing_user_id',
        'borrowing_isreturned',
        'borrowing_notes',
        'borrowing_fine',
    ];

// App\Models\Borrowing.php

public function user()
{
    return $this->belongsTo(User::class, 'borrowing_user_id', 'id');
}


public function details()
{
    return $this->hasMany(BorrowingDetail::class, 'detail_borrowing_id');
}

public function getDueDate()
{
    // Asumsikan periode pinjaman 1 hari
    return $this->created_at->addDays(1);
}

public function calculateFine()
{
    if ($this->borrowing_isreturned) {
        // Jika sudah dikembalikan, gunakan denda yang tersimpan
        return $this->borrowing_fine ?? 0;
    }

    $dueDate = $this->getDueDate();
    $now = now();

    if ($now->isAfter($dueDate)) {
        $daysOverdue = $now->diffInDays($dueDate);
        $fine = $daysOverdue * 500; // 500 rupiah per hari
        // Pastikan selalu kelipatan 500 (sudah dalam kelipatan 500, tapi untuk jaga-jaga)
        return ceil($fine / 500) * 500;
    }

    return 0;
}

}
