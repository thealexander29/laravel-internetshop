<?php

namespace App\Services\User;

class UserDataService implements UserDataServiceInterface
{
    private ?string $name;
    private ?string $surname;
    private ?string $patronymic;
    private ?string $email;
    private ?int $age;
    private ?int $gender;
    private ?string $address;
    private ?string $password;
    private ?string $role;
    private ?int $balance;

    public function __construct(?array $data = [])
    {
        if (empty($data) === false) {
            $this->fromArray($data);
        }
    }

    public function fromArray(array $data): void
    {
        $this->name = $data['name'] ?? null;
        $this->surname = $data['surname'] ?? null;
        $this->patronymic = $data['patronymic'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->age = $data['age'] ?? null;
        $this->gender = $data['gender'] ?? null;
        $this->address = $data['address'] ?? null;
        $this->password = $data['password'] ?? null;
        $this->role = $data['role'] ?? null;
        $this->balance = $data['balance'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'name'       => $this->getName(),
            'surname'    => $this->getSurname(),
            'patronymic' => $this->getPatronymic(),
            'email'      => $this->getEmail(),
            'age'        => $this->getAge(),
            'gender'     => $this->getGender(),
            'address'    => $this->getAddress(),
            'password'   => $this->getPassword(),
            'role'       => $this->getRole(),
            'balance'    => $this->getBalance(),
        ];
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getSurname(): ?string
    {
        return $this->surname;
    }

    public function setSurname(string $surname): void
    {
        $this->surname = $surname;
    }

    public function getPatronymic(): ?string
    {
        return $this->patronymic;
    }

    public function setPatronymic(string $patronymic): void
    {
        $this->patronymic = $patronymic;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $this->age = $age;
    }

    public function getGender(): ?int
    {
        return $this->gender;
    }

    public function setGender(int $gender): void
    {
        $this->gender = $gender;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): void
    {
        $this->address = $address;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getBalance(): ?int
    {
        return $this->balance;
    }

    public function setBalance(int $balance): void
    {
        $this->balance = $balance;
    }
}
