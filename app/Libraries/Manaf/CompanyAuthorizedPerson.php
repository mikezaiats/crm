<?php

/**
 * Description of CompanyAuthorizedPerson
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CompanyAuthorizedPerson extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetCompanyAuthorizedPerson', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertCompanyAuthorizedPerson', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateCompanyAuthorizedPerson', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteCompanyAuthorizedPerson', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetCompanyAuthorizedPersonByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCompanyAuthorizedPersonByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'customer' => 1,
            'accountNumber' => 1,
            'id' => 1,
            'nameAr' => 'sample string 1',
            'nameEn' => 'sample string 2',
            'nationality' => 1,
            'birthCountry' => 1,
            'nationalNumber' => 'sample string 3',
            'gender' => 1,
            'documentType' => 1,
            'documentNo' => 'sample string 4',
            'documentIssuePlace' => 'sample string 5',
            'documentIssueDate' => '2022-04-19T07:04:16.9920023+00:00',
            'documentExpiryDate' => '2022-04-19T07:04:16.9920023+00:00',
            'country' => 1,
            'phone' => 'sample string 6',
            'fax' => 'sample string 7',
            'cellular' => 'sample string 8',
            'address' => 'sample string 9',
            'eMail' => 'sample string 10',
            'poBox' => 1,
            'postalCode' => 1,
            'sourceOfIncome' => 'sample string 11',
            'extension' => 'sample string 12',
        ];
    }
}
