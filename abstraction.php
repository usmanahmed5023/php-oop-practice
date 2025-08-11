<?php
abstract class Payment {
    public $amount;

    public function __construct($amount) {
        $this->amount = $amount;
    }
    abstract public function processPayment();
    public function printReceipt() {
        echo "Transaction for amount Rs. {$this->amount} completed.<br>";
    }
}
class CreditCard extends Payment {
    public function processPayment() {
        echo "Processing credit card payment of Rs. {$this->amount}.<br>";
    }
}

class PayPal extends Payment {
    public function processPayment() {
        echo "Processing PayPal payment of Rs. {$this->amount}.<br>";
    }
}

$creditCardPayment = new CreditCard(1000);
$creditCardPayment->processPayment();
$creditCardPayment->printReceipt();

$payPalPayment = new PayPal(2000);
$payPalPayment->processPayment();
$payPalPayment->printReceipt();
?>