<?php

/**
 * Description of CompanyPartnersPEP
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CompanyPartnersPEP extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetCompanyPartnersPEP', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertCompanyPartnersPEP', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateCompanyPartnersPEP', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteCompanyPartnersPEP', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetCompanyPartnersPEPByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCompanyPartnersPEPByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'customer' => 1,
            'accountNumber' => 1,
            'id' => 1,
            'nameAr' => 'sample string 1',
            'nameEn' => 'sample string 2',
            'jobTitle' => 1,
            'address' => 'sample string 3',
            'phone' => 'sample string 4',
            'nationality' => 1,
            'birthCountry' => 1,
            'sourceOfIncome' => 'sample string 5',
        ];
    }
}
