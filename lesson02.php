<?php
class Account {
    private $accountNumber;
    private $balance;
    private $type;

    public function __construct($accountNumber, $type) {
        $this->accountNumber = $accountNumber;
        $this->type = $type;
        $this->balance = 0;
    }

    public function deposit($amount) {
        $this->balance += $amount;
    }

    public function withdraw($amount) {
        if ($amount > $this->balance) {
            echo "残高不足です。\n";
        } else {
            $this->balance -= $amount;
        }
    }

    public function getBalance() {
        return $this->balance;
    }

    public function getAccountInfo() {
        return "口座番号: {$this->accountNumber}, 種類: {$this->type}, 残高: {$this->balance}円";
    }
}

class Customer {
    private $name;
    private $account;

    public function __construct($name, $account) {
        $this->name = $name;
        $this->account = $account;
    }

    public function getAccountDetails() {
        return "顧客名: {$this->name}; " . $this->account->getAccountInfo();
    }

    public function getName() {
        return $this->name;
    }
}

class Bank {
    private $customers = [];

    public function addCustomer($customer) {
        $this->customers[] = $customer;
    }

    public function getCustomerInfo($name) {
        foreach ($this->customers as $customer) {
            if ($customer->getName() === $name) {
                return $customer->getAccountDetails();
            }
        }
        return "顧客が見つかりません。";
    }
}

$account1 = new Account("123456", "普通預金");
$account1->deposit(50000);
$account1->withdraw(10000);

$customer1 = new Customer("田中太郎", $account1);

$bank = new Bank();
$bank->addCustomer($customer1);

echo $bank->getCustomerInfo("田中太郎");
?>