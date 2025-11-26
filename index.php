<?php

echo "Введите фамилию: ";
$surname = trim(fgets(STDIN));

echo "Введите имя: ";
$name = trim(fgets(STDIN));

echo "Введите отчество: ";
$patronymic = trim(fgets(STDIN));

function capitalize($word) {
    if (empty($word)) {
        return $word;
    }
    
    $firstLetter = mb_strtoupper(mb_substr($word, 0, 1, 'UTF-8'), 'UTF-8');
    $restOfWord = mb_substr($word, 1, null, 'UTF-8');
    
    return $firstLetter . $restOfWord;
}

$fullName = capitalize($surname) . ' ' . capitalize($name) . ' ' . capitalize($patronymic);

$surnameCapitalized = capitalize($surname);
$firstInitial = mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');
$patronymicInitial = mb_strtoupper(mb_substr($patronymic, 0, 1, 'UTF-8'), 'UTF-8');
$surnameAndInitials = $surnameCapitalized . ' ' . $firstInitial . '.' . $patronymicInitial . '.';

$fio = mb_strtoupper(mb_substr($surname, 0, 1, 'UTF-8'), 'UTF-8') . 
       mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8') . 
       mb_strtoupper(mb_substr($patronymic, 0, 1, 'UTF-8'), 'UTF-8');

echo "Полное имя: '" . $fullName . "'" . PHP_EOL;
echo "Фамилия и инициалы: '" . $surnameAndInitials . "'" . PHP_EOL;
echo "Аббревиатура: '" . $fio . "'" . PHP_EOL;

?>
