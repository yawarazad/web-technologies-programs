<?php
class Account
{
    private int $balance = 0;          // in paise, so that no rounding errors occur

    public function deposit(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Wrong amount');
        }
        $this->balance += $amount;
    }

    public function withdraw(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Wrong amount');
        }
        if ($amount > $this->balance) {
            throw new RuntimeException('Overdraft');
        }
        $this->balance -= $amount;
    }

    public function balance(): int
    {
        return $this->balance;
    }
}
$a = new Account();
$a->deposit(50000);
$a->withdraw(20000);
echo $a->balance(), "\n";
try {
    $a->withdraw(30001);
} catch (RuntimeException $error) {
    echo $error->getMessage(), "\n";
}
