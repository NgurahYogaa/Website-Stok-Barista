<?php
namespace App\Interfaces;

interface StockInterface
{
    public function getStatus(): string;
    public function getBadgeClass(): string;
}