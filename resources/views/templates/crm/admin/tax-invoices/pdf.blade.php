<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Document for Print</title>
	<style>
        @media print {
            body {
                margin: 0;
                padding: 0;
                font-family: Arial, sans-serif;
                color: #000;
            }

            .container {
                margin: 0;
                padding: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th, td {
                border: 1px solid #000;
                padding: 8px;
                text-align: left;
            }

            th {
                background-color: #dc3545;
                color: #fff;
            }

            tr:nth-child(odd) {
                background-color: #f9f9f9;
            }

            @page {
                size: A4;
                margin: 5mm;
                padding: 0;
            }

            .text-black {
                color: #000 !important;
            }
        }
	</style>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; color: #000;">
<div style="padding: 5px;">
	<div style="padding-bottom: 20px;">
		<div style="text-align: center;">
			<h3 style="color: #000; margin-bottom: 10px;">{{ $invoice->title }}</h3>

			@if($invoice->qr_code)
				<img style="border: 1px solid #000; margin-bottom: 10px; border-radius: 5px;"
					 src="{{ generate_qr($invoice->qr_code, 150) }}" alt="QR Code" title="Scan"/>
			@endif

			<p style="font-size: 20px; margin-bottom: 15px;"><strong>#{{ $invoice->reference_number }}</strong></p>
		</div>
		<hr style="border-top: 1px solid #000;">
	</div>
	<div>
		<div style="width: 65%; float: left;">
			<ul style="list-style-type: none; padding: 0;">
				<li style="margin-bottom: 10px;">
					<strong>To:</strong> {{ config('services.taxation.buyer_name') }}</li>
				<li style="margin-bottom: 10px;">Amman</li>
				<li style="margin-bottom: 10px;">Jordan</li>
			</ul>
		</div>
		<div style="width: 35%; float: right;">
			<ul style="list-style-type: none; padding: 0;">
				<li style="margin-bottom: 10px;"><strong>ID:</strong> #{{ $invoice->reference_number }}
				</li>
				<li style="margin-bottom: 10px;"><strong>Issue
						Date:</strong> {{ $invoice->issue_date->format('Y-m-d') }}</li>
				<li style="margin-bottom: 10px;">
					<strong>Status:</strong> {!! $invoice->status->getBadge() !!}</li>

				@if($invoice->isReturnInvoice())
					<li style="margin-bottom: 10px;">
						<strong>Returned from: </strong>
						{{ $invoice->originInvoice->reference_number }}
					</li>
				@endif
			</ul>
		</div>
		<div style="clear: both;"></div>
	</div>

	<div style="margin-top: 20px; text-align: center;">
		<table style="width: 100%; border-collapse: collapse;">
			<thead>
			<tr style="background-color: #f9f9f9;">
				<th style="border: 1px solid #000; padding: 8px;">#</th>
				<th style="border: 1px solid #000; padding: 8px;">Description</th>
				<th style="border: 1px solid #000; padding: 8px;">Qty</th>
				<th style="border: 1px solid #000; padding: 8px;">Unit Price</th>
				<th style="border: 1px solid #000; padding: 8px;">Amount</th>
			</tr>
			</thead>
			<tbody>
			<tr>
				<td style="border: 1px solid #000; padding: 8px;">1</td>
				<td style="border: 1px solid #000; padding: 8px;">{{ $invoice->title }}</td>
				<td style="border: 1px solid #000; padding: 8px;">{{ $invoice->quantity }}</td>
				<td style="border: 1px solid #000; padding: 8px;">{{ $invoice->currency }} {{ $invoice->amount }}</td>
				<td style="border: 1px solid #000; padding: 8px;">{{ $invoice->currency }} {{ $invoice->amount }}</td>
			</tr>
			</tbody>
		</table>
	</div>

	<div style="margin-top: 20px;">
		<div style="width: 60%; float: left;">
			<p><strong> Description: </strong></p>
			<p style="word-wrap: break-word; word-break: break-all;"> {{ $invoice->description }}</p>
			@if($invoice->isReturnInvoice())
				<p style="margin-top: 3px;"><strong> Return Reason: </strong></p>
				<p style="word-wrap: break-word; word-break: break-all;">  {{ $invoice->return_reason }}</p>
			@endif
		</div>
		<div style="width: 35%; float: right;">
			<ul style="list-style-type: none; padding: 0;">
				<li style="color: #000; margin-bottom: 10px;">
					<strong>SubTotal:</strong> {{ $invoice->currency }} {{ $invoice->amount }}</li>
				<li style="color: #000; margin-bottom: 10px;"><strong>Discount:</strong> {{ $invoice->currency }} 0.00
				</li>
			</ul>
			<p style="color: #000; font-size: 20px;"><strong>Total
					Amount:</strong> {{ $invoice->currency }} {{ $invoice->amount }}</p>
		</div>
		<div style="clear: both;"></div>
	</div>

	<hr style="border-top: 1px solid #000;">
</div>
</body>
</html>
