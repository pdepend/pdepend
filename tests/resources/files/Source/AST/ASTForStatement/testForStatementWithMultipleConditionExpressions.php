<?php
function testForStatementWithMultipleConditionExpressions()
{
    for ($i = 0; $i < 10, $i < $j; ++$i) {
    }
}
