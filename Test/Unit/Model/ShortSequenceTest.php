<?php

namespace Chefsdeal\ShortOrderNumber\Test\Unit\Model;

use Chefsdeal\ShortOrderNumber\Model\Config;
use Chefsdeal\ShortOrderNumber\Model\ShortSequence;
use Magento\Framework\DB\Sequence\SequenceInterface;
use PHPUnit\Framework\TestCase;

class ShortSequenceTest extends TestCase
{
    private function createSequence($rawValue, $offset = 99500000)
    {
        $inner = $this->getMockBuilder(SequenceInterface::class)->getMock();
        $inner->method('getNextValue')->willReturn($rawValue);
        $inner->method('getCurrentValue')->willReturn($rawValue);

        $config = $this->getMockBuilder(Config::class)
            ->disableOriginalConstructor()
            ->getMock();
        $config->method('getOffset')->willReturn($offset);

        return new ShortSequence($inner, $config, 1);
    }

    public function testSubtractsOffsetFromLongSequenceValue()
    {
        $sequence = $this->createSequence('100056789');

        $this->assertEquals('556789', $sequence->getNextValue());
        $this->assertEquals('556789', $sequence->getCurrentValue());
    }

    public function testKeepsValuesBelowTheLongNumberThreshold()
    {
        $sequence = $this->createSequence('9952');

        $this->assertEquals('9952', $sequence->getNextValue());
    }

    public function testKeepsZeroPaddedLegacyValues()
    {
        $sequence = $this->createSequence('000000007');

        $this->assertEquals('000000007', $sequence->getNextValue());
    }

    public function testKeepsValueWhenOffsetIsNotConfigured()
    {
        $sequence = $this->createSequence('100056789', 0);

        $this->assertEquals('100056789', $sequence->getNextValue());
    }

    public function testKeepsValueWhenOffsetWouldNotLeaveAPositiveNumber()
    {
        $sequence = $this->createSequence('100056789', 100056789);

        $this->assertEquals('100056789', $sequence->getNextValue());
    }

    public function testKeepsNonNumericValue()
    {
        $sequence = $this->createSequence('K2506120001');

        $this->assertEquals('K2506120001', $sequence->getNextValue());
    }
}
