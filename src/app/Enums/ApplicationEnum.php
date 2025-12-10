<?php

namespace App\Enums;

enum ApplicationEnum
{
    public static function getProfileStrengthAttributes(): array
    {
        return [
            // au
            1 => [
                'individual' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'client_eligibility' => 0,
                    'target_market_determination' => 0,
                    'questionnaire_for_client_risk' => 0,
                    'employment_information' => 0,
                    'terms_and_conditions' => 0,
                    'contact_method' => 0,
                ],
                'joint' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'client_eligibility' => 0,
                    'target_market_determination' => 0,
                    'questionnaire_for_client_risk' => 0,
                    'employment_information' => 0,
                    'terms_and_conditions' => 0,
                    'contact_method' => 0,
                ],
                'demo' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'client_eligibility' => 0,
                    'target_market_determination' => 0,
                    'questionnaire_for_client_risk' => 0,
                    'employment_information' => 0,
                    'terms_and_conditions' => 0,
                    'contact_method' => 0,
                ],
                'corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'client_eligibility' => 0,
                    'target_market_determination' => 0,
                    'questionnaire_for_client_risk' => 0,
                ],
                'employee' => [
                    'profile_information' => 0.5,
                ],
                'admin' => [
                    'profile_information' => 0.5,
                ],
                'whitelabel' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'client_eligibility' => 0,
                    'target_market_determination' => 0,
                    'questionnaire_for_client_risk' => 0,
                ],
                'agent' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'hybrid' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'affiliate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'referral' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'agent-corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'client_eligibility' => 0,
                    'ib_offer' => 0,
                ],
            ],
            //jo
            2 => [
                'individual' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'employment_information' => 0,
                    'source_of_income' => 0,
                    'terms_and_conditions' => 0,
                ],
                'joint' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'employment_information' => 0,
                    'source_of_income' => 0,
                    'terms_and_conditions' => 0,
                ],
                'demo' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'employment_information' => 0,
                    'source_of_income' => 0,
                    'terms_and_conditions' => 0,
                ],
                'corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'company_managers' => 0,
                    'company_signatories' => 0,
                    'company_individuals' => 0,
                    'terms_and_conditions' => 0,
                ],
                'employee' => [
                    'profile_information' => 0.5,
                ],
                'admin' => [
                    'profile_information' => 0.5,
                ],
                'whitelabel' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'company_managers' => 0,
                    'company_signatories' => 0,
                    'company_individuals' => 0,
                ],
                'agent' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'hybrid' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'affiliate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'referral' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'agent-corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'company_managers' => 0,
                    'company_signatories' => 0,
                    'company_individuals' => 0,
                    'terms_and_conditions' => 0,
                    'ib_offer' => 0,
                ],
            ],
            // global
            3 => [
                'individual' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'source_of_income' => 0,
                    'terms_and_conditions' => 0,
                ],
                'joint' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'source_of_income' => 0,
                    'terms_and_conditions' => 0,
                ],
                'demo' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'source_of_income' => 0,
                    'terms_and_conditions' => 0,
                ],
                'corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'source_of_income' => 0,
                    'company_documents' => 0,
                ],
                'employee' => [
                    'profile_information' => 0.5,
                ],
                'admin' => [
                    'profile_information' => 0.5,
                ],
                'whitelabel' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                ],
                'agent' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'terms_and_conditions' => 0,
                    'ib_offer' => 0,
                ],
                'hybrid' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'affiliate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'referral' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'agent-corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'source_of_income' => 0,
                    'company_documents' => 0,
                    'ib_offer' => 0,
                ],
            ],
            // africa
            4 => [
                'individual' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'employment_information' => 0,
                    'source_of_income' => 0,
                    'politically_person' => 0,
                    'terms_and_conditions' => 0,
                ],
                'joint' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'employment_information' => 0,
                    'source_of_income' => 0,
                    'politically_person' => 0,
                    'terms_and_conditions' => 0,
                ],
                'demo' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'employment_information' => 0,
                    'source_of_income' => 0,
                    'politically_person' => 0,
                    'terms_and_conditions' => 0,
                ],
                'corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'source_of_income' => 0,
                    'company_documents' => 0,
                ],
                'employee' => [
                    'profile_information' => 0.5,
                ],
                'admin' => [
                    'profile_information' => 0.5,
                ],
                'whitelabel' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                ],
                'agent' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'hybrid' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'affiliate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'referral' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'ib_offer' => 0,
                    'terms_and_conditions' => 0,
                ],
                'agent-corporate' => [
                    'profile_information' => 0.5,
                    'documents' => 0,
                    'company_profile' => 0,
                    'company_holders' => 0,
                    'source_of_income' => 0,
                    'company_documents' => 0,
                    'ib_offer' => 0,
                ],
            ],
            5 => [
                'individual' => [
                    'profile_information' => 0.5,
                    'source_of_income' => 0,
                    'documents' => 0,
                    'trading_experience' => 0,
                    'investment_knowledge' => 0,
                    'ability_to_bear_losses' => 0,
                    'terms_and_conditions' => 0,
                ],
                'demo' => [
                    'profile_information' => 0.5,
                    'source_of_income' => 0,
                    'documents' => 0,
                    'trading_experience' => 0,
                    'investment_knowledge' => 0,
                    'ability_to_bear_losses' => 0,
                    'terms_and_conditions' => 0,
                ],
                'employee' => [
                    'profile_information' => 0.5,
                ],
                'admin' => [
                    'profile_information' => 0.5,
                ],
            ]
        ];
    }
}
