<h1>Аноннимные функции</h1>
<p>Callback в функциях для массивов:

array_filter

array_map

array_reduce

array_walk_recursive

array_walk

usort

uasort

uksort</p>
<h2>Задание 1. (array_filter)</h2>
<p>Есть массив натуральных чисел. Создать массив из четных чисел этой последовательности. Вывести массив на экран. Если таких чисел нет, то вывести сообщение об этом факте.</p>
<p>array = [1, 2, 3, 4, 5, 6]</p>
<?php
$array = [1,2,3,4,5,6];
$result= array_filter($array, function($n) {
    return $n % 2 === 0;
});

if (empty($result)) {/* empty()  — это встроенная функция в PHP, которая проверяет, считается ли переменная «пустой».Она возвращает true и делает ее такой если оно явлеется 0-null-"" */
    echo 'Чётных чисел нет';
} else {
    echo implode(', ',$result);
}
?> 
<h2>Задание 2  (array_map)</h2>
<p>Дан массив целых чисел. Вывести на экран массив кубов этих чисел.</p>
<p>array=[ 1, 2, 3, 4, 5, 6, 7 ]</p>
<?php
$array=[1,2,3,4,5,6,7];
$res=array_map(function($ar){
    return $ar**3;
},$array);
echo implode(', ',$res);
?>
<h2>Задание 3. (array_reduce)</h2>
<p>Дан массив чисел. Найти его среднее арифметическое и среднее геометрическое.</p>
<p>array = [ 1, 2, 3, 4, 5, 6 ]</p>
<?php
$array = [1, 2, 3, 4, 5, 6];
$sum = array_reduce( $array, function ($carry, $item) {
        return $carry + $item;
    },
    0
); 
$product = array_reduce( $array, function ($carry, $item) {
        return $carry * $item;
    },
    1 /* Начальное значения для умножения */
); 
$total=count($array);
$res1=$product  ** (1/$total);
$res=$sum/$total;
echo "Cреднее арифметическое : " . $res . "<br>";
echo "Cреднее геометрическое : " . $res1;
?><h2>Задание 4</h2>
<p> Дан массив с данными студентов:

$students = [

[ 'name' => 'Вася',

'birth' => 2005,

'height'=> 175,

],

...

]

Найти в массиве студентов выше 170 см, вывести их число и список их имен.</p>
<?php
$students = [
 'name' => 'Вася',
'birth' => 2005,
'height'=> 175,
];
$height=$students['height']


?><h2>Задание 5.</h2>
<p>Дан массив действительных чисел. Подсчитать сколько в нем отрицательных, положительных и нулевых элементов.</p>