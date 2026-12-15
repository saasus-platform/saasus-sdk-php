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
    class SavePricingPlanParamNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []) : bool
        {
            return $type === \AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []) : bool
        {
            return is_object($data) && get_class($data) === AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []) : mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam();
            if (null === $data || false === \is_array($data)) {
                return $object;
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
            if (\array_key_exists('menu_ids', $data) && $data['menu_ids'] !== null) {
                $values = [];
                foreach ($data['menu_ids'] as $value) {
                    $values[] = $value;
                }
                $object->setMenuIds($values);
                unset($data['menu_ids']);
            }
            elseif (\array_key_exists('menu_ids', $data) && $data['menu_ids'] === null) {
                $object->setMenuIds(null);
            }
            if (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] !== null) {
                $values_1 = [];
                foreach ($data['metering_unit_limits'] as $value_1) {
                    $values_1[] = $this->denormalizer->denormalize($value_1, \AntiPatternInc\Saasus\Sdk\Pricing\Model\MeteringUnitLimit::class, 'json', $context);
                }
                $object->setMeteringUnitLimits($values_1);
                unset($data['metering_unit_limits']);
            }
            elseif (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] === null) {
                $object->setMeteringUnitLimits(null);
            }
            foreach ($data as $key => $value_2) {
                if (preg_match('/.*/', (string) $key)) {
                    $object[$key] = $value_2;
                }
            }
            return $object;
        }
        public function normalize(mixed $object, string $format = null, array $context = []) : array|string|int|float|bool|\ArrayObject|null
        {
            $data = [];
            $data['name'] = $object->getName();
            $data['display_name'] = $object->getDisplayName();
            $data['description'] = $object->getDescription();
            $values = [];
            foreach ($object->getMenuIds() as $value) {
                $values[] = $value;
            }
            $data['menu_ids'] = $values;
            if ($object->isInitialized('meteringUnitLimits') && null !== $object->getMeteringUnitLimits()) {
                $values_1 = [];
                foreach ($object->getMeteringUnitLimits() as $value_1) {
                    $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
                }
                $data['metering_unit_limits'] = $values_1;
            }
            foreach ($object as $key => $value_2) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value_2;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null) : array
        {
            return [\AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam::class => false];
        }
    }
} else {
    class SavePricingPlanParamNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []) : bool
        {
            return $type === \AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []) : bool
        {
            return is_object($data) && get_class($data) === AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam::class;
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
            $object = new \AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam();
            if (null === $data || false === \is_array($data)) {
                return $object;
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
            if (\array_key_exists('menu_ids', $data) && $data['menu_ids'] !== null) {
                $values = [];
                foreach ($data['menu_ids'] as $value) {
                    $values[] = $value;
                }
                $object->setMenuIds($values);
                unset($data['menu_ids']);
            }
            elseif (\array_key_exists('menu_ids', $data) && $data['menu_ids'] === null) {
                $object->setMenuIds(null);
            }
            if (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] !== null) {
                $values_1 = [];
                foreach ($data['metering_unit_limits'] as $value_1) {
                    $values_1[] = $this->denormalizer->denormalize($value_1, \AntiPatternInc\Saasus\Sdk\Pricing\Model\MeteringUnitLimit::class, 'json', $context);
                }
                $object->setMeteringUnitLimits($values_1);
                unset($data['metering_unit_limits']);
            }
            elseif (\array_key_exists('metering_unit_limits', $data) && $data['metering_unit_limits'] === null) {
                $object->setMeteringUnitLimits(null);
            }
            foreach ($data as $key => $value_2) {
                if (preg_match('/.*/', (string) $key)) {
                    $object[$key] = $value_2;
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
            $data['name'] = $object->getName();
            $data['display_name'] = $object->getDisplayName();
            $data['description'] = $object->getDescription();
            $values = [];
            foreach ($object->getMenuIds() as $value) {
                $values[] = $value;
            }
            $data['menu_ids'] = $values;
            if ($object->isInitialized('meteringUnitLimits') && null !== $object->getMeteringUnitLimits()) {
                $values_1 = [];
                foreach ($object->getMeteringUnitLimits() as $value_1) {
                    $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
                }
                $data['metering_unit_limits'] = $values_1;
            }
            foreach ($object as $key => $value_2) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value_2;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null) : array
        {
            return [\AntiPatternInc\Saasus\Sdk\Pricing\Model\SavePricingPlanParam::class => false];
        }
    }
}