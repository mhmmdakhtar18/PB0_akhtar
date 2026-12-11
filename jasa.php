<?php

namespace Pbo\Marketplace;

use Pbo\Marketplace;
require_once('./PropertyConstan.php');
require_once('./payment.php');
use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;


class Jasa {
    
   use  produk;

   public function payment(Payment $payment) {
      return $payment->pay();
   }

}
 