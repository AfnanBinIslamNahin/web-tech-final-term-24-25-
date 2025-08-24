<?php
class BankAccount {
    private $accountNumber;
    private $accountHolderName;
    private $balance;
    private $accountType;
    private $transactionHistory;

    public function __construct($accountNumber, $accountHolderName, $initialBalance, $accountType) {
        $this->accountNumber = $accountNumber;
        $this->accountHolderName = $accountHolderName;
        $this->balance = $initialBalance;
        $this->accountType = $accountType;
        $this->transactionHistory = [];
        echo "Account Created: {$this->accountNumber} - {$this->accountHolderName}<br>";
        echo "Initial Balance: \${$this->balance}<br><br>";
    }

    
    public function deposit($amount) {
        if ($amount <= 0) {
            $this->addTransaction("Deposit", $amount, false);
            return "Deposit failed: Amount must be greater than 0.<br>";
        }
        $this->balance += $amount;
        $this->addTransaction("Deposit", $amount, true);
        return "Deposit of \${$amount} successful. New balance: \${$this->balance}<br>";
    }

    
    public function withdraw($amount) {
        if ($amount <= 0) {
            $this->addTransaction("Withdraw", $amount, false);
            return "Withdrawal failed: Amount must be greater than 0.<br>";
        }
        if ($amount > $this->balance) {
            $this->addTransaction("Withdraw", $amount, false);
            return "Withdrawal failed: Insufficient funds.<br>";
        }
        $this->balance -= $amount;
        $this->addTransaction("Withdraw", $amount, true);
        return "Withdrawal of \${$amount} successful. New balance: \${$this->balance}<br>";
    }

    
    public function checkBalance() {
        return "Current Balance: \${$this->balance}<br>";
    }

    
    public function getAccountInfo() {
        return "
        <h2>=== Account Information ===</h2><br>
        Account Number: {$this->accountNumber}<br>
        Account Holder: {$this->accountHolderName}<br>
        Account Type: {$this->accountType}<br>
        Current Balance: \${$this->balance}<br><br>
        ";
    }

    
    public function getTransactionHistory() {
        echo "<h3>=== Transaction History ===</h3><br>";
        foreach ($this->transactionHistory as $index => $t) {
            $status = $t['success'] ? "" : " ";
            echo ($index+1) . ". {$t['type']}: \${$t['amount']} (Balance: \${$t['balance_after']}) [{$t['timestamp']}] {$status}<br>";
        }
        echo "<br>";
    }

    
    private function addTransaction($type, $amount, $success) {
        $this->transactionHistory[] = [
            "type" => $type,
            "amount" => $amount,
            "balance_after" => $this->balance,
            "timestamp" => date("Y-m-d H:i:s"),
            "success" => $success
        ];
    }
}



echo "<h2>=== Personal Banking System ===</h2><br>";


$account1 = new BankAccount("ACC001", "Alice Johnson", 1500.75, "Savings");
$account2 = new BankAccount("ACC002", "Bob Wilson", 800.00, "Checking");


echo $account1->deposit(200.50);
echo $account1->withdraw(100.00);
echo $account1->withdraw(2000.00); 
echo $account1->deposit(-50);      


echo $account1->getAccountInfo();


$account1->getTransactionHistory();


echo $account2->deposit(150.00);
echo $account2->withdraw(50.00);
echo $account2->deposit(500.00);


echo $account2->getAccountInfo();
$account2->getTransactionHistory();
?>
