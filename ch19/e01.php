<?php
declare(strict_types=1);

class Account
{
    private static int $opened = 0;
    public readonly int $number;

    public function __construct(
        public readonly string $owner,
        public private(set) int $balance = 0,        // in paise
    ) {
        $this->number = ++self::$opened;
    }

    public function deposit(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Wrong amount');
        }
        $this->balance += $amount;
    }

    public function __toString(): string
    {
        return sprintf('%d %s: Rs. %.2f',
            $this->number, $this->owner, $this->balance / 100);
    }

    public static function opened(): int
    {
        return self::$opened;
    }
}

$asha = new Account('Asha');
$ravi = new Account('Ravi', 50000);
$asha->deposit(12550);
echo $asha, "\n", $ravi, "\n", 'Accounts: ', Account::opened(), "\n";

try {
    $asha->balance = 1000000;
} catch (Error $error) {
    echo $error->getMessage(), "\n";
}
