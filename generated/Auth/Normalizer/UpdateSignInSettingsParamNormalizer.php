<?php

namespace AntiPatternInc\Saasus\Sdk\Auth\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use AntiPatternInc\Saasus\Sdk\Auth\Runtime\Normalizer\CheckArray;
use AntiPatternInc\Saasus\Sdk\Auth\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\HttpKernel\Kernel;
if (!class_exists(Kernel::class) or (Kernel::MAJOR_VERSION >= 7 or Kernel::MAJOR_VERSION === 6 and Kernel::MINOR_VERSION === 4)) {
    class UpdateSignInSettingsParamNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization(mixed $data, string $type, string $format = null, array $context = []) : bool
        {
            return $type === \AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []) : bool
        {
            return is_object($data) && get_class($data) === AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam::class;
        }
        public function denormalize(mixed $data, string $type, string $format = null, array $context = []) : mixed
        {
            if (isset($data['$ref'])) {
                return new Reference($data['$ref'], $context['document-origin']);
            }
            if (isset($data['$recursiveRef'])) {
                return new Reference($data['$recursiveRef'], $context['document-origin']);
            }
            $object = new \AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('pkce_settings', $data) && $data['pkce_settings'] !== null) {
                $object->setPkceSettings($this->denormalizer->denormalize($data['pkce_settings'], \AntiPatternInc\Saasus\Sdk\Auth\Model\PkceSettings::class, 'json', $context));
                unset($data['pkce_settings']);
            }
            elseif (\array_key_exists('pkce_settings', $data) && $data['pkce_settings'] === null) {
                $object->setPkceSettings(null);
            }
            if (\array_key_exists('password_policy', $data) && $data['password_policy'] !== null) {
                $object->setPasswordPolicy($this->denormalizer->denormalize($data['password_policy'], \AntiPatternInc\Saasus\Sdk\Auth\Model\PasswordPolicy::class, 'json', $context));
                unset($data['password_policy']);
            }
            elseif (\array_key_exists('password_policy', $data) && $data['password_policy'] === null) {
                $object->setPasswordPolicy(null);
            }
            if (\array_key_exists('device_configuration', $data) && $data['device_configuration'] !== null) {
                $object->setDeviceConfiguration($this->denormalizer->denormalize($data['device_configuration'], \AntiPatternInc\Saasus\Sdk\Auth\Model\DeviceConfiguration::class, 'json', $context));
                unset($data['device_configuration']);
            }
            elseif (\array_key_exists('device_configuration', $data) && $data['device_configuration'] === null) {
                $object->setDeviceConfiguration(null);
            }
            if (\array_key_exists('mfa_configuration', $data) && $data['mfa_configuration'] !== null) {
                $object->setMfaConfiguration($this->denormalizer->denormalize($data['mfa_configuration'], \AntiPatternInc\Saasus\Sdk\Auth\Model\MfaConfiguration::class, 'json', $context));
                unset($data['mfa_configuration']);
            }
            elseif (\array_key_exists('mfa_configuration', $data) && $data['mfa_configuration'] === null) {
                $object->setMfaConfiguration(null);
            }
            if (\array_key_exists('recaptcha_props', $data) && $data['recaptcha_props'] !== null) {
                $object->setRecaptchaProps($this->denormalizer->denormalize($data['recaptcha_props'], \AntiPatternInc\Saasus\Sdk\Auth\Model\RecaptchaProps::class, 'json', $context));
                unset($data['recaptcha_props']);
            }
            elseif (\array_key_exists('recaptcha_props', $data) && $data['recaptcha_props'] === null) {
                $object->setRecaptchaProps(null);
            }
            if (\array_key_exists('account_verification', $data) && $data['account_verification'] !== null) {
                $object->setAccountVerification($this->denormalizer->denormalize($data['account_verification'], \AntiPatternInc\Saasus\Sdk\Auth\Model\AccountVerification::class, 'json', $context));
                unset($data['account_verification']);
            }
            elseif (\array_key_exists('account_verification', $data) && $data['account_verification'] === null) {
                $object->setAccountVerification(null);
            }
            if (\array_key_exists('self_regist', $data) && $data['self_regist'] !== null) {
                $object->setSelfRegist($this->denormalizer->denormalize($data['self_regist'], \AntiPatternInc\Saasus\Sdk\Auth\Model\SelfRegist::class, 'json', $context));
                unset($data['self_regist']);
            }
            elseif (\array_key_exists('self_regist', $data) && $data['self_regist'] === null) {
                $object->setSelfRegist(null);
            }
            if (\array_key_exists('refresh_token_validity', $data) && $data['refresh_token_validity'] !== null) {
                $object->setRefreshTokenValidity($this->denormalizer->denormalize($data['refresh_token_validity'], \AntiPatternInc\Saasus\Sdk\Auth\Model\RefreshTokenValidity::class, 'json', $context));
                unset($data['refresh_token_validity']);
            }
            elseif (\array_key_exists('refresh_token_validity', $data) && $data['refresh_token_validity'] === null) {
                $object->setRefreshTokenValidity(null);
            }
            foreach ($data as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $object[$key] = $value;
                }
            }
            return $object;
        }
        public function normalize(mixed $object, string $format = null, array $context = []) : array|string|int|float|bool|\ArrayObject|null
        {
            $data = [];
            if ($object->isInitialized('pkceSettings') && null !== $object->getPkceSettings()) {
                $data['pkce_settings'] = $this->normalizer->normalize($object->getPkceSettings(), 'json', $context);
            }
            if ($object->isInitialized('passwordPolicy') && null !== $object->getPasswordPolicy()) {
                $data['password_policy'] = $this->normalizer->normalize($object->getPasswordPolicy(), 'json', $context);
            }
            if ($object->isInitialized('deviceConfiguration') && null !== $object->getDeviceConfiguration()) {
                $data['device_configuration'] = $this->normalizer->normalize($object->getDeviceConfiguration(), 'json', $context);
            }
            if ($object->isInitialized('mfaConfiguration') && null !== $object->getMfaConfiguration()) {
                $data['mfa_configuration'] = $this->normalizer->normalize($object->getMfaConfiguration(), 'json', $context);
            }
            if ($object->isInitialized('recaptchaProps') && null !== $object->getRecaptchaProps()) {
                $data['recaptcha_props'] = $this->normalizer->normalize($object->getRecaptchaProps(), 'json', $context);
            }
            if ($object->isInitialized('accountVerification') && null !== $object->getAccountVerification()) {
                $data['account_verification'] = $this->normalizer->normalize($object->getAccountVerification(), 'json', $context);
            }
            if ($object->isInitialized('selfRegist') && null !== $object->getSelfRegist()) {
                $data['self_regist'] = $this->normalizer->normalize($object->getSelfRegist(), 'json', $context);
            }
            if ($object->isInitialized('refreshTokenValidity') && null !== $object->getRefreshTokenValidity()) {
                $data['refresh_token_validity'] = $this->normalizer->normalize($object->getRefreshTokenValidity(), 'json', $context);
            }
            foreach ($object as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null) : array
        {
            return [\AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam::class => false];
        }
    }
} else {
    class UpdateSignInSettingsParamNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
    {
        use DenormalizerAwareTrait;
        use NormalizerAwareTrait;
        use CheckArray;
        use ValidatorTrait;
        public function supportsDenormalization($data, $type, string $format = null, array $context = []) : bool
        {
            return $type === \AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam::class;
        }
        public function supportsNormalization(mixed $data, string $format = null, array $context = []) : bool
        {
            return is_object($data) && get_class($data) === AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam::class;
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
            $object = new \AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam();
            if (null === $data || false === \is_array($data)) {
                return $object;
            }
            if (\array_key_exists('pkce_settings', $data) && $data['pkce_settings'] !== null) {
                $object->setPkceSettings($this->denormalizer->denormalize($data['pkce_settings'], \AntiPatternInc\Saasus\Sdk\Auth\Model\PkceSettings::class, 'json', $context));
                unset($data['pkce_settings']);
            }
            elseif (\array_key_exists('pkce_settings', $data) && $data['pkce_settings'] === null) {
                $object->setPkceSettings(null);
            }
            if (\array_key_exists('password_policy', $data) && $data['password_policy'] !== null) {
                $object->setPasswordPolicy($this->denormalizer->denormalize($data['password_policy'], \AntiPatternInc\Saasus\Sdk\Auth\Model\PasswordPolicy::class, 'json', $context));
                unset($data['password_policy']);
            }
            elseif (\array_key_exists('password_policy', $data) && $data['password_policy'] === null) {
                $object->setPasswordPolicy(null);
            }
            if (\array_key_exists('device_configuration', $data) && $data['device_configuration'] !== null) {
                $object->setDeviceConfiguration($this->denormalizer->denormalize($data['device_configuration'], \AntiPatternInc\Saasus\Sdk\Auth\Model\DeviceConfiguration::class, 'json', $context));
                unset($data['device_configuration']);
            }
            elseif (\array_key_exists('device_configuration', $data) && $data['device_configuration'] === null) {
                $object->setDeviceConfiguration(null);
            }
            if (\array_key_exists('mfa_configuration', $data) && $data['mfa_configuration'] !== null) {
                $object->setMfaConfiguration($this->denormalizer->denormalize($data['mfa_configuration'], \AntiPatternInc\Saasus\Sdk\Auth\Model\MfaConfiguration::class, 'json', $context));
                unset($data['mfa_configuration']);
            }
            elseif (\array_key_exists('mfa_configuration', $data) && $data['mfa_configuration'] === null) {
                $object->setMfaConfiguration(null);
            }
            if (\array_key_exists('recaptcha_props', $data) && $data['recaptcha_props'] !== null) {
                $object->setRecaptchaProps($this->denormalizer->denormalize($data['recaptcha_props'], \AntiPatternInc\Saasus\Sdk\Auth\Model\RecaptchaProps::class, 'json', $context));
                unset($data['recaptcha_props']);
            }
            elseif (\array_key_exists('recaptcha_props', $data) && $data['recaptcha_props'] === null) {
                $object->setRecaptchaProps(null);
            }
            if (\array_key_exists('account_verification', $data) && $data['account_verification'] !== null) {
                $object->setAccountVerification($this->denormalizer->denormalize($data['account_verification'], \AntiPatternInc\Saasus\Sdk\Auth\Model\AccountVerification::class, 'json', $context));
                unset($data['account_verification']);
            }
            elseif (\array_key_exists('account_verification', $data) && $data['account_verification'] === null) {
                $object->setAccountVerification(null);
            }
            if (\array_key_exists('self_regist', $data) && $data['self_regist'] !== null) {
                $object->setSelfRegist($this->denormalizer->denormalize($data['self_regist'], \AntiPatternInc\Saasus\Sdk\Auth\Model\SelfRegist::class, 'json', $context));
                unset($data['self_regist']);
            }
            elseif (\array_key_exists('self_regist', $data) && $data['self_regist'] === null) {
                $object->setSelfRegist(null);
            }
            if (\array_key_exists('refresh_token_validity', $data) && $data['refresh_token_validity'] !== null) {
                $object->setRefreshTokenValidity($this->denormalizer->denormalize($data['refresh_token_validity'], \AntiPatternInc\Saasus\Sdk\Auth\Model\RefreshTokenValidity::class, 'json', $context));
                unset($data['refresh_token_validity']);
            }
            elseif (\array_key_exists('refresh_token_validity', $data) && $data['refresh_token_validity'] === null) {
                $object->setRefreshTokenValidity(null);
            }
            foreach ($data as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $object[$key] = $value;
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
            if ($object->isInitialized('pkceSettings') && null !== $object->getPkceSettings()) {
                $data['pkce_settings'] = $this->normalizer->normalize($object->getPkceSettings(), 'json', $context);
            }
            if ($object->isInitialized('passwordPolicy') && null !== $object->getPasswordPolicy()) {
                $data['password_policy'] = $this->normalizer->normalize($object->getPasswordPolicy(), 'json', $context);
            }
            if ($object->isInitialized('deviceConfiguration') && null !== $object->getDeviceConfiguration()) {
                $data['device_configuration'] = $this->normalizer->normalize($object->getDeviceConfiguration(), 'json', $context);
            }
            if ($object->isInitialized('mfaConfiguration') && null !== $object->getMfaConfiguration()) {
                $data['mfa_configuration'] = $this->normalizer->normalize($object->getMfaConfiguration(), 'json', $context);
            }
            if ($object->isInitialized('recaptchaProps') && null !== $object->getRecaptchaProps()) {
                $data['recaptcha_props'] = $this->normalizer->normalize($object->getRecaptchaProps(), 'json', $context);
            }
            if ($object->isInitialized('accountVerification') && null !== $object->getAccountVerification()) {
                $data['account_verification'] = $this->normalizer->normalize($object->getAccountVerification(), 'json', $context);
            }
            if ($object->isInitialized('selfRegist') && null !== $object->getSelfRegist()) {
                $data['self_regist'] = $this->normalizer->normalize($object->getSelfRegist(), 'json', $context);
            }
            if ($object->isInitialized('refreshTokenValidity') && null !== $object->getRefreshTokenValidity()) {
                $data['refresh_token_validity'] = $this->normalizer->normalize($object->getRefreshTokenValidity(), 'json', $context);
            }
            foreach ($object as $key => $value) {
                if (preg_match('/.*/', (string) $key)) {
                    $data[$key] = $value;
                }
            }
            return $data;
        }
        public function getSupportedTypes(?string $format = null) : array
        {
            return [\AntiPatternInc\Saasus\Sdk\Auth\Model\UpdateSignInSettingsParam::class => false];
        }
    }
}