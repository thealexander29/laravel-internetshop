<?php

namespace App\Services\Payment;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;

interface AllPaymentsServiceInterface
{
    public function getPaymentServices(): array;

    public function getPaymentServiceByCode(string $code): ?AbstractPaymentService;

    public function storePayment(array $data): Payment|false;

    public function updatePayment(Payment $payment, array $data): Payment;

    public function deletePayment(Payment $payment): bool;

    public function getPayments(): Collection;

    public function getPaymentById(int $id): ?Payment;
}
