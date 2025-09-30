<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require dirname(__DIR__) . "/lib/functions.php";

final class functionsTest extends TestCase
{
    public function testAddPostiveInteger() :void
    {
            $this->assertSame(5, addIntegers(2,3) );
    }

    public function testAddNegativeInteger() :void
    {
            $this->assertSame(-5, addIntegers(-2,-3) );
    }
    public function testAddZeroToInteger() :void
    {
            $this->assertSame(3, addIntegers(3,0) );
    }

    public function testAddPositiveAndNegativeInteger() :void
    {
            $this->assertSame(-5, addIntegers(2,-3) );
    }
    public function testAddingIsCommutative() :void
    {
            $this->assertSame(addIntegers(3,2) , addIntegers(2,3) );
    }



}
