<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

/**
 * Member of a project.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/project
 */
class ProjectGroupMember
{
    /**
     * @var int The unique identifier of this group member within this business.
     */
    public ?int $id;

    public ?bool $active;

    public ?string $company;

    public ?string $email;

    public ?string $firstName;

    public ?int $identityId;

    public ?string $lastName;

    public ?string $role;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->active = $data['active'] ?? null;
        $this->company = $data['company'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->firstName = $data['first_name'] ?? null;
        $this->identityId = $data['identity_id'] ?? null;
        $this->lastName = $data['last_name'] ?? null;
        $this->role = $data['role'] ?? null;
    }
}
