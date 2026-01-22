<?php

namespace App\Services;

use App\Models\ErrorLog;
use App\Models\TaxInvoice;
use Illuminate\Support\Facades\Http;

class TaxationService
{
    protected array $config;

    public function __construct()
    {
        $this->config = config('services.taxation');
    }

    public function sendInvoice(TaxInvoice $invoice): array
    {
        $invoice->loadMissing('originInvoice');

        $xml = $this->generateXMLBody($invoice);

        $response = Http::asJson()
            ->acceptJson()
            ->withHeaders([
                'Client-Id' => $this->config['client_id'],
                'Secret-Key' => $this->config['client_secret'],
            ])->post($this->config['api_url'], [
                'invoice' => base64_encode($xml),
            ]);

        $responseArray = $response->json();
        $status = data_get($responseArray, 'EINV_STATUS');

        if ($status !== 'SUBMITTED') {
            $user = auth()->user();
            $responseErrors = data_get($response->json(), 'EINV_RESULTS.ERRORS', []);

            $error = head($responseErrors)['EINV_MESSAGE'] ?? $responseArray['error'] ?? 'Failed to submit invoice';

            ErrorLog::create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'table_name' => 'tax_invoices',
                'error' => "$status : $error",
                'ip_address' => ip_address(),
                'request' => json_encode([
                    'invoice' => $invoice->toArray(),
                ]),
            ]);

