<?php

/**
 * Description of CompanyShareHolders
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CompanyShareHolders extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetCompanyShareHolders', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertCompanyShareHolder', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateCompanyShareHolder', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteCompanyShareHolder', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetCompanyShareHoldersByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCompanyShareHoldersByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'customer' => 1,
            'accountNumber' => 1,
            'id' => 1,
            'nameAr' => 'sample string 1',
            'nameEn' => 'sample string 2',
            'sharePercent' => 1.1,
            'nationality' => 1,
            'birthCountry' => 1,
            'country' => 1,
            'gender' => 1,
            'hasGreenCard' => true,
            'taxPayer' => true,
            'hasIndicia' => true,
            'tin' => 'sample string 3',
            'address' => 'sample string 4',
            'nameFirstAr' => 'sample string 5',
            'nameLastAr' => 'sample string 6',
            'nameFirstEn' => 'sample string 7',
            'nameLastEn' => 'sample string 8',
            'countryCode' => 1,
            'city' => 1,
            'birthCity' => 'sample string 9',
            'birthDate' => '2022-04-19T07:12:09.7723017+00:00',
        ];
    }
}
