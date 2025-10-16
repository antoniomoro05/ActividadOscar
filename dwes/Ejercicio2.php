<?php
function fizzBuzz($numero) {
    if ($numero % 3 === 0 && $numero % 5 === 0) 
        {
        return "FizzBuzz";
        
    } elseif ($numero % 3 === 0) 
    {
        return "Fizz";
    } elseif ($numero % 5 === 0)
    {
        return "Buzz";
    } else 
    {
        return $numero;
    }
}


echo fizzBuzz(15); 
echo fizzBuzz(9);  
echo fizzBuzz(10); 
echo fizzBuzz(7);  
?>
