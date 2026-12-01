<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tree4 extends Model
{
    protected $fillable = ['tree4_name', 'tree4_code', 'tree3_id', 'tree3_code', 'status', 'user_id', 'phone', 'email', 'address','representative_id','no_bank','rep_percentage'];

    public function tree3(): BelongsTo
    {
        return $this->belongsTo(Tree3::class);
    }

    public function purchase()
    {
        return $this->belongsTo(PurchaseInvoice::class);
    }

    public function representative()
    {
        return $this->belongsTo(Tree4::class,'representative_id');
    }

    public function restrictions()
    {
        return $this->hasMany(Restriction::class);
    }

    public function saleRepresentatives()
    {
        return $this->hasMany(SaleInvoice::class,'representative_id');
    }

    public function saleReturnRepresentatives()
    {
        return $this->hasMany(SaleInvoiceReturn::class,'representative_id');
    }

    public function hasUsage(): bool
    {
        $id = $this->id;

        if ($this->restrictions()->exists()) {
            return true;
        }

        if (Revenue::where('dain_id', $id)->orWhere('cach_id', $id)->orWhere('bank_id', $id)->orWhere('representative_id', $id)->exists()) {
            return true;
        }

        if (Expense::where('madin_id', $id)->orWhere('cach_id', $id)->orWhere('bank_id', $id)->exists()) {
            return true;
        }

        if (SaleInvoice::where('customer_id', $id)->orWhere('representative_id', $id)->exists()) {
            return true;
        }

        if (SaleInvoiceReturn::where('customer_id', $id)->orWhere('representative_id', $id)->exists()) {
            return true;
        }

        if (PurchaseInvoice::where('supplier_id', $id)->orWhere('representative_id', $id)->exists()) {
            return true;
        }

        if (PurchaseInvoiceReturn::where('supplier_id', $id)->exists()) {
            return true;
        }

        if (PreliminaryInvoice::where('customer_id', $id)->orWhere('representative_id', $id)->exists()) {
            return true;
        }

        if (PurchaseOrder::where('supplier_id', $id)->exists()) {
            return true;
        }

        if (CurrencyTransfer::where('from_account_id', $id)->orWhere('to_account_id', $id)->exists()) {
            return true;
        }

        if (Tree4::where('representative_id', $id)->exists()) {
            return true;
        }

        return false;
    }
}
