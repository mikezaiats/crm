@php
    $application = $data['application'];
    $source_of_fund_questions = $data['source_of_fund_questions'];
    $source_of_fund_answers = $data['source_of_fund_answers'];
    $source_of_fund_multi_answers = $data['source_of_fund_multi_answers'];
    $user = $application->mainUser;
    $userExtra = $user->userExtra ?? [];

    $app_payment_gateways = $application->appPaymentGateway;
    $app_payment_banks = $application->appPaymentBank;
    $financial = ['app_payment_gateways' => $app_payment_gateways, 'app_payment_banks' => $app_payment_banks];
    $mtAccounts = $application->mtAccount ?? [];
    $availableGroups = $application->appAvailableGroups ?? [];
    $trading_on_behalf = $data['trading_on_behalf'];
    $show_beneficiary_name = $data['show_beneficiary_name'];
    $real_beneficiary_name = $data['real_beneficiary_name'];
    $show_political_position_name = $data['show_political_position_name'];
    $show_political_position_confirm = $data['show_political_position_confirm'];
    $politically_person = $data['politically_person'];
    $political_position = $data['political_position'];
    if ($politically_person == '0') {
        $politically_exposed_confirm = '1';
    } else {
        $politically_exposed_confirm = false;
    }
    $citizenship_confirmed_at = $data['citizenship_confirmed_at'];
    $company = $data['company'];
    $holderData = $data['holderData'];
    $companyAllHolders = $data['companyAllHolders'];
    $company_documents = $company?->companyDocuments;
    $profession = $user->userExtra?->professionalism?->key;
    $userEligibility = $data['user_eligibility'];
    $isCorporate = $data['isCorporate'];
    $source = $application->affiliateWebsite->name;
    $lang = $user->language->abbreviation ?? 'en';
    $isHolder = isset($holderData?->isHolder) && $holderData?->isHolder;
    $companyManagers = $data['companyManagers'];
    $companySignatories = $data['companySignatories'];
    $companyIndividuals = $data['companyIndividuals'];
@endphp

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $user->full_name }} Application Information</title>
    <style>
		body {
			 font-family: 'Arial', sans-serif;
		}

		.stop-float {
			 clear: both;
		}

		.wd-25-prc {
			 width: 23%;
			 margin-left: 1%;
			 margin-right: 1%;
			 float: left;
		}

		.wd-33-prc {
			 width: 31.33%;
			 margin-left: 1%;
			 margin-right: 1%;
			 float: left;
		}

		.wd-50-prc {
			 width: 48%;
			 margin-left: 1%;
			 margin-right: 1%;
			 float: left;
		}

		.wd-75-prc {
			 width: 73%;
			 margin-left: 1%;
			 margin-right: 1%;
			 float: left;
		}

		.wd-100-prc {
			 width: 98%;
			 margin-left: 1%;
			 margin-right: 1%;
			 float: left;
		}

		.wd-190-px {
			 width: 150px;
		}

		.img-box img {
			 max-width: 100%;
			 height: auto;
		}

		.main-sections.header {
			 margin-bottom: 15px;
			 border-bottom: 1px solid #aaa;
			 padding-bottom: 25px;
		}

		.main-sections.border {
			 border-bottom: 1px solid #aaa;
		}

		.main-sections h3 {
			 text-align: center;
			 color: #333;
			 font-size: 16px;
			 margin: 0;
			 padding: 0;
			 text-transform: uppercase;
		}

		.sub-sections {
			 margin: 30px 0;
		}

		.sub-sections h3 {
			 color: #555;
			 font-size: 14px;
			 margin: 0;
			 padding: 0;
		}

		.content {
			 margin: 15px 0;
		}

		.content .img-box {
			 border: 1px solid #eee;
			 text-align: center;
			 margin-bottom: 15px;
		}

		.content .img-box img {
			 max-width: 100%;
		}

		.form {
			 border: 1px solid #ddd;
			 border-radius: 4px;
			 padding: 10px 15px;
			 margin: 20px 0;
			 font-size: 14px;
		}

		.form-group {
			 padding-bottom: 8px;
			 break-inside: avoid;
		}

		.form-group .control.text .label {
			 font-weight: 500;
			 font-size: 12px;
			 padding: 6px;
			 margin-bottom: 2px;
			 text-transform: capitalize;
		}

		.form-group .control.text .value {
			 border: 1px solid #eee;
			 border-radius: 4px;
			 padding: 8px 10px;
			 font-size: 13px;
		}

		.success {
			 color: #109f00
		}

		.danger {
			 color: #910010
		}

		@media print {
			 .new-page {
				  page-break-after: always;
			 }
		}

		.new-page {
			 page-break-after: always;
		}

		.answer {
			 padding-left: 12px;
		}

		table {
			 width: 100%;
			 border-collapse: collapse;
			 border-radius: 4px;
			 margin: 0 1%;
		}

		table td,
		table th {
			 padding: 5px;
			 border: 1px solid #eee;
			 font-size: 90%;
		}
  </style>
