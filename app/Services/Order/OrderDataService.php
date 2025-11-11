<?php

namespace App\Services\Order;

class OrderDataService implements OrderDataServiceInterface
{
    private array $cart = [];
    private ?int $shipping_id = null;
    private ?int $payment_id = null;
    private ?int $user_id = null;
    private ?string $contact_name = null;
    private ?string $contact_surname = null;
    private ?string $contact_patronymic = null;
    private ?string $contact_email = null;
    private ?string $contact_address = null;

    public function __construct(?array $data = [])
    {
        if (empty($data) === false) {
            $this->fromArray($data);
        }
    }

    public function fromArray(array $data): void
    {
        $this->cart = $data['cart'] ?? [];
        $this->shipping_id = isset($data['shipping_id']) ? (int)$data['shipping_id'] : null;
        $this->payment_id = isset($data['payment_id']) ? (int)$data['payment_id'] : null;
        $this->user_id = isset($data['user_id']) ? (int)$data['user_id'] : null;
        $this->contact_name = $data['contact_name'] ?? null;
        $this->contact_surname = $data['contact_surname'] ?? null;
        $this->contact_patronymic = $data['contact_patronymic'] ?? null;
        $this->contact_email = $data['contact_email'] ?? null;
        $this->contact_address = $data['contact_address'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'cart'               => $this->getCart(),
            'shipping_id'        => $this->getShippingId(),
            'payment_id'         => $this->getPaymentId(),
            'user_id'            => $this->getUserId(),
            'contact_name'       => $this->getContactName(),
            'contact_surname'    => $this->getContactSurname(),
            'contact_patronymic' => $this->getContactPatronymic(),
            'contact_email'      => $this->getContactEmail(),
            'contact_address'    => $this->getContactAddress(),
        ];
    }

    public function getCart(): array
    {
        return $this->cart;
    }

    public function setCart(array $cart): void
    {
        $this->cart = $cart;
    }

    public function getShippingId(): ?int
    {
        return $this->shipping_id;
    }

    public function setShippingId(int $shippingId): void
    {
        $this->shipping_id = $shippingId;
    }

    public function getPaymentId(): ?int
    {
        return $this->payment_id;
    }

    public function setPaymentId(int $paymentId): void
    {
        $this->payment_id = $paymentId;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function setUserId(int $userId): void
    {
        $this->user_id = $userId;
    }

    public function getContactName(): ?string
    {
        return $this->contact_name;
    }

    public function setContactName(string $contactName): void
    {
        $this->contact_name = $contactName;
    }

    public function getContactSurname(): ?string
    {
        return $this->contact_surname;
    }

    public function setContactSurname(string $contactSurname): void
    {
        $this->contact_surname = $contactSurname;
    }

    public function getContactPatronymic(): ?string
    {
        return $this->contact_patronymic;
    }

    public function setContactPatronymic(string $contactPatronymic): void
    {
        $this->contact_patronymic = $contactPatronymic;
    }

    public function getContactEmail(): ?string
    {
        return $this->contact_email;
    }

    public function setContactEmail(string $contactEmail): void
    {
        $this->contact_email = $contactEmail;
    }

    public function getContactAddress(): ?string
    {
        return $this->contact_address;
    }

    public function setContactAddress(string $contactAddress): void
    {
        $this->contact_address = $contactAddress;
    }
}
