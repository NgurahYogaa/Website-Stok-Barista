<?php
namespace App\Models;

abstract class BaseBarang
{
    protected ?int $idBarang;
    protected string $namaBarang;
    protected string $kategori;
    protected string $satuan;
    protected int $stok;
    protected int $stokMinimum;
    protected float $hargaBeli;

    public function __construct(
        ?int $idBarang,
        string $namaBarang,
        string $kategori,
        string $satuan,
        int $stok,
        int $stokMinimum,
        float $hargaBeli
    ) {
        $this->idBarang = $idBarang;
        $this->namaBarang = $namaBarang;
        $this->kategori = $kategori;
        $this->satuan = $satuan;
        $this->stok = $stok;
        $this->stokMinimum = $stokMinimum;
        $this->hargaBeli = $hargaBeli;
    }

    public function getIdBarang(): ?int
    {
        return $this->idBarang;
    }

    public function getNamaBarang(): string
    {
        return $this->namaBarang;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function getSatuan(): string
    {
        return $this->satuan;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function getStokMinimum(): int
    {
        return $this->stokMinimum;
    }

    public function getHargaBeli(): float
    {
        return $this->hargaBeli;
    }

    public function setNamaBarang(string $namaBarang): void
    {
        $this->namaBarang = $namaBarang;
    }

    public function setKategori(string $kategori): void
    {
        $this->kategori = $kategori;
    }

    public function setSatuan(string $satuan): void
    {
        $this->satuan = $satuan;
    }

    public function setStok(int $stok): void
    {
        $this->stok = $stok;
    }

    public function setStokMinimum(int $stokMinimum): void
    {
        $this->stokMinimum = $stokMinimum;
    }

    public function setHargaBeli(float $hargaBeli): void
    {
        $this->hargaBeli = $hargaBeli;
    }

    abstract public function hitungNilaiStok(): float;
}