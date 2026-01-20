<?php

namespace App\Http\Components;

use App\Models\Country;
use Livewire\Component;
use App\Models\CompanyType;

abstract class CountrySelect2Component extends Component
{
    public $post_code;

    public $country;

    public $country_id;

    public $country_of_registration;

    public $company_type_id;

    public $show_other_type;

    protected $listeners = [
        'parentSelectItem',
        'childSelectItem',
        'companySelectItem',
    ];

    public function hydrate()
    {
        $this->dispatch('parentSelect');
        $this->dispatch('childSelect');
        $this->dispatch('select2CompanyType');
    }

    public function parentSelectItem($id)
    {
        if ($id && isset($this->countries[$id])) {
            $country = Country::find($id);

            $this->country = $id;
            $this->country_id = $id;
            $this->post_code = $country->phone_code;
        }
    }

    public function childSelectItem($id)
    {
        if (isset($this->countries_of_registrations[$id])) {
            $this->country_of_registration = $id;
        }
    }

    public function companySelectItem($company_type_id)
    {
        $company_type = CompanyType::find($company_type_id);
        if ($company_type?->key == 'other') {
            $this->show_other_type = true;
        } else {
            $this->show_other_type = false;
        }
    }
}
