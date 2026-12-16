<?php
function testNestedArrayDestructuringEmptySlot()
{
    [$a, [$b, , $c]] = ["a", ["b", "x", "c"]];
    var_dump($b, $c);
}
