<?php

namespace App\Actions\Customer;

use App\DTO\CustomerDTO;
use App\Models\Customer;

final class CreateCustomerAction
{
    public function __construct()
    {

    }

    public function handle(CustomerDTO $dto): CustomerDTO
    {
        $customer = Customer::query()->firstOrCreate([
            'phone' => $dto->phone,
            'email' => $dto->email,
        ], [
            'full_name' => $dto->full_name,
            'province' => $dto->province,
            'district' => $dto->district,
            'ward' => $dto->ward,
            'address' => $dto->address,
        ]);

        return CustomerDTO::from($customer);
    }
}
