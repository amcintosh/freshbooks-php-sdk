<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

use amcintosh\FreshBooks\Model\ProjectGroupInvitation;
use amcintosh\FreshBooks\Model\ProjectGroupMember;

/**
 * ProjectGroups contain of the members and pending invitations to become a member of a project.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/project
 */
class ProjectGroup
{
    /**
     * @var int The unique identifier of this project group within this business.
     */
    public ?int $id;

    public array $members;

    public array $pendingInvitations;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        if (isset($data['members'])) {
            $this->members = array_map(function ($memberData) {
                return new ProjectGroupMember($memberData);
            }, $data['members']);
        }
        if (isset($data['pending_invitations'])) {
            $this->pendingInvitations = array_map(function ($invitationData) {
                return new ProjectGroupInvitation($invitationData);
            }, $data['pending_invitations']);
        }
    }
}
