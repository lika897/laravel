<?php

/**
 * D — Dependency Inversion
 * Завдання: сервіс напряму створює конкретний репозиторій. Інвертуй залежність: залеж від інтерфейсу,
 * інʼєктуй реалізацію (можна підкласти InMemory для тестів).
 *
 * Є інтерфейс OrderRepository.
 * OrderService отримує його через конструктор.
 * Легко підмінити на InMemoryOrderRepository у тестах без зміни OrderService.
 */


interface OrderRepository
{
    public function save(array $order): void;
}

class MySqlOrderRepository implements OrderRepository
{
    public function save(array $order): void
    {
        echo "Saved order #{$order['id']} to MySQL\n";
    }
}

class InMemoryOrderRepository implements OrderRepository
{
    private array $orders = [];

    public function save(array $order): void
    {
        $this->orders[] = $order;
        echo "Saved order #{$order['id']} in memory\n";
    }
}

class OrderService
{
    private OrderRepository $repo;

    public function __construct(OrderRepository $repo)
    {
        $this->repo = $repo;
    }

    public function place(array $order): void
    {
        $this->repo->save($order);
    }
}

$svc = new OrderService(new MySqlOrderRepository());
$svc->place(['id' => 101]);

$testSvc = new OrderService(new InMemoryOrderRepository());
$testSvc->place(['id' => 202]);


//class MySqlOrderRepository
//{
//    public function save(array $order): void
//    {

//        echo "Saved order #{$order['id']} to MySQL\n";
//    }
//}
//
//class OrderService
//{
//    private MySqlOrderRepository $repo;
//
//    public function __construct()
//    {
//        $this->repo = new MySqlOrderRepository();
//    }
//
//    public function place(array $order): void
//    {
//        $this->repo->save($order);
//    }
//}
//
//$svc = new OrderService();
//$svc->place(['id' => 101]);
