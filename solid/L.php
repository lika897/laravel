<?php

/**
 * L — Liskov Substitution
 *
 * Завдання:
 * нижня ієрархія ламає підстановку (LSP).
 * Перероби дизайн так, щоб неможливо було передати «квадрат» туди, де очікують «прямокутник»,
 * або щоб клієнтський код працював через абстракцію, яка не порушує LSP.
 *
 *
 * Прибрати успадкування Square extends Rectangle; ввести інтерфейс (наприклад, ResizableShape) і приймати його в клієнті.
 * Або ізолювати «квадрат» іншим API, щоб він не підміняв «прямокутник».
 * Після рефакторингу немає ситуації, де об’єкт із «стриманішим» контрактом порушує очікування клієнта.
 */
interface ResizableShape
{
    public function area(): int;
}

interface ResizableRectangle extends ResizableShape
{
    public function setWidth(int $w): void;
    public function setHeight(int $h): void;
}

class Rectangle implements ResizableRectangle
{
    public function __construct(protected int $w, protected int $h) {}

    public function setWidth(int $w): void  { $this->w = $w; }
    public function setHeight(int $h): void { $this->h = $h; }

    public function area(): int { return $this->w * $this->h; }
}

class Square implements ResizableShape
{
    public function __construct(private int $size) {}

    public function area(): int { return $this->size * $this->size; }

    public function setSize(int $size): void { $this->size = $size; }
}

function resizeTo4x5(ResizableRectangle $r): void
{
    $r->setWidth(4);
    $r->setHeight(5);
}

$r1 = new Rectangle(1, 1);
resizeTo4x5($r1);
echo "Rectangle area: " . $r1->area() . "\n";

$square = new Square(1);
$square->setSize(5);
echo "Square area: " . $square->area() . "\n";


//class Rectangle
//{
//    public function __construct(protected int $w, protected int $h) {}
//    public function setWidth(int $w): void  { $this->w = $w; }
//    public function setHeight(int $h): void { $this->h = $h; }
//    public function area(): int { return $this->w * $this->h; }
//}
//
//class Square extends Rectangle
//{
//    public function __construct(int $size) { parent::__construct($size, $size); }
//    public function setWidth(int $w): void  { parent::setWidth($w);  parent::setHeight($w); }
//    public function setHeight(int $h): void { parent::setHeight($h); parent::setWidth($h); }
//}
//
//function resizeTo4x5(Rectangle $r): void
//{
//    $r->setWidth(4);
//    $r->setHeight(5);
//}
//
//$r1 = new Rectangle(1, 1);
//resizeTo4x5($r1);
//assert($r1->area() === 20); // ✅
//
//$r2 = new Square(1);
//resizeTo4x5($r2);
//assert($r2->area() === 20); // ❌ порушення LSP (отримуємо 25)
