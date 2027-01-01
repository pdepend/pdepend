<?php
function testNestedArrayDestructuringWithEmptySlotInClosureInArray()
{
    return [
        function ($x) {
            [[$a, , $b]] = $x;

            return $a + $b;
        },
    ];
}
