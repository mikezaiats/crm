<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@300&display=swap');

        * {
            font-family: 'Quicksand', sans-serif;
        }
        table * {
            text-align: start;
        }
    </style>
</head>
<head>
    <style>
        table,
        td,
        div,
        h1,
        p {
            font-family: Arial, sans-serif;
        }

        .mb-summary {
            display: none;
        }

        @media only screen and (max-width: 600px) {
            body {
                padding: 5px !important;
            }

            .mb-summary {
                display: block;
            }

            .dt-summary {
                display: none;
            }

            .h1_title {
                font-size: 21px !important;
            }

            .main_table {
                width: 100% !important;
            }

            .td_padding {
                padding: 36px 2px 42px 2px !important;
            }
        }

        /* table, td {border:2px solid #000000 !important;} */
    </style>
</head>
<body>
<div style=" direction: {{ $lang == "en" ? "ltr" : "rtl"}};">
    <table style="background: #42494e; border-collapse: collapse; border:none; max-width:800px; margin: 0 auto;">
        <tr>
            <td colspan="2"><img src="{{($headerImagePath)}}"
                                 style="max-width: 100%; width:800px;" alt=""/></td>
        </tr>
        <tr>
            <td style="color: white; text-align: {{ $lang == "en" ? "left" : "right"}};padding-left: 10px; padding-top: 3px; padding-bottom: 10px;">
                {{ $dailyReport }} </td>
            <td style="color: white; text-align: {{ $lang == "en" ? "right" : "left"}};padding-right: 10px; padding-top: 3px; padding-bottom: 10px;">
                {{$todayDate}} </td>
        </tr>
        <tr style="background: #ffffff;">
            <td colspan="2" style="text-align: center;padding-bottom:20px;">
                <p style="font-size: 18px;line-height: 1.9rem;">{!! $intro !!}</p>
            </td>
        </tr>
        <tr style="background: #ffffff;">
            <td colspan="2" style="text-align: center">
                {!! $bodyContent !!}
            </td>
        </tr>
        <tr style="background: #ffffff;">
            <td colspan="2" style="text-align: center">
                <p style="font-size: 18px;line-height: 1.9rem;">{!! $disclaimer !!}</p>
            </td>
        </tr>
        <tr style="background: #ffffff;">
            <td colspan="2">
                <a>
                    <img src="{{$footerImagePath}}" style="max-width: 100%; width:800px;" alt=""/>
                </a>
            </td>
        </tr>
    </table>
</div>
</body>

</html>
