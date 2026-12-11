<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

use Pbo\Marketplace\Payment;

class virtualaccount extends Payment {
    public function pay(){
        return "bayar via va";
    }
}