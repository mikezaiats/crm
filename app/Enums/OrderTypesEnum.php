<?php

namespace App\Enums;

enum OrderTypesEnum: string
{
    case APPLICATION_VERIFICATION = 'application_verification';
    case COMPLETE_IB_OFFER = 'complete_ib_offer';
    case OPEN_A_DEMO_ACCOUNT = 'open_a_demo_account';
    case OPEN_A_REAL_ACCOUNT = 'open_a_real_account';
    case UPDATE_PROFILE_INFORMATION = 'update_profile_information';
    case UPDATE_PROFILE_DOCUMENTS = 'update_profile_documents';
    case UPDATE_ACCOUNT_LEVERAGE = 'update_account_leverage';
    case UPDATE_PROFILE_ADDRESS = 'update_profile_address';
    case JOIN_PARTNERSHIP_PROGRAM = 'join_partnership_program';
    case REQUEST_NEW_INSTRUMENT = 'request_new_instrument';
    case REQUEST_NEW_REPORT = 'request_new_report';
    case REQUEST_OPEN_MAM_ACCOUNT = 'request_open_mam_account';
    case REQUEST_MAM_ATTACH = 'request_mam_attach';
    case REQUEST_MAM_DETACH = 'request_mam_detach';
    case CHANGE_WALLET_CURRENCY = 'change_wallet_currency';
    case COMPLIANCE_REVIEW = 'compliance_review';
    case AFFILIATE_REVIEW = 'affiliate_review';
    case BECOME_SOPHISTICATED = 'become_sophisticated';
    case BECOME_WHOLESALE = 'become_wholesale';
    case CREATE_FINANCIAL_INFORMATION = 'create_financial_information';
    case DOCUMENTS_VERIFICATION = 'documents_verification';
    case UPDATE_USER_PASSWORD = 'update_user_password';

    /**
     * Check if this order type is document-related.
     */
    public function isDocumentRelated(): bool
    {
        return in_array($this, [
            self::UPDATE_PROFILE_DOCUMENTS,
            self::DOCUMENTS_VERIFICATION,
        ]);
    }

    /**
     * Check if this order type is verification-related.
     */
    public function isVerificationRelated(): bool
    {
        return in_array($this, [
            self::APPLICATION_VERIFICATION,
            self::DOCUMENTS_VERIFICATION,
            self::COMPLIANCE_REVIEW,
        ]);
    }
}
