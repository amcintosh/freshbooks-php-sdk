<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

use amcintosh\FreshBooks\Model\AccountingList;
use amcintosh\FreshBooks\Model\Callback;

/**
 * Results of callbacks list call containing list of callbacks and pagination data.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/webhooks
 */
class CallbackList extends AccountingList
{
    public const RESPONSE_FIELD = 'callbacks';

    public array $callbacks;

    public function __construct(array $data = [])
    {
        parent::__construct($data);
        $this->callbacks = $this->constructList($data[self::RESPONSE_FIELD], Callback::class);
    }
}
