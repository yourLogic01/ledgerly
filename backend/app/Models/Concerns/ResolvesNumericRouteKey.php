<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Menolak id non-angka pada route model binding sebelum query dijalankan.
 * Tanpa ini, /api/transactions/abc ditolak Postgres sebagai error 22P02 dan
 * keluar ke klien sebagai HTTP 500 berisi potongan SQL.
 *
 * @mixin Model
 */
trait ResolvesNumericRouteKey
{
    public function resolveRouteBinding($value, $field = null)
    {
        // $field terisi hanya pada binding eksplisit seperti {chart_of_account:code},
        // dan nilainya di situ memang bukan id — pemeriksaan harus dilewati.
        $field ??= $this->getRouteKeyName();

        if ($field === $this->getKeyName() && ! ctype_digit((string) $value)) {
            // null memicu ModelNotFoundException seperti id yang datanya tidak ada.
            return null;
        }

        return parent::resolveRouteBinding($value, $field);
    }
}
