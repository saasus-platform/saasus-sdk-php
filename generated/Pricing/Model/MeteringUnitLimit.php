<?php

namespace AntiPatternInc\Saasus\Sdk\Pricing\Model;

class MeteringUnitLimit extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property) : bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * Name of an existing metering unit
     *
     * @var string|null
     */
    protected $meteringUnitName;
    /**
     * Usage limit for the metering unit
     *
     * @var int|null
     */
    protected $upperCount;
    /**
     * Name of an existing metering unit
     *
     * @return string|null
     */
    public function getMeteringUnitName() : ?string
    {
        return $this->meteringUnitName;
    }
    /**
     * Name of an existing metering unit
     *
     * @param string|null $meteringUnitName
     *
     * @return self
     */
    public function setMeteringUnitName(?string $meteringUnitName) : self
    {
        $this->initialized['meteringUnitName'] = true;
        $this->meteringUnitName = $meteringUnitName;
        return $this;
    }
    /**
     * Usage limit for the metering unit
     *
     * @return int|null
     */
    public function getUpperCount() : ?int
    {
        return $this->upperCount;
    }
    /**
     * Usage limit for the metering unit
     *
     * @param int|null $upperCount
     *
     * @return self
     */
    public function setUpperCount(?int $upperCount) : self
    {
        $this->initialized['upperCount'] = true;
        $this->upperCount = $upperCount;
        return $this;
    }
}