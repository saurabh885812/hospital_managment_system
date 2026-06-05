<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['patient_id', 'appointment_id', 'invoice_no', 'invoice_date', 'subtotal', 'tax', 'discount', 'total', 'status'];
}
