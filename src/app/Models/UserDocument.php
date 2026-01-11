<?php

namespace App\Models;

use App\Models\Scopes\UserDocumentScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserDocument extends Model
{
    use SoftDeletes;
    use UserDocumentScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $document_types = [
        'id_card_1' => 'Front ID',
        'id_card_2' => 'Back ID',
        'passport' => 'Passport Page 1',
        'passport_2' => 'Passport Page 2',
        'residence_permit' => 'Residence Permit',
        'utility_bill' => 'Proof of Address',
        'signature' => 'Proof of Signature',
        'financial_statement' => 'Financial Statement',
        'organization_establishment' => 'Organization Establishment',
        'directors_meeting' => 'Directors Meeting',
        'directors_approval' => 'Directors Approval',
        'responsible_person_id' => 'Responsible Person ID',
        'drivers' => 'Driver License',
        'drivers_1' => 'Front Driver License',
        'drivers_2' => 'Back Driver License',
        'certificate_of_incorporation' => 'Certificate Of Incorporation',
        'company_proof_address' => 'Company’s Proof of Address',
        'company_operational_document' => 'Company Operational Document',
        'company_authorization' => 'Company Authorization',
        'client_eligibility_soph_doc' => 'Client Eligibility SOPH Doc',
        'wholesale_information_soph_doc' => 'Wholesale Information SOPH Doc',
        'wholesale_acknowledgment_soph_doc' => 'Wholesale Acknowledgment SOPH Doc',
        'accountant_certificate_whole_doc' => 'Accountant Certificate Whole Doc',
        'wholesale_information_whole_doc' => 'Wholesale Information Whole Doc',
        'wholesale_acknowledgment_whole_doc' => 'Wholesale Acknowledgment Whole Doc',
        'back_of_the_proof_of_identification' => 'Back of the Proof of Identification',
        'back_of_the_proof_of_identification_holders' => 'Back of the Proof of Identification Holders',
        'selfie' => 'Selfie',
        'others' => 'Others',
    ];

    public static $sophisticated_documents = [
        'client_eligibility_soph_doc',
        'wholesale_information_soph_doc',
        'wholesale_acknowledgment_soph_doc',
    ];

    public static $wholesale_documents = [
        'accountant_certificate_whole_doc',
        'wholesale_information_whole_doc',
        'wholesale_acknowledgment_whole_doc',
    ];

    public static $proof_of_residence_types = [
        'proof_of_residence',
        'declaration_of_address',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::creating(function (self $document) {
            $document->document_type_id = DocumentType::key($document->type)->value('id');
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }
}
