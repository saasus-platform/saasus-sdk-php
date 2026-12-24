<?php

namespace AntiPatternInc\Saasus\Sdk\Auth\Model;

class PkceSettings extends \ArrayObject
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
     * Whether PKCE is required at hosted login entry. Required when updating PKCE settings; defaults to false for unconfigured environments.
     *
     * @var bool|null
     */
    protected $pkceRequired;
    /**
     * HTTP(S) URL where the application starts PKCE. Required when updating PKCE settings. An empty string uses callback_url.
     *
     * @var string|null
     */
    protected $pkceStartUrl;
    /**
     * Whether PKCE is required at hosted login entry. Required when updating PKCE settings; defaults to false for unconfigured environments.
     *
     * @return bool|null
     */
    public function getPkceRequired() : ?bool
    {
        return $this->pkceRequired;
    }
    /**
     * Whether PKCE is required at hosted login entry. Required when updating PKCE settings; defaults to false for unconfigured environments.
     *
     * @param bool|null $pkceRequired
     *
     * @return self
     */
    public function setPkceRequired(?bool $pkceRequired) : self
    {
        $this->initialized['pkceRequired'] = true;
        $this->pkceRequired = $pkceRequired;
        return $this;
    }
    /**
     * HTTP(S) URL where the application starts PKCE. Required when updating PKCE settings. An empty string uses callback_url.
     *
     * @return string|null
     */
    public function getPkceStartUrl() : ?string
    {
        return $this->pkceStartUrl;
    }
    /**
     * HTTP(S) URL where the application starts PKCE. Required when updating PKCE settings. An empty string uses callback_url.
     *
     * @param string|null $pkceStartUrl
     *
     * @return self
     */
    public function setPkceStartUrl(?string $pkceStartUrl) : self
    {
        $this->initialized['pkceStartUrl'] = true;
        $this->pkceStartUrl = $pkceStartUrl;
        return $this;
    }
}