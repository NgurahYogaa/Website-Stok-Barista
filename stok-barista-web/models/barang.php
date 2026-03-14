<?php
namespace App\Models;

use App\Interfaces\StockInterface;
use BadMethodCallException;

class Barang extends BaseBarang implements StockInterface
{
    public function getStatus(): string
    {
        return ($this->stok <= $this->stokMinimum) ? 'Stok Minimum' : 'Aman';
    }

    public function getBadgeClass(): string
    {
        return ($this->stok <= $this->stokMinimum) ? 'badge-minimum' : 'badge-aman';
    }

    public function hitungNilaiStok(): float
    {
        return $this->stok * $this->hargaBeli;
    }

    public function __call($name, $arguments)
    {
        if ($name === 'setStokCepat') {
            if (count($arguments) === 1) {
                $this->stok = (int) $arguments[0];
                return;
            }

            if (count($arguments) === 2) {
                $this->stok = (int) $arguments[0];
                $this->stokMinimum = (int) $arguments[1];
                return;
            }
        }

        throw new BadMethodCallException("Method {$name} tidak tersedia.");
    }
}