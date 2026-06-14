<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

/**
 * Services represent things that a business offers to clients. Services are added to projects
 * to to allow tracking of time entries by type of work.
 *
 * Services keep track of details such as hourly rate. See `ServiceRate` for adding a rate to a
 * service.
 *
 * Services automatically get converted to tasks for inclusion on invoices.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/services
 */
class Service
{
    /**
     * @var int The unique identifier of this service.
     */
    public ?int $id;

    /**
     * @var int The unique id for business.
     */
    public ?int $businessId;


    /**
     * @var string The descriptive name of service.
     */
    public ?string $name;

    /**
     * @var bool Whether the service is billable to clients or not.
     */
    public ?bool $billable;

    /**
     * @var int The visibility state: active, deleted, or archived
     *
     * See [FreshBooks API - Active and Deleted Objects](https://www.freshbooks.com/api/active_deleted)
     */
    public ?int $visState;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->businessId = $data['business_id'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->billable = $data['billable'] ?? null;
        $this->visState = $data['vis_state'] ?? null;
    }
}
