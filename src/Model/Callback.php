<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

use DateTimeImmutable;
use amcintosh\FreshBooks\Model\DataModel;
use amcintosh\FreshBooks\Util;

/**
 * Webhook callback subscription model.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/webhooks
 */
class Callback implements DataModel
{
    public const RESPONSE_FIELD = 'callback';

    /**
     * @var int Get the unique identifier of this callback within this business.
     */
    public ?int $callbackId;

    /**
     * @var string The event to register the webhook callback for (eg. `invoice.create`).
     */
    public ?string $event;

    /**
     * @var DateTimeImmutable The time of last modification.
     */
    public ?DateTimeImmutable $updatedAt;

    /**
     * @var string The URI to send the webhook callback to.
     */
    public ?string $uri;

    /**
     * @var bool Whether the callback has been verified against the URI.
     */
    public ?bool $verified;

    public function __construct(array $data = [])
    {
        $this->callbackId = $data['callbackid'] ?? null;
        $this->event = $data['event'] ?? null;
        $this->updatedAt = isset($data['updated_at']) ? new DateTimeImmutable($data['updated_at']) : null;
        if (isset($data['updated_at'])) {
            $this->updatedAt = Util::getProjectDateTimeFromISO($data['updated_at']);
        }
        $this->uri = $data['uri'] ?? null;
        $this->verified = $data['verified'] ?? null;
    }

    /**
     * Get the data as an array to POST or PUT to FreshBooks, removing any read-only fields.
     *
     * @return array
     */
    public function getContent(): array
    {
        $data = array();
        Util::convertContent($data, 'event', $this->event);
        Util::convertContent($data, 'uri', $this->uri);
        return $data;
    }
}
