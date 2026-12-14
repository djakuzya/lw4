<?php

require __DIR__ . '/vendor/autoload.php';

use App\BankAccount;
use App\UserManager;

$account = new BankAccount();
$account->deposit(1000);
$account->withdraw(250);
echo 'Баланс: ' . $account->getBalance() . "\n";
print_r($account->getStatement());

$users = new UserManager();
$users->addUser('ivan@mail.ru', 'Иван');
$users->addUser('petr@mail.ru', 'Пётр');
echo 'Пользователь: ' . $users->getUser('ivan@mail.ru') . "\n";
$users->removeUser('petr@mail.ru');
echo 'Пётр после удаления: ' . var_export($users->getUser('petr@mail.ru'), true) . "\n";
