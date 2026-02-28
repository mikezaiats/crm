<tr>
    <td>{{ $app_payment_bank->account_number }}</td>
    <td>{{ $app_payment_bank->swift_code }}</td>
    <td>{{ $app_payment_bank->bank_name }}</td>
    <td>{{ $app_payment_bank->beneficiary_name ?? '-' }}</td>
    <td>{{ $app_payment_bank->created_at ?? '-' }}</td>
</tr>
