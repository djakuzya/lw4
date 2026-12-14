<?php

namespace App;

class BankAccount
{
    private float $balance = 0.0;
    private array $transactions = [];

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Сумма должна быть положительной');
        }
        $this->balance += $amount;
        $this->transactions[] = [
            'name' => 'deposit',
            'time' => time(),
            'message' => 'Пополнение ' . $amount,
        ];
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Сумма должна быть положительной');
        }
        if ($amount > $this->balance) {
            throw new \RuntimeException('Недостаточно средств');
        }
        $this->balance -= $amount;
        $this->transactions[] = [
            'name' => 'withdraw',
            'time' => time(),
            'message' => 'Снятие ' . $amount,
        ];
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function getStatement(): array
    {
        return $this->transactions;
    }
}
