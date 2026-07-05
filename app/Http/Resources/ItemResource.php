<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ItemID,
            'name' => $this->ItemName,
            'quantity' => $this->Quantity,
            'entry_date' => $this->EntryDate,
            'expiry_date' => $this->ExpiryDate,
            'supplier' => $this->supplier ? [
                'id' => $this->supplier->SupplierID,
                'name' => $this->supplier->SupplierName,
            ] : null,
            'store' => $this->store ? [
                'id' => $this->store->StoreID,
                'name' => $this->store->StoreName,
            ] : null,
            'image' => $this->image ? asset($this->image) : null,
        ];
    }
}