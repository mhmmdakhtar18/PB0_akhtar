<?php


require_once('./Jasa.php');
require_once('./virtualaccount.php');
require_once('./qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\virtualaccount;
use Pbo\Marketplace\qris;

//object
$produk = new Jasa();

$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga('10000000')
       ->setStok(5);

//Hasil
echo "Produk:", $produk->getNama();
echo "<br/>";

echo "harga: Rp.", $produk->getHarga();
echo "<br/>";

echo "stok:", $produk->getStok();
echo "<br/>";

echo "pajak:", $produk->pajak() . "%";
echo "<br/>";
echo "<br/>";
echo "Total harga setelah pajak: Rp.". $produk->total();

echo "<br/>";
echo "metode pembayaran: ". $produk->payment(new virtualaccount());
echo "metode pembayaran: ". $produk->payment(new qris());