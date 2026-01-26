<?php

/**
 * O — Open/Closed
 * Завдання: не змінюючи логіку центрального калькулятора, додай новий тип знижки black_friday (−50%). Перероби на політики/стратегії.
 *
 * Є інтерфейс на кшталт DiscountPolicy.
 * Політики реєструються/інʼєктуються, а не хардкодяться в switch.
 * Додавання black_friday не потребує змін у DiscountCalculator.
 */
interface DiscountPolicy
{
    public function typeDiscount(string $type): bool;
    public function result(float $price): float;
}

class RegularDiscount implements DiscountPolicy
{

    public function typeDiscount(string $type): bool
    {
        return $type === 'regular';
    }

    public function result(float $price): float
    {
        return $price;
    }
}

class VipDiscount implements DiscountPolicy
{

    public function typeDiscount(string $type): bool
    {
        return $type === 'vip';
    }

    public function result(float $price): float
    {
        return $price * 0.9;
    }
}

class BlackFridayDiscount implements DiscountPolicy
{

    public function typeDiscount(string $type): bool
    {
        return $type === 'black_friday';
    }

    public function result(float $price): float
    {
        return $price * 0.5;
    }
}
//class DiscountCalculator
//{
//    public function calc(string $type, float $price): float
//    {
//        switch ($type) {
//            case 'regular': return $price;
//            case 'vip':     return $price * 0.9;
//            default:
//                throw new InvalidArgumentException("Unknown type: $type");
//        }
//    }
//}

class DiscountCalculator
{
    private array $strategies;

    public function __construct(array $strategies)
    {
        $this->strategies = $strategies;
    }
    public function calc(string $type, float $price): float
    {
        foreach ($this->strategies as $strategy) {
            if ($strategy->typeDiscount($type)){
                return $strategy->result($price);
            }
        }
        throw new InvalidArgumentException("Unknown type: $type");
    }
}

$calc = new DiscountCalculator([
    new RegularDiscount(),
    new VipDiscount(),
    new BlackFridayDiscount(),

]);
echo $calc->calc('vip', 100.0) . "\n"; // 90
echo $calc->calc('black_friday', 100.0) . "\n";
echo $calc->calc('regular', 100.0) . "\n";
