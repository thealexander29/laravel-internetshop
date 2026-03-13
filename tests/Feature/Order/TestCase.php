<?php

namespace Tests\Feature\Order;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'orders';
    protected const INDEX_URI = '/admin/orders';
    protected const EDIT_URI_TEMPLATE = '/admin/orders/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/orders/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/orders/{id}';
    protected const UPDATE_STATUS_NEXT_URI_TEMPLATE = '/admin/orders/{id}/next';
    protected const UPDATE_STATUS_COMPLETE_URI_TEMPLATE = '/admin/orders/{id}/complete';
    protected const UPDATE_STATUS_RESET_URI_TEMPLATE = '/admin/orders/{id}/reset';
    protected const UPDATE_STATUS_CANCEL_URI_TEMPLATE = '/admin/orders/{id}/cancel';
    protected const UPDATE_PAYMENT_STATUS_PAY_URI_TEMPLATE = '/admin/orders/{id}/pay';
    protected const UPDATE_PAYMENT_STATUS_REFUND_URI_TEMPLATE = '/admin/orders/{id}/refund';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getEditUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::EDIT_URI_TEMPLATE);
    }

    protected function getShowUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::SHOW_URI_TEMPLATE);
    }

    protected function getUpdateUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_URI_TEMPLATE);
    }

    protected function getUpdateStatusNextUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_STATUS_NEXT_URI_TEMPLATE);
    }

    protected function getUpdateStatusCompleteUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_STATUS_COMPLETE_URI_TEMPLATE);
    }

    protected function getUpdateStatusResetUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_STATUS_RESET_URI_TEMPLATE);
    }

    protected function getUpdateStatusCancelUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_STATUS_CANCEL_URI_TEMPLATE);
    }

    protected function getUpdatePaymentStatusPayUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_PAYMENT_STATUS_PAY_URI_TEMPLATE);
    }

    protected function getUpdatePaymentStatusRefundUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_PAYMENT_STATUS_REFUND_URI_TEMPLATE);
    }
}
