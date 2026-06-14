<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

/**
 * Invitation to join a project.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/project
 */
class ProjectGroupInvitation
{
    /**
     * @var int The unique identifier of this invitation within this business.
     */
    public ?int $id;

    public ?int $groundId;

    public ?string $capacity;

    public ?string $toEmail;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->groundId = $data['group_id'] ?? null;
        $this->capacity = $data['capacity'] ?? null;
        $this->toEmail = $data['to_email'] ?? null;
    }
}