</head>

<body style="max-width:595px">
    <div class="main-sections header">
        <div class=" wd-50-prc">
            <div class="img-box" style="width: 130px">
                <img src="{{ asset('storage/uploads/' . trans_config('site_dark_logo', $source ?? '', $lang ?? 'en')) }}"
                    alt="INGOT Brokers">
            </div>
        </div>

        <div class="stop-float"></div>
    </div>

    <div class="main-sections">
        <h3>Personal Information</h3>
        <div class="content">
            @if ($isCorporate)
                <div class="form">
                    <div class="form-group">
                        <div class="control text  wd-100-prc">
                            <div class="label">Name</div>
                            <div class="value">{{ $user['first_name'] . ' ' . $user['last_name'] }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>

                    <div class="form-group">
                        <div class="control text wd-100-prc">
                            <div class="label">Email</div>
                            <div class="value">{{ $user['email'] ?? '-' }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>

                    <div class="form-group">
                        <div class="control text wd-50-prc">
                            <div class="label">Phone number</div>
                            <div class="value">{{ $user['phone'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Gender</div>
                            <div class="value">{{ $user['gender_id'] == 1 ? 'Male' : 'Female' }}</div>
                        </div>
                        <div class="stop-float"></div>
                    </div>

                    <div class="form-group">
                        <div class="control text wd-50-prc">
                            <div class="label">Date Of Birth</div>
                            <div class="value">{{ $user['birthdate'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Country</div>
                            <div class="value">{{ $user['country']->name ?? '-' }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>

                    <div class="form-group">

                        <div class="control text wd-50-prc">
                            <div class="label">Citizenship</div>
                            <div class="value">{{ $user['userCitizenship']['nationality'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Address</div>
                            <div class="value">{{ $user['address'] ?? '-' }}</div>
                        </div>
                        <div class="stop-float"></div>
                    </div>


                    <div class="form-group">

                        <div class="control text wd-50-prc">
                            <div class="label">City</div>
                            <div class="value">{{ !$user['city'] || trim($user['city']) == '' ? '-' : $user['city'] }}
                            </div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Are You One Of The Shareholders?</div>
                            <div class="value">{{ $isHolder ? 'Yes' : 'No' }}
                            </div>
                        </div>

                        <div class="stop-float"></div>
                    </div>

                    @if ($isHolder)
                        <div class="form-group">

                            <div class="control text wd-50-prc">
                                <div class="label">state</div>
                                <div class="value">
                                    {{ !$user['city'] || trim($user['city']) == '' ? '-' : $user['city'] }}
                                </div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Shareholding Percentage</div>
                                <div class="value">{{ $holderData?->percentage_shareholding ?? '-' }}
                                </div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">

                            <div class="control text wd-50-prc">
                                <div class="label">Occupation</div>
                                <div class="value">{{ $holderData?->extra?->occupation ?? '-' }}
                                </div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">National ID</div>
                                <div class="value">{{ $holderData?->extra?->identification ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>


                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Issue Date</div>
                                <div class="value">{{ $holderData?->extra?->issue_date ?? '-' }}
                                </div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Expiry Date</div>
                                <div class="value">{{ $holderData?->extra?->expiry_date ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-100-prc">
                                <div class="label">Politically Exposed Persons</div>
                                <div class="value">
                                    {{ $holderData?->extra?->not_politically_exposed == '0' ? 'No' : 'Yes' }}
                                </div>
                            </div>

                            <div class="stop-float"></div>
                        </div>
                </div>
            @endif
        @else
            <div class="form">
                <div class="form-group">
                    <div class="control text wd-25-prc">
                        <div class="label">Title</div>
                        <div class="value">{{ $userExtra['userTitle']['name'] ?? '-' }}</div>
                    </div>

                    <div class="control text  wd-75-prc">
                        <div class="label">Abbreviation name</div>
                        <div class="value">{{ $user['first_name'] . ' ' . $user['last_name'] }}</div>
                    </div>

                    <div class="stop-float"></div>
                </div>

                <div class="form-group">
                    <div class="control text wd-100-prc">
                        <div class="label">Email</div>
                        <div class="value">{{ $user['email'] ?? '-' }}</div>
                    </div>

                    <div class="stop-float"></div>
                </div>

                @if ($userExtra &&
                        (!blank($userExtra['first_name_en']) ||
                            !blank($userExtra['second_name_en']) ||
                            !blank($userExtra['third_name_en']) ||
                            !blank($userExtra['last_name_en'])))
                    <div class="form-group">
                        <div class="control text wd-25-prc">
                            <div class="label">Full Name <small>(English)</small></div>
                        </div>

                        <div class="stop-float"></div>

                        <div class="control text wd-25-prc">
                            <div class="value">{{ $userExtra['first_name_en'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-25-prc">
                            <div class="value">{{ $userExtra['second_name_en'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-25-prc">
                            <div class="value">{{ $userExtra['third_name_en'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-25-prc">
                            <div class="value">{{ $userExtra['last_name_en'] ?? '-' }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>
                @endif

                @if ($userExtra &&
                        (!blank($userExtra['last_name_ar']) ||
                            !blank($userExtra['third_name_ar']) ||
                            !blank($userExtra['second_name_ar']) ||
                            !blank($userExtra['first_name_ar'])))
                    <div class="form-group">
                        <div class="control text wd-25-prc">
                            <div class="label">Full Name <small>(Arabic)</small></div>
                        </div>

                        <div class="stop-float"></div>

                        <div class="control text wd-25-prc" dir="rtl">
                            <div class="value">{{ $userExtra['last_name_ar'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-25-prc" dir="rtl">
                            <div class="value">{{ $userExtra['third_name_ar'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-25-prc" dir="rtl">
                            <div class="value">{{ $userExtra['second_name_ar'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-25-prc" dir="rtl">
                            <div class="value">{{ $userExtra['first_name_ar'] ?? '-' }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>
                @endif

                <div class="form-group">
                    <div class="control text wd-50-prc">
                        <div class="label">Marital Status</div>
                        <div class="value">
                            {{ isset($userExtra['maritalStatus']['status']) && $userExtra['maritalStatus']['status']
                                ? $userExtra['maritalStatus']['status']
                                : '-' }}
                        </div>
                    </div>

                    <div class="control text wd-50-prc">
                        <div class="label">Phone number</div>
                        <div class="value">{{ $user['phone'] ?? '-' }}</div>
                    </div>

                    <div class="stop-float"></div>
                </div>

                <div class="form-group">
                    <div class="control text wd-50-prc">
                        <div class="label">Gender</div>
                        <div class="value">{{ $user['gender_id'] == 1 ? 'Male' : 'Female' }}</div>
                    </div>
                    <div class="control text wd-50-prc">
                        <div class="label">Place Of Residence</div>
                        <div class="value">{{ $user->country?->name }}</div>
                    </div>

                    <div class="stop-float"></div>
                </div>

                <div class="form-group">
                    <div class="control text wd-50-prc">
                        <div class="label">Province</div>
                        <div class="value">
                            {{ isset($userExtra['province']['name']) && $userExtra['province']['name']
                                ? $userExtra['province']['name']
                                : '-' }}
                        </div>
                    </div>

                    <div class="control text wd-50-prc">
                        <div class="label">City</div>
                        <div class="value">
                            {{ !$user['city'] || trim($user['city']) == '' ? '-' : $user['city'] }}
                        </div>
                    </div>

                    <div class="stop-float"></div>
                </div>

                <div class="form-group">
                    <div class="control text wd-50-prc">
                        <div class="label">Current Residence Address</div>
                        <div class="value">{{ $user['address'] ?? '-' }}</div>
                    </div>

                    <div class="control text wd-50-prc">
                        <div class="label">Nationality</div>
                        <div class="value">{{ $user['userCitizenship']['nationality'] ?? '-' }}</div>
                    </div>

                    <div class="stop-float"></div>
                </div>

                <div class="form-group">
                    <div class="control text wd-50-prc">
                        <div class="label">Birthdate</div>
                        <div class="value">{{ $user['birthdate'] ?? '-' }}</div>
                    </div>

                    <div class="control text wd-50-prc">
                        <div class="label">Place Of Birth</div>
                        <div class="value">{{ $userExtra['placeOfBirth']['name'] ?? '-' }}</div>
                    </div>

                    <div class="stop-float"></div>
                </div>

                <div class="form-group">
                    <div class="control text wd-100-prc">
                        <div class="label">Academic Qualification</div>
                        <div class="value">{{ $userExtra['academic_qualification'] ?? '-' }}</div>
                    </div>
                    <div class="stop-float"></div>
                </div>

            </div>
            @endif
        </div>

        @if (!empty($user->userExtra) && @isset($user->userExtra->professionalism))
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>Employment Information</h3>
                <div class="content">
                    <div class="form">
                        <div class="form-group">
                            <div class="control text wd-100-prc">
                                <div class="label">Current Professional Status</div>
                                <div class="value">
                                    {{ isset($user->userExtra->jobPosition) && $user->userExtra->jobPosition?->name
                                        ? $user->userExtra->jobPosition->name
                                        : $user->userExtra->professionalism?->name ?? '-' }}
                                </div>
                            </div>
                            <div class="stop-float"></div>
                        </div>

                        @if ($profession == 'student')

                            <div class="form-group">
                                <div class="control text wd-50-prc">
                                    <div class="label">Business Province</div>
                                    <div class="value">{{ $user->userExtra->educational_major ?? '-' }}</div>
                                </div>
                                <div class="control text wd-50-prc">
                                    <div class="label">Organization Name</div>
                                    <div class="value">{{ $user->userExtra->institution_name ?? '-' }}</div>
                                </div>

                                <div class="stop-float"></div>
                            </div>
                        @endif

                        @if ($profession == 'retired' || $profession == 'employed' || $profession == 'business_owner')
                            @php
                                $prefix = $profession == 'retired' ? 'Previous ' : '';
                            @endphp

                            <div class="form-group">
                                <div class="control text wd-50-prc">
                                    <div class="label">{{ $prefix }}Business Sector</div>
                                    <div class="value">{{ $user->userExtra->businessSector?->name ?? '-' }}</div>
                                </div>
                                <div class="control text wd-50-prc">
                                    <div class="label">{{ $prefix }}Job Title</div>
                                    <div class="value">{{ $user->userExtra->job_title ?? '-' }}</div>
                                </div>

                                <div class="stop-float"></div>
                            </div>

                            <div class="form-group">
                                <div class="control text wd-50-prc">
                                    <div class="label">Previous Organization Name</div>
                                    <div class="value">{{ $user->userExtra->institution_name ?? '-' }}</div>
                                </div>
                                <div class="control text wd-50-prc">
                                    <div class="label">{{ $prefix }}Business Nature</div>
                                    <div class="value">{{ $user->userExtra->business_nature ?? '-' }}</div>
                                </div>

                                <div class="stop-float"></div>
                            </div>

                            <div class="form-group">
                                <div class="control text wd-50-prc">
                                    <div class="label">{{ $prefix }}Business Country</div>
                                    <div class="value">{{ $user->userExtra->businessCountry?->name ?? '-' }}</div>
                                </div>
                                <div class="control text wd-50-prc">
                                    <div class="label">{{ $prefix }}Business Province</div>
                                    <div class="value">{{ $user->userExtra->businessProvince?->name ?? '-' }}</div>
                                </div>

                                <div class="stop-float"></div>
                            </div>

                            <div class="form-group">
                                <div class="control text wd-50-prc">
                                    <div class="label">{{ $prefix }}Business City</div>
                                    <div class="value">{{ $user->userExtra->business_city ?? '-' }}</div>
                                </div>
                                <div class="control text wd-50-prc">
                                    <div class="label">{{ $prefix }}Business Address</div>
                                    <div class="value">{{ $user->userExtra->business_address ?? '-' }}</div>
                                </div>

                                <div class="stop-float"></div>
                            </div>
                        @endif

                        @if ($profession == 'freelancer')

                            <div class="form-group">
                                <div class="control text wd-50-prc">
                                    <div class="label">Business Sector</div>
                                    <div class="value">{{ $user->userExtra->businessSector?->name ?? '-' }}</div>
                                </div>
                                <div class="control text wd-50-prc">
                                    <div class="label">Business Nature</div>
                                    <div class="value">{{ $user->userExtra->business_nature ?? '-' }}</div>
                                </div>

                                <div class="stop-float"></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if (!empty($company))
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>Company Profile</h3>
                <div class="content">
                    <div class="form">
                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Company Name</div>
                                <div class="value">{{ $company->company_name }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Company Trade Name</div>
                                <div class="value">{{ $company?->companyExtra?->company_trade_name ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">


                            <div class="control text wd-50-prc">
                                <div class="label">Company Type</div>
                                <div class="value">{{ $company->companyType->type }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Company Sector</div>
                                <div class="value">{{ $company?->companyExtra?->company_sector ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>
                        <div class="form-group">


                            <div class="control text wd-50-prc">
                                <div class="label">Is The Company A Foreign Subsidiary Or Is It The Parent Company?
                                </div>
                                <div class="value">
                                    {{ $company?->companyExtra?->is_parent ? 'Parent Company' : 'Foreign Subsidiary' }}
                                </div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Nationality</div>
                                <div class="value">{{ $company->companyExtra?->nationality?->name ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Company National Number</div>
                                <div class="value">{{ $company?->companyExtra?->company_national_number ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Registration Number</div>
                                <div class="value">{{ $company?->companyExtra?->registration_number ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Registered Address</div>
                                <div class="value">{{ $company->registered_address ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Main Operation Address</div>
                                <div class="value">{{ $company?->companyExtra?->main_operation_address ?? '-' }}
                                </div>
                            </div>

                            <div class="stop-float"></div>
                        </div>


                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Mail Box</div>
                                <div class="value">{{ $company?->companyExtra?->mail_box ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Mail City</div>
                                <div class="value">{{ $company?->companyExtra?->mail_city ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Company Email</div>
                                <div class="value">{{ $company?->companyExtra?->company_email ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Company Website</div>
                                <div class="value">{{ $company?->companyExtra?->website ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Company Mobile</div>
                                <div class="value">{{ $company?->companyExtra?->company_mobile ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Company Telephone</div>
                                <div class="value">{{ $company?->companyExtra?->company_telephone ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>


                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Company Fax</div>
                                <div class="value">{{ $company?->companyExtra?->company_fax ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Profession License Number</div>
                                <div class="value">{{ $company?->companyExtra?->profession_license_number ?? '-' }}
                                </div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Profession License Issue Date</div>
                                <div class="value">
                                    {{ $company?->companyExtra?->profession_license_issue_date ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Profession License Expiry Date</div>
                                <div class="value">
                                    {{ $company?->companyExtra?->profession_license_expiry_date ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-100-prc">
                                <div class="label">Capital</div>
                                <div class="value">{{ $company?->companyExtra?->capital ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>
                        <br><br><br><br>
                        <div class="form-group">
                            <div class="control text wd-100-prc">
                                <div class="label">Company Objectives</div>
                                <div class="value">{{ $company?->companyExtra?->company_objectives ?? '-' }}</div>
                            </div>
                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-100-prc">
                                <div class="label">Is The Company Enlisted In Any Stock Markets Inside The Kingdom Or
                                    Abroad?</div>
                                <div class="value">
                                    {{ $company?->companyExtra?->list_in_stock_market ? 'Yes' : 'No' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>



                        @if (!empty($companyAllHolders))
                            <h3>SHAREHOLDERS AND DIRECTORS</h3>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" style="margin-top:16px">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.email') }}</th>
                                            <th>{{ __('content.country') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($companyAllHolders as $company_holder)
                                            @php
                                                $company_holder = $company_holder->user_id ? $company_holder->user : $company_holder;
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $company_holder->name ?? ($company_holder->first_name . ' ' . $company_holder->last_name ?? '-') }}
                                                </td>
                                                <td>{{ $company_holder->email ?? '-' }}</td>
                                                <td>{{ $company_holder->country->name ?? '-' }}</td>
                                                <td>{{ $company_holder->created_at }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        <br><br>
                        @if (!empty($companyManagers))
                            <h3>MANAGERS AND DIRECTORS</h3>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" style="margin-top:16px">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.email') }}</th>
                                            <th>{{ __('content.occupation') }}</th>
                                            <th>{{ __('content.nationality') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($companyManagers as $company_manager)
                                            @php
                                                $company_manager = $company_manager->user_id ? $company_manager->user : $company_manager;
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $company_manager->name ?? ($company_manager->first_name . ' ' . $company_manager->last_name ?? '-') }}
                                                </td>
                                                <td>{{ $company_manager->email ?? '-' }}</td>
                                                <td>{{ $company_manager->occupation ?? '-' }}</td>
                                                <td>{{ $company_manager->country->name }}</td>
                                                <td>{{ $company_manager->created_at }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        <br><br>
                        @if (!empty($companySignatories))
                            <h3>AUTHORIZED SIGNATORIES ON BEHALF OF THE COMPANY</h3>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" style="margin-top:16px">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.email') }}</th>
                                            <th>{{ __('content.occupation') }}</th>
                                            <th>{{ __('content.nationality') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($companySignatories as $company_signatory)
                                            @php
                                                $company_signatory = $company_signatory->user_id ? $company_signatory->user : $company_signatory;
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $company_signatory->name ?? ($company_signatory->first_name . ' ' . $company_signatory->last_name ?? '-') }}
                                                </td>
                                                <td>{{ $company_signatory->email ?? '-' }}</td>
                                                <td>{{ $company_signatory->occupation ?? '-' }}</td>
                                                <td>{{ $company_signatory->country->name }}</td>
                                                <td>{{ $company_signatory->created_at }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        <br><br>
                        @if (!empty($companyIndividuals))
                            <h3>INDIVIDUALS AUTHORIZED TO TRADE ON BEHALF OF THE COMPANY</h3>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" style="margin-top:16px">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.email') }}</th>
                                            <th>{{ __('content.occupation') }}</th>
                                            <th>{{ __('content.nationality') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($companyIndividuals as $company_indivisual)
                                            @php
                                                $company_indivisual = $company_indivisual->user_id ? $company_indivisual->user : $company_indivisual;
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $company_indivisual->name ?? ($company_indivisual->first_name . ' ' . $company_indivisual->last_name ?? '-') }}
                                                </td>
                                                <td>{{ $company_indivisual->email ?? '-' }}</td>
                                                <td>{{ $company_indivisual->occupation ?? '-' }}</td>
                                                <td>{{ $company_indivisual->country->name }}</td>
                                                <td>{{ $company_indivisual->created_at }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif


                    </div>
                </div>
            </div>
        @endif

        @if (!empty($source_of_fund_questions) && !$isCorporate)
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>Source of Income</h3>
                <div class="content">
                    <div class="form">
                        <div class="form-group">
                            @foreach ($source_of_fund_questions as $question)
                                <div>
                                    <h4>{{ $question['name'] }}</h4>
                                    @php
                                        $answerIdKey = 'source_of_fund_answer_id-' . $question['id'];
                                        $answerTextKey = 'answer_text-' . $question['id'];
                                    @endphp

                                    {{-- Display Answer by ID if available --}}
                                    @if (isset($source_of_fund_answers[$answerIdKey]))
                                        @foreach ($question['answers'] as $answer)
                                            @if ($answer['id'] == $source_of_fund_answers[$answerIdKey])
                                                <p class="answer">{{ $answer['name'] ?? '-' }}</p>
                                            @endif
                                        @endforeach
                                    @endif

                                    {{-- Display Answer Text if available --}}
                                    @if (isset($source_of_fund_answers[$answerTextKey]))
                                        <p class="answer">Answer:
                                            {{ $source_of_fund_answers[$answerTextKey] ?? '-' }}
                                        </p>
                                    @endif

                                    {{-- Display Multiple Answers if available --}}
                                    @if (isset($source_of_fund_multi_answers[$question['id']]))
                                        <div class="answer">
                                            <ul style="padding-left:12px">
                                                @foreach ($question['answers'] as $answer)
                                                    @if (in_array($answer['id'], array_keys($source_of_fund_multi_answers[$question['id']])))
                                                        <li>{{ $answer['name'] }}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (!$user->userDocument->isEmpty())
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>Personal Documents</h3>
                <div class="content">
                    @foreach ($user->userDocument as $doc)
                        <div class="wd-50-prc">
                            <div class="img-box">
                                <img height="200" width="100%" style="height:200px; width:100%"
                                    src="{{ asset('storage/user-documents/' . $doc->path) }}" alt="">
                            </div>
                            <small>{{ str_replace(['_', '-'], ' ', $doc->type) }}</small>
                        </div>
                    @endforeach
                    <div class="stop-float"></div>
                </div>
            </div>
        @endif

        {{-- PROOF OF IDENTITY TEXT FIELDS --}}
        @if (!$isCorporate)
            <div class="new-page"></div>

            <div class="form">
                <div class="main-sections">
                    <h3>PROOF OF IDENTITY</h3>
                    <div class="content">

                        @if (isset($userExtra['passport_id']) || isset($userExtra['document_number']))
                            <div class="form-group">
                                @isset($userExtra['passport_id'])
                                    <div class="control text wd-100-prc">
                                        <div class="label">Passport Number</div>
                                        <div class="value">{{ $userExtra['passport_id'] ?? '-' }}</div>
                                    </div>
                                @endisset

                                @isset($userExtra['document_number'])
                                    <div class="control text wd-100-prc">
                                        <div class="label">ID Card Number</div>
                                        <div class="value">{{ $userExtra['document_number'] ?? '-' }}</div>
                                    </div>
                                @endisset

                                <div class="stop-float"></div>
                            </div>
                        @endif

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">National ID</div>
                                <div class="value">{{ $userExtra['id_number'] ?? '-' }}</div>
                            </div>
                            <div class="control text wd-50-prc">
                                <div class="label">Expiry Date</div>
                                <div class="value">{{ $userExtra['expiry_date'] ?? '-' }}</div>
                            </div>
                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">

                            <div class="control text wd-50-prc">
                                <div class="label">Place Of Issue</div>
                                <div class="value">{{ $userExtra['place_of_issue'] ?? '-' }}</div>
                            </div>
                            <div class="control text wd-50-prc">
                                <div class="label">Electrical Meter Number</div>
                                <div class="value">{{ $userExtra['electrical_meter_number'] ?? '-' }}</div>
                            </div>
                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">

                            <div class="control text wd-50-prc">
                                <div class="label">Water Meter Number</div>
                                <div class="value">{{ $userExtra['water_meter_number'] ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>

                    </div>
                </div>
            </div>

        @endif

        @if (!$app_payment_gateways->isEmpty() || !$app_payment_banks->isEmpty())
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>Financial Information</h3>
                @if (!$app_payment_gateways->isEmpty())
                    <div class="sub-sections">
                        <h3>Payment Gateways Information</h3>
                        @foreach ($app_payment_gateways as $app_payment_gateway)
                            <div class="form">
                                <div class="form-group">
                                    <div class="control text wd-50-prc">
                                        <div class="label">ID</div>
                                        <div class="value">{{ $app_payment_gateway->id }}</div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">Account number</div>
                                        <div class="value">{{ $app_payment_gateway->account_number ?? '-' }}</div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">Gateway Name</div>
                                        <div class="value">{{ $app_payment_gateway->paymentGateway->name ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="stop-float"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (!$app_payment_banks->isEmpty())
                    <div class="sub-sections">
                        <h3>Payment Banks Information</h3>
                        @foreach ($app_payment_banks as $payment_bank)
                            <div class="form">
                                {{-- <h5 class="head">#{{ $payment_bank->id }}</h5> --}}
                                <div class="form-group">
                                    <div class="control text wd-50-prc">
                                        <div class="label">Account ID</div>
                                        <div class="value">{{ $payment_bank->id }}</div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">Account number</div>
                                        <div class="value">{{ $payment_bank->account_number ?? '-' }}</div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">Bank name</div>
                                        <div class="value">{{ $payment_bank->bank_name ?? '-' }}</div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">IBAN</div>
                                        <div class="value">{{ $payment_bank->iban ?? '-' }}</div>
                                    </div>
                                    <div class="stop-float"></div>
                                </div>
                                <div class="form-group">

                                    <div class="control text wd-50-prc">
                                        <div class="label">Created Date</div>
                                        <div class="value">
                                            {{ date('Y-m-d H:i', strtotime($payment_bank->created_at)) }}
                                        </div>
                                    </div>
                                    <div class="stop-float"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!$mtAccounts->isEmpty() || !$availableGroups->isEmpty())
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>MetaTrader Accounts</h3>
                @if (!$mtAccounts->isEmpty())
                    <div class="sub-sections">
                        @foreach ($mtAccounts as $mtAccount)
                            <div class="form">
                                <div class="form-group">
                                    <div class="control text wd-50-prc">
                                        <div class="label">Login</div>
                                        <div class="value">{{ $mtAccount->login }}</div>
                                    </div>

                                    <div class="control text wd-50-prc">
                                        <div class="label">Account Type</div>
                                        <div class="value">{{ $mtAccount->mtGroup->account_type ?? 'N?A' }}</div>
                                    </div>

                                    <div class="stop-float"></div>
                                </div>
                                <div class="form-group">
                                    <div class="control text wd-50-prc">
                                        <div class="label">Group Name</div>
                                        <div class="value">{{ $mtAccount->mtGroup->display_name ?? '-' }}</div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">Trading Platform</div>
                                        <div class="value">{{ $mtAccount->mtGroup->tradingPlatform->name ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="stop-float"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (!$availableGroups->isEmpty())
                    <div class="sub-sections">
                        <h3>Available Groups</h3>
                        @foreach ($availableGroups as $availableGroup)
                            <div class="form">
                                <div class="form-group">
                                    <div class="control text wd-50-prc">
                                        <div class="label">ID</div>
                                        <div class="value">{{ $availableGroup->id }}</div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">Group Name</div>
                                        <div class="value">{{ $availableGroup->mtGroup->display_name ?? '-' }}</div>
                                    </div>
                                    <div class="stop-float"></div>
                                </div>
                                <div class="form-group">
                                    <div class="control text wd-50-prc">
                                        <div class="label">Account Type</div>
                                        <div class="value">{{ $availableGroup->mtGroup->account_type ?? 'N?A' }}
                                        </div>
                                    </div>
                                    <div class="control text wd-50-prc">
                                        <div class="label">Trading Platform</div>
                                        <div class="value">
                                            {{ $availableGroup->mtGroup->tradingPlatform->name ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="stop-float"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if ($company_documents && !$company_documents->isEmpty())
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>Company Documents</h3>
                <div class="content">
                    @foreach ($company_documents as $doc)
                        <div class="wd-50-prc">
                            <div class="img-box">
                                <img style="height: 200px"
                                    src="{{ asset('storage/company-documents/' . $doc->path) }}" alt="">
                            </div>
                            <p>{{ str_replace(['_', '-'], '', $doc->type) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="new-page"></div>

        <div class="main-sections">
            <h3>Terms & Conditions</h3>
            <div class="content">
                <div class="form">
                    @if (isset($userExtra['trading_on_behalf']) || isset($userExtra['trading_on_behalf']))
                        <div class="form-group">
                            @isset($userExtra['trading_on_behalf'])
                                <div class="control text control text wd-1000-prc">
                                    <div class="label">Is Real Beneficiary?</div>
                                    <div class="value">{{ !$userExtra['trading_on_behalf'] ? 'Yes' : 'No' }}</div>
                                </div>
                            @endisset
                            <div class="stop-float"></div>
                        </div>
                    @endisset

                    <div class="form-group">
                        <div class="control text wd-1000-prc">
                            <div class="label">Trade on behalf of someone</div>
                            <div class="value">{{ $trading_on_behalf ? 'Yes' : 'No' }}</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="control text wd-1000-prc">
                            <div class="label">Politically exposed persons</div>
                            <div class="value">{{ $politically_person ? 'Yes' : 'No' }}</div>
                        </div>
                    </div>

                    @if ($show_political_position_name)
                        <div class="form-group">
                            <div class="control text wd-1000-prc">
                                <div class="label">Relationship, Facility name and political position</div>
                                <div class="value">{{ $political_position ?? '-' }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($show_political_position_confirm)
                        <div class="form-group">
                            <div class="control text wd-1000-prc">
                                <div class="label">Politically exposed person confirm</div>
                                <div class="value">{{ $politically_exposed_confirm ? 'Yes' : 'No' }}</div>
                            </div>
                        </div>
                    @endif

                    <div class="form-group">
                        <div class="control text wd-1000-prc">
                            <div class="label">I have no objection to receiving a phone call from the account
                                manager to complete the account opening procedures</div>
                            <div class="value">{{ $user?->userExtra?->receive_calls ? 'Yes' : 'No' }}</div>
                        </div>
                    </div>

						  	@if (!$isCorporate)
								<div class="form-group">
										<div class="control text wd-1000-prc">
											<div class="label">U.S. Citizenship</div>
											<div class="value">
												{{ !empty($userExtra) && $userExtra['us_citizen'] ? 'Yes' : 'No' }}
											</div>
										</div>
								</div>
							@endif
            </div>
        </div>
    </div>

</body>

</html>
