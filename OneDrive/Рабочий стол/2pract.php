<?php
$sixDigitNumber = 123321;

if (is_int($sixDigitNumber) && $sixDigitNumber >= 100000 && $sixDigitNumber <= 999999) {
    $numberStr = (string)$sixDigitNumber;
    
    $firstThree = substr($numberStr, 0, 3);

    $lastThree = substr($numberStr, 3, 3);
    
    $sumFirst = array_sum(str_split($firstThree));
    $sumLast = array_sum(str_split($lastThree));
    
    if ($sumFirst === $sumLast) {
        echo "Сумма первых трёх цифр РАВНА сумме последних трёх цифр";
    } else {
        echo "Сумма первых трёх цифр НЕ РАВНА сумме последних трёх цифр";
    }
} else {
    echo "Ошибка: число $sixDigitNumber не является шестизначным!";
}
