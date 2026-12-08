<h1>Анонимные функции</h1>
<H2>Применение коллбека</H2>
<?php
$nums=[22,4,5,77,45,8];
$res=array_map(function($num){
    return $num**2;
},$nums);
var_dump($res);
?><h2>Пример от учителя</h2>
<p>Сделать так чтоб выводились числа-цифры больше 30</p>
<?php
$array=[22,4,5,77,45,8];
$res = array_filter($array, function ($num) {
    return $num <= 30;
});
echo implode(', ',$res) . "<br>";
var_dump($res)
?>
<h1>Аннонимные функции в переменных</h1>
<?php
$func=function($a){
    return $a**12;
};
echo $func(2)
?><h2>Захват вненшних переменных</h2>
<?php
$k=2;
$res = array_filter($nums,function ($num) use ($k){
    return $num % $k == 0;
});
var_dump($res)
?>