<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

use amcintosh\FreshBooks\Model\AccountingList;
use amcintosh\FreshBooks\Model\Payment;

/**
 * Results of Payments list call containing list of payments and pagination data.
 *
 * @package amcintosh\FreshBooks\Model
 * @link https://www.freshbooks.com/api/payments
 */
class PaymentList extends AccountingList
{
    public const RESPONSE_FIELD = 'payments';

    public array $payments;

    public function __construct(array $data = [])
    {
        parent::__construct($data);
        $this->payments = $this->constructList($data[self::RESPONSE_FIELD], Payment::class);
    }
}
