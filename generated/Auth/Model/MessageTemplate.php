<?php

namespace AntiPatternInc\Saasus\Sdk\Auth\Model;

class MessageTemplate extends \ArrayObject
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
     * Title
     *
     * @var string|null
     */
    protected $subject;
    /**
     * Message
     *
     * @var string|null
     */
    protected $message;
    /**
    * HTML message
    Only available for the user invitation email (invite_tenant_user).
    If set, the email is sent with both the message and the HTML message. The message is also required when the HTML message is set.
    
    *
    * @var string|null
    */
    protected $htmlMessage;
    /**
     * Title
     *
     * @return string|null
     */
    public function getSubject() : ?string
    {
        return $this->subject;
    }
    /**
     * Title
     *
     * @param string|null $subject
     *
     * @return self
     */
    public function setSubject(?string $subject) : self
    {
        $this->initialized['subject'] = true;
        $this->subject = $subject;
        return $this;
    }
    /**
     * Message
     *
     * @return string|null
     */
    public function getMessage() : ?string
    {
        return $this->message;
    }
    /**
     * Message
     *
     * @param string|null $message
     *
     * @return self
     */
    public function setMessage(?string $message) : self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
    * HTML message
    Only available for the user invitation email (invite_tenant_user).
    If set, the email is sent with both the message and the HTML message. The message is also required when the HTML message is set.
    
    *
    * @return string|null
    */
    public function getHtmlMessage() : ?string
    {
        return $this->htmlMessage;
    }
    /**
    * HTML message
    Only available for the user invitation email (invite_tenant_user).
    If set, the email is sent with both the message and the HTML message. The message is also required when the HTML message is set.
    
    *
    * @param string|null $htmlMessage
    *
    * @return self
    */
    public function setHtmlMessage(?string $htmlMessage) : self
    {
        $this->initialized['htmlMessage'] = true;
        $this->htmlMessage = $htmlMessage;
        return $this;
    }
}