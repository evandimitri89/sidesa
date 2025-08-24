<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    public function getStatusLabelAttribute() //Status Label
    {
        return match ($this->status) {
            'new' => 'Baru',
            'processing' => 'Sedang Diproses',
            'completed' => 'Selesai',
            default => 'Tidak Diketahui'
        };
    }

    public function getReportDateLabelAttribute()
    {
        return Carbon::parse($this->report_date)->format('d M Y, H:i:s');
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'new' => 'info',
            'processing' => 'warning',
            'completed' => 'success',
            default => 'secondary'
        };

    }

    public function resident()
    {
        return $this->belongsTo((Resident::class));
    }
}
