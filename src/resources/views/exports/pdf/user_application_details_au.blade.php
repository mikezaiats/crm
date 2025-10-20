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
    $isHolder = isset($holderData?->isHolder) && $holderData?->isHolder;
    $companyAllHolders = $data['companyAllHolders'];
    $company_documents = $company?->companyDocuments;
    $profession = $user->userExtra?->professionalism?->key;
    $userEligibility = $data['user_eligibility'];
    $isCorporate = $data['isCorporate'];
    $source = $application->affiliateWebsite->name;
    $lang = $user->language->abbreviation ?? 'en';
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
        <h3>MAIN CONTACT DETAILS</h3>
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
                        <div class="control text wd-50-prc">
                            <div class="label">Email</div>
                            <div class="value">{{ $user['email'] ?? '-' }}</div>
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
                            <div class="label">Date Of Birth</div>
                            <div class="value">{{ $user['birthdate'] ?? '-' }}</div>
                        </div>


                        <div class="stop-float"></div>
                    </div>


                    <div class="form-group">

                        <div class="control text wd-50-prc">
                            <div class="label">Country</div>
                            <div class="value">{{ $user['country']->name ?? '-' }}</div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Citizenship</div>
                            <div class="value">
                                {{ $userExtra['place_of_birth']['name'] ?? ($user->userCitizenship?->nationality ?? '-') }}
                            </div>
                        </div>
                        <div class="stop-float"></div>
                    </div>


                    <div class="form-group">
                        <div class="control text wd-50-prc">
                            <div class="label">Address</div>
                            <div class="value">{{ $user['address'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">City</div>
                            <div class="value">{{ !$user['city'] || trim($user['city']) == '' ? '-' : $user['city'] }}
                            </div>
                        </div>


                        <div class="stop-float"></div>
                    </div>



                    @if ($isHolder)
                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Is One Of The Shareholders?</div>
                                <div class="value">{{ $holderData?->isHolder ? 'Yes' : 'No' }}</div>
                            </div>
                            <div class="control text wd-50-prc">
                                <div class="label">Shareholding Percentage</div>
                                <div class="value">{{ $holderData?->percentage_shareholding }}%</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>
                    @endif

                </div>
            @else
                <div class="form">
                    <div class="form-group">
                        <div class="control text wd-25-prc">
                            <div class="label">Title</div>
                            <div class="value">{{ $userExtra['userTitle']['name'] ?? '-' }}</div>
                        </div>
                        <div class="control text  wd-75-prc">
                            <div class="label">Name</div>
                            <div class="value">{{ $user['first_name'] . ' ' . $user['last_name'] }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>

                    <div class="form-group">
                        <div class="control text wd-50-prc">
                            <div class="label">Email</div>
                            <div class="value">{{ $user['email'] ?? '-' }}</div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Phone number</div>
                            <div class="value">{{ $user['phone'] ?? '-' }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>



                    <div class="form-group">
                        <div class="control text wd-50-prc">
                            <div class="label">Place Of Residence</div>
                            <div class="value">{{ $user->country?->name }}</div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">City</div>
                            <div class="value">{{ !$user['city'] || trim($user['city']) == '' ? '-' : $user['city'] }}
                            </div>
                        </div>

                        <div class="stop-float"></div>
                    </div>

                    @isset($user->zip_code)
                        <div class="form-group">
                            <div class="control text wd-100-prc">
                                <div class="label">Zip Code</div>
                                <div class="value">{{ $user->zip_code }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>
                    @endisset



                    <div class="form-group">
                        <div class="control text wd-50-prc">
                            <div class="label">state</div>
                            <div class="value">
                                {{ isset($userExtra['province']['name']) && $userExtra['province']['name']
                                    ? $userExtra['province']['name']
                                    : '-' }}
                            </div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Current Residence Address</div>
                            <div class="value">{{ $user['address'] ?? '-' }}</div>
                        </div>

                        <div class="stop-float"></div>
                    </div>


                    <div class="form-group">
                        <div class="control text wd-50-prc">
                            <div class="label">Nationality</div>
                            <div class="value">
                                {{ $userExtra['place_of_birth']['name'] ?? ($user->userCitizenship?->nationality ?? '-') }}
                            </div>
                        </div>

                        <div class="control text wd-50-prc">
                            <div class="label">Date Of Birth</div>
                            <div class="value">{{ $user['birthdate'] ?? '-' }}</div>
                        </div>


                        <div class="stop-float"></div>
                    </div>
                </div>
            @endif
        </div>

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
                                <div class="label">Company Type</div>
                                <div class="value">
                                    {{ $company->companyType->type == 'Other' ? $company->company_type : $company->companyType->type }}
                                </div>
                            </div>
                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">ABN / ACN / Company No.</div>
                                <div class="value">{{ $company->company_number ?? '-' }}</div>
                            </div>
                            <div class="control text wd-50-prc">
                                <div class="label">Company's LEI No</div>
                                <div class="value">{{ $company?->lei_number ?? '-' }}</div>
                            </div>


                            <div class="stop-float"></div>
                        </div>

                        <div class="form-group">
                            <div class="control text wd-50-prc">
                                <div class="label">Company Country</div>
                                <div class="value">{{ $company->country?->name ?? '-' }}</div>
                            </div>

                            <div class="control text wd-50-prc">
                                <div class="label">Registered Address</div>
                                <div class="value">{{ $company->registered_address ?? '-' }}</div>
                            </div>

                            <div class="stop-float"></div>
                        </div>
                        <div class="form-group">
                            <div class="control text wd-100-prc">
                                <div class="label">Business Phone</div>
                                <div class="value">{{ $company->business_phone ?? '-' }}</div>
                            </div>
                            <div class="stop-float"></div>
                        </div>

                        @if (!empty($companyAllHolders))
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


                    </div>
                </div>
            </div>
        @endif

        @if (!empty($userEligibility))
            <div class="new-page"></div>

            <div class="main-sections">
                <h3>CLIENT ELIGIBILITY</h3>
                <div class="content">
                    <div class="form">
                        <div class="form-group">
                            @foreach ($userEligibility as $eligibility)
                                <div>
                                    <h4>{{ $eligibility['question'] }}</h4>
                                    {{-- Display Answer Text if available --}}
                                    @if (isset($eligibility['answer']))
                                        <p class="answer">{{ $eligibility['answer'] ?? '-' }}</p>
                                    @endif

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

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
                                        <p class="answer">Answer: {{ $source_of_fund_answers[$answerTextKey] ?? '-' }}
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

		  @if (!$isCorporate)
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

						</div>
				</div>
		  @endif
    </div>

</body>

</html>
