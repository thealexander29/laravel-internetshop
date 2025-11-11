<?php

namespace App\Services\Order;

interface OrderDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getCart(): array;

    public function setCart(array $cart): void;

    public function getShippingId(): ?int;

    public function setShippingId(int $shippingId): void;

    public function getPaymentId(): ?int;

    public function setPaymentId(int $paymentId): void;

    public function getUserId(): ?int;

    public function setUserId(int $userId): void;

    public function getContactName(): ?string;

    public function setContactName(string $contactName): void;

    public function getContactSurname(): ?string;

    public function setContactSurname(string $contactSurname): void;

    public function getContactPatronymic(): ?string;

    public function setContactPatronymic(string $contactPatronymic): void;

    public function getContactEmail(): ?string;

    public function setContactEmail(string $contactEmail): void;

    public function getContactAddress(): ?string;

    public function setContactAddress(string $contactAddress): void;
}
