<?php

namespace AntiPatternInc\Saasus\Sdk\Pricing\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use AntiPatternInc\Saasus\Sdk\Pricing\Runtime\Normalizer\CheckArray;
use AntiPatternInc\Saasus\Sdk\Pricing\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\HttpKernel\Kernel;
if (!class_exists(Kernel::class) or (Kernel::MAJOR_VERSION >= 7 or Kernel::MAJOR_VERSION === 6 and Kernel::MINOR_VERSION === 4)) {
    class PricingPlanNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []) : bool
        {
            return $type === \AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []) : bool
        {
            return is_object($data) && get_class($data) === AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []) : mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('id', $data) && $data['id'] !== null) {
                $object->setId($data['id']);
                unset($data['id']);
            }
            elseif (\array_key_exists('id', $data) && $data['id'] === null) {
                $object->setId(null);
            }
            if (\array_key_exists('name', $data) && $data['name'] !== null) {
                $object->setName($data['name']);
                unset($data['name']);
            }
            elseif (\array_key_exists('name', $data) && $data['name'] === null) {
                $object->setName(null);
            }
            if (\array_key_exists('display_name', $data) && $data['display_name'] !== null) {
                $object->setDisplayName($data['display_name']);
                unset($data['display_name']);
            }
            elseif (\array_key_exists('display_name', $data) && $data['display_name'] === null) {
                $object->setDisplayName(null);
            }
            if (\array_key_exists('description', $data) && $data['description'] !== null) {
                $object->setDescription($data['description']);
                unset($data['description']);
            }
            elseif (\array_key_exists('description', $data) && $data['description'] === null) {
                $object->setDescription(null);
            }
            if (\array_key_exists('used', $data) && $data['used'] !== null) {
                $object->setUsed($data['used']);
                unset($data['used']);
            }
            elseif (\array_key_exists('used', $data) && $data['used'] === null) {
                $object->setUsed(null);
            }
            if (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] !== null) {
                $values = [];
                foreach ($data['metering_unit_limits'] as $value) {
                    $values[] = $this->denormalizer->denormalize($value, \AntiPatternInc\Saasus\Sdk\Pricing\Model\MeteringUnitLimit::class, 'json', $context);
                }
                $object->setMeteringUnitLimits($values);
                unset($data['metering_unit_limits']);
            }
            elseif (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] === null) {
                $object->setMeteringUnitLimits(null);
            }
            if (\array_key_exists('pricing_menus', $data) && $data['pricing_menus'] !== null) {
                $values_1 = [];
                foreach ($data['pricing_menus'] as $value_1) {
                    $values_2 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                    foreach ($value_1 as $key => $value_2) {
                        $values_2[$key] = $value_2;
                    }
                    $values_1[] = $values_2;
                }
                $object->setPricingMenus($values_1);
                unset($data['pricing_menus']);
            }
            elseif (\array_key_exists('pricing_menus', $data) && $data['pricing_menus'] === null) {
                $object->setPricingMenus(null);
            }
            foreach ($data as $key_1 => $value_3) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $object[$key_1] = $value_3;
                }
            }
            return $object;
        }
        public function normalize(mixed $object, string $format = null, array $context = []) : array|string|int|float|bool|\ArrayObject|null
        {
            $data = [];
            $data['id'] = $object->getId();
            $data['name'] = $object->getName();
            $data['display_name'] = $object->getDisplayName();
            $data['description'] = $object->getDescription();
            $data['used'] = $object->getUsed();
            $values = [];
            foreach ($object->getMeteringUnitLimits() as $value) {
                $values[] = $this->normalizer->normalize($value, 'json', $context);
            }
            $data['metering_unit_limits'] = $values;
            $values_1 = [];
            foreach ($object->getPricingMenus() as $value_1) {
                $values_2 = [];
                foreach ($value_1 as $key => $value_2) {
                    $values_2[$key] = $value_2;
                }
                $values_1[] = $values_2;
            }
            $data['pricing_menus'] = $values_1;
            foreach ($object as $key_1 => $value_3) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $data[$key_1] = $value_3;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null) : array
        {
            return [\AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan::class => false];
        }
    }
} else {
    class PricingPlanNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []) : bool
        {
            return $type === \AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []) : bool
        {
            return is_object($data) && get_class($data) === AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan::class;
        }
        /**
         * @return mixed
         */
        public function denormalize($data, $type, $format = null, array $context = [])
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('id', $data) && $data['id'] !== null) {
                $object->setId($data['id']);
                unset($data['id']);
            }
            elseif (\array_key_exists('id', $data) && $data['id'] === null) {
                $object->setId(null);
            }
            if (\array_key_exists('name', $data) && $data['name'] !== null) {
                $object->setName($data['name']);
                unset($data['name']);
            }
            elseif (\array_key_exists('name', $data) && $data['name'] === null) {
                $object->setName(null);
            }
            if (\array_key_exists('display_name', $data) && $data['display_name'] !== null) {
                $object->setDisplayName($data['display_name']);
                unset($data['display_name']);
            }
            elseif (\array_key_exists('display_name', $data) && $data['display_name'] === null) {
                $object->setDisplayName(null);
            }
            if (\array_key_exists('description', $data) && $data['description'] !== null) {
                $object->setDescription($data['description']);
                unset($data['description']);
            }
            elseif (\array_key_exists('description', $data) && $data['description'] === null) {
                $object->setDescription(null);
            }
            if (\array_key_exists('used', $data) && $data['used'] !== null) {
                $object->setUsed($data['used']);
                unset($data['used']);
            }
            elseif (\array_key_exists('used', $data) && $data['used'] === null) {
                $object->setUsed(null);
            }
            if (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] !== null) {
                $values = [];
                foreach ($data['metering_unit_limits'] as $value) {
                    $values[] = $this->denormalizer->denormalize($value, \AntiPatternInc\Saasus\Sdk\Pricing\Model\MeteringUnitLimit::class, 'json', $context);
                }
                $object->setMeteringUnitLimits($values);
                unset($data['metering_unit_limits']);
            }
            elseif (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] === null) {
                $object->setMeteringUnitLimits(null);
            }
            if (\array_key_exists('pricing_menus', $data) && $data['pricing_menus'] !== null) {
                $values_1 = [];
                foreach ($data['pricing_menus'] as $value_1) {
                    $values_2 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                    foreach ($value_1 as $key => $value_2) {
                        $values_2[$key] = $value_2;
                    }
                    $values_1[] = $values_2;
                }
                $object->setPricingMenus($values_1);
                unset($data['pricing_menus']);
            }
            elseif (\array_key_exists('pricing_menus', $data) && $data['pricing_menus'] === null) {
                $object->setPricingMenus(null);
            }
            foreach ($data as $key_1 => $value_3) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $object[$key_1] = $value_3;
                }
            }
            return $object;
        }
        /**
         * @return array|string|int|float|bool|\ArrayObject|null
         */
        public function normalize($object, $format = null, array $context = [])
        {
            $data = [];
            $data['id'] = $object->getId();
            $data['name'] = $object->getName();
            $data['display_name'] = $object->getDisplayName();
            $data['description'] = $object->getDescription();
            $data['used'] = $object->getUsed();
            $values = [];
            foreach ($object->getMeteringUnitLimits() as $value) {
                $values[] = $this->normalizer->normalize($value, 'json', $context);
            }
            $data['metering_unit_limits'] = $values;
            $values_1 = [];
            foreach ($object->getPricingMenus() as $value_1) {
                $values_2 = [];
                foreach ($value_1 as $key => $value_2) {
                    $values_2[$key] = $value_2;
                }
                $values_1[] = $values_2;
            }
            $data['pricing_menus'] = $values_1;
            foreach ($object as $key_1 => $value_3) {
                if (preg_match('/.*/', (string) $key_1)) {
                    $data[$key_1] = $value_3;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null) : array
        {
            return [\AntiPatternInc\Saasus\Sdk\Pricing\Model\PricingPlan::class => false];
        }
    }
}