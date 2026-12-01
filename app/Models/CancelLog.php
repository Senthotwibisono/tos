<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancelLog extends Model
{
    use HasFactory;
    protected $table = 'cancel_log';
    public $timestamps = false;
    protected $fillable = [
               'invoice_id', 
               'invoice_id', 
               'proforma_no',
               'inv_no',
               'type',
               'tanggal_pengajuan',
               'alasan_pengajuan',
               'uid_pengajuan',
               'status', 
               'remark', 
               'uid', 
               'tanggal', 
    ];     

    public function uid_pengajuan()
    {
        return $this->belongsTo(User::class, 'uid_pengajuan', 'id');
    }

    public function uid()
    {
        return $this->belongsTo(User::class, 'uid', 'id');
    }

    public function header()
    {
        if ($this->type == 'export') {
            return $this->belongsTo(InvoiceExport::class, 'invoice_id', 'id');
        }
        if ($this->type == 'extend') {
            return $this->belongsTo(Extend::class, 'invoice_id', 'id');
        }
        if ($this->type == 'import') {
            return $this->belongsTo(InvoiceImport::class, 'invoice_id', 'id');
        }
    }
}
