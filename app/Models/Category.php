<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Menghasilkan awalan kode dari nama kategori.
     * Contoh: "Perangkat Jaringan" -> "PJ", "Komputer" -> "KM"
     */
    public function getPrefixAttribute(): string
    {
        $words = preg_split('/[\s&\-]+/', trim($this->name), -1, PREG_SPLIT_NO_EMPTY);
        if (count($words) >= 2) {
            $prefix = '';
            foreach ($words as $w) {
                $prefix .= strtoupper(substr($w, 0, 1));
            }
            return substr($prefix, 0, 4);
        }

        return strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $this->name), 0, 3)) ?: 'BRG';
    }

    /**
     * Menghasilkan kode barang otomatis berikutnya untuk kategori ini (misal: PJ-001)
     */
    public function generateNextItemCode(): string
    {
        $prefix = $this->prefix;
        $lastItem = Item::where('kode_barang', 'like', $prefix . '-%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastItem && preg_match('/-(\d+)$/', $lastItem->kode_barang, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        } else {
            $nextNumber = $this->items()->count() + 1;
        }

        $code = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        while (Item::where('kode_barang', $code)->exists()) {
            $nextNumber++;
            $code = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}