<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

use amcintosh\FreshBooks\Model\AccountingList;
use amcintosh\FreshBooks\Model\Task;

/**
 * Results of tasks list call containing list of tasks and pagination data.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/tasks
 */
class TaskList extends AccountingList
{
    public const RESPONSE_FIELD = 'tasks';

    public array $tasks;

    public function __construct(array $data = [])
    {
        parent::__construct($data);
        $this->tasks = $this->constructList($data[self::RESPONSE_FIELD], Task::class);
    }
}
