<?php

namespace App\Services\User;

interface UserDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getName(): ?string;

    public function setName(string $name): void;

    public function getSurname(): ?string;

    public function setSurname(string $surname): void;

    public function getPatronymic(): ?string;

    public function setPatronymic(string $patronymic): void;

    public function getEmail(): ?string;

    public function setEmail(string $email): void;

    public function getAge(): ?int;

    public function setAge(int $age): void;

    public function getGender(): ?int;

    public function setGender(int $gender): void;

    public function getAddress(): ?string;

    public function setAddress(string $address): void;

    public function getPassword(): ?string;

    public function setPassword(string $password): void;

    public function getRole(): ?string;

    public function setRole(string $role): void;

    public function getBalance(): ?int;

    public function setBalance(int $balance): void;
}
