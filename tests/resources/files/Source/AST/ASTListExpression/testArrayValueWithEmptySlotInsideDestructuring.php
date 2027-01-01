<?php
function testArrayValueWithEmptySlotInsideDestructuring()
{
    [$map[key([1, , 2])], $b] = $x;
}