            return [
                'status' => 'failed',
                'message' => $error,
            ];
        }

        return [
            'status' => 'success',
            'message' => 'Invoice submitted successfully',
            'qr_code' => data_get($responseArray, 'EINV_QR'),
        ];
    }

    private function generateXMLBody(TaxInvoice $taxInvoice): string
    {
        $isReturn = $taxInvoice->isReturnInvoice();

        $originInvoiceReferenceNumber = $taxInvoice->originInvoice?->reference_number;
        $originInvoiceUuid = $taxInvoice->originInvoice?->uuid;
        $originInvoiceAmount = $taxInvoice->originInvoice?->amount;

        $sellerName = $this->config['seller_name'];
        $sellerTin = $this->config['seller_tin'];
        $sellerSourceIncome = $this->config['seller_source_income'];
        $buyerName = $this->config['buyer_name'];
        $buyerTin = $this->config['buyer_tin'];

        $currencyCode = $taxInvoice->currency;
        $price = $isReturn ? $originInvoiceAmount : $taxInvoice->amount;
        $currencyID = $currencyCode == 'JOD' ? 'JO' : $currencyCode;
        $quantity = $taxInvoice->quantity;
        $issueDate = $taxInvoice->issue_date->format('Y-m-d');
        $referenceNumber = $taxInvoice->reference_number;
        $uuid = $taxInvoice->uuid;
        $returnReason = $taxInvoice->return_reason;
        $description = $taxInvoice->description;
        $title = $taxInvoice->title;

        $totalAmount = $price * $quantity;

        $xmlString = '<?xml version="1.0" encoding="UTF-8"?>';
        $xmlString .= '<Invoice xmlns="urn:oasis:names:specification:ubl:schema:xsd:Invoice-2" ';
        $xmlString .= 'xmlns:cac="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2" ';
        $xmlString .= 'xmlns:cbc="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2" ';
        $xmlString .= 'xmlns:ext="urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2">';
        $xmlString .= '<cbc:ProfileID>reporting:1.0</cbc:ProfileID>';
        $xmlString .= '<cbc:ID>'.$referenceNumber.'</cbc:ID>';
        $xmlString .= '<cbc:UUID>'.$uuid.'</cbc:UUID>';
        $xmlString .= '<cbc:IssueDate>'.$issueDate.'</cbc:IssueDate>';
        $xmlString .= '<cbc:InvoiceTypeCode name="021">'.($isReturn ? '381' : '388').'</cbc:InvoiceTypeCode>';
        $xmlString .= '<cbc:Note>'.$description.'</cbc:Note>';
        $xmlString .= '<cbc:DocumentCurrencyCode>'.$currencyCode.'</cbc:DocumentCurrencyCode>';
        $xmlString .= '<cbc:TaxCurrencyCode>'.$currencyCode.'</cbc:TaxCurrencyCode>';

        if ($isReturn) {
            $xmlString .= '<cac:BillingReference>';
            $xmlString .= '<cac:InvoiceDocumentReference>';
            $xmlString .= '<cbc:ID>'.$originInvoiceReferenceNumber.'</cbc:ID>';
            $xmlString .= '<cbc:UUID>'.$originInvoiceUuid.'</cbc:UUID>';
            $xmlString .= '<cbc:DocumentDescription>'.$originInvoiceAmount.'</cbc:DocumentDescription>';
            $xmlString .= '</cac:InvoiceDocumentReference>';
            $xmlString .= '</cac:BillingReference>';
        }

        $xmlString .= '<cac:AdditionalDocumentReference>';
        $xmlString .= '<cbc:ID>ICV</cbc:ID>';
        $xmlString .= '<cbc:UUID>'.$uuid.'</cbc:UUID>';
        $xmlString .= '</cac:AdditionalDocumentReference>';
        $xmlString .= '<cac:AccountingSupplierParty>';
        $xmlString .= '<cac:Party>';
        $xmlString .= '<cac:PostalAddress>';
        $xmlString .= '<cac:Country>';
        $xmlString .= '<cbc:IdentificationCode>JO</cbc:IdentificationCode>';
        $xmlString .= '</cac:Country>';
        $xmlString .= '</cac:PostalAddress>';
        $xmlString .= '<cac:PartyTaxScheme>';
        $xmlString .= '<cbc:CompanyID>'.$sellerTin.'</cbc:CompanyID>';
        $xmlString .= '<cac:TaxScheme>';
        $xmlString .= '<cbc:ID>VAT</cbc:ID>';
        $xmlString .= '</cac:TaxScheme>';
        $xmlString .= '</cac:PartyTaxScheme>';
        $xmlString .= '<cac:PartyLegalEntity>';
        $xmlString .= '<cbc:RegistrationName>'.$sellerName.'</cbc:RegistrationName>';
        $xmlString .= '</cac:PartyLegalEntity>';
        $xmlString .= '</cac:Party>';
        $xmlString .= '</cac:AccountingSupplierParty>';
        $xmlString .= '<cac:AccountingCustomerParty>';
        $xmlString .= '<cac:Party>';
        $xmlString .= '<cac:PartyIdentification>';
        $xmlString .= '<cbc:ID schemeID="TN">'.$buyerTin.'</cbc:ID>';
        $xmlString .= '</cac:PartyIdentification>';
        $xmlString .= '<cac:PostalAddress>';
        $xmlString .= '<cbc:PostalZone>23432</cbc:PostalZone>';
        $xmlString .= '<cac:Country>';
        $xmlString .= '<cbc:IdentificationCode>JO</cbc:IdentificationCode>';
        $xmlString .= '</cac:Country>';
        $xmlString .= '</cac:PostalAddress>';
        $xmlString .= '<cac:PartyTaxScheme>';
        $xmlString .= '<cac:TaxScheme>';
        $xmlString .= '<cbc:ID>VAT</cbc:ID>';
        $xmlString .= '</cac:TaxScheme>';
        $xmlString .= '</cac:PartyTaxScheme>';
        $xmlString .= '<cac:PartyLegalEntity>';
        $xmlString .= '<cbc:RegistrationName>'.$buyerName.'</cbc:RegistrationName>';
        $xmlString .= '</cac:PartyLegalEntity>';
        $xmlString .= '</cac:Party>';
        $xmlString .= '<cac:AccountingContact>';
        $xmlString .= '<cbc:Telephone></cbc:Telephone>';
        $xmlString .= '</cac:AccountingContact>';
        $xmlString .= '</cac:AccountingCustomerParty>';
        $xmlString .= '<cac:SellerSupplierParty>';
        $xmlString .= '<cac:Party>';
        $xmlString .= '<cac:PartyIdentification>';
        $xmlString .= '<cbc:ID>'.$sellerSourceIncome.'</cbc:ID>';
        $xmlString .= '</cac:PartyIdentification>';
        $xmlString .= '</cac:Party>';
        $xmlString .= '</cac:SellerSupplierParty>';

        if ($isReturn) {
            $xmlString .= '<cac:PaymentMeans>';
            $xmlString .= '<cbc:PaymentMeansCode listID="UN/ECE 4461">10</cbc:PaymentMeansCode>';
            $xmlString .= '<cbc:InstructionNote>'.$returnReason.'</cbc:InstructionNote>';
            $xmlString .= '</cac:PaymentMeans>';
        }

        $xmlString .= '<cac:AllowanceCharge>';
        $xmlString .= '<cbc:ChargeIndicator>false</cbc:ChargeIndicator>';
        $xmlString .= '<cbc:AllowanceChargeReason>discount</cbc:AllowanceChargeReason>';
        $xmlString .= '<cbc:Amount currencyID="'.$currencyID.'">0.00</cbc:Amount>';
        $xmlString .= '</cac:AllowanceCharge>';
        $xmlString .= '<cac:LegalMonetaryTotal>';
        $xmlString .= '<cbc:TaxExclusiveAmount currencyID="'.$currencyID.'">'.$totalAmount.'</cbc:TaxExclusiveAmount>';
        $xmlString .= '<cbc:TaxInclusiveAmount currencyID="'.$currencyID.'">'.$totalAmount.'</cbc:TaxInclusiveAmount>';
        $xmlString .= '<cbc:AllowanceTotalAmount currencyID="'.$currencyID.'">0.00</cbc:AllowanceTotalAmount>';
        $xmlString .= '<cbc:PayableAmount currencyID="'.$currencyID.'">'.$totalAmount.'</cbc:PayableAmount>';
        $xmlString .= '</cac:LegalMonetaryTotal>';
        $xmlString .= '<cac:InvoiceLine>';
        $xmlString .= '<cbc:ID>1</cbc:ID>';
        $xmlString .= '<cbc:InvoicedQuantity unitCode="PCE">'.$quantity.'</cbc:InvoicedQuantity>';
        $xmlString .= '<cbc:LineExtensionAmount currencyID="'.$currencyID.'">'.$totalAmount.'</cbc:LineExtensionAmount>';
        $xmlString .= '<cac:Item>';
        $xmlString .= '<cbc:Name>'.$title.'</cbc:Name>';
        $xmlString .= '</cac:Item>';
        $xmlString .= '<cac:Price>';
        $xmlString .= '<cbc:PriceAmount currencyID="'.$currencyID.'">'.$price.'</cbc:PriceAmount>';
        $xmlString .= '<cac:AllowanceCharge>';
        $xmlString .= '<cbc:ChargeIndicator>false</cbc:ChargeIndicator>';
        $xmlString .= '<cbc:AllowanceChargeReason>DISCOUNT</cbc:AllowanceChargeReason>';
        $xmlString .= '<cbc:Amount currencyID="'.$currencyID.'">0.00</cbc:Amount>';
        $xmlString .= '</cac:AllowanceCharge>';
        $xmlString .= '</cac:Price>';
        $xmlString .= '</cac:InvoiceLine>';
        $xmlString .= '</Invoice>';

        return $xmlString;
    }
}
