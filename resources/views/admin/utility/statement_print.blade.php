<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>&nbsp;</title>
    <style>
        /* Long bond paper (8.5in x 13in) in Landscape.
           margin: 0 suppresses browser-added print headers/footers (date, title, URL, page 1/1). */
        @page {
            size: 13in 8.5in;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            background: #e2e8f0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Centered cleanly inside the modal preview UI (both single & combined) */
        .preview-stage {
            width: 100%;
            min-height: 100vh;
            padding: 18px 16px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        /* Exact proportions matching reference sheet: ~3.45in x 7.85in per column */
        .sheet-table {
            border-collapse: collapse;
            border: 1px solid #000;
            background: #fff;
            table-layout: fixed;
            width: {{ count($bills) > 1 ? '6.9in' : '3.45in' }};
            height: 7.85in;
        }

        .sheet-cell {
            width: 3.45in;
            height: 7.85in;
            vertical-align: top;
            padding: 0;
            border-right: 1px solid #000;
        }

        .sheet-cell:last-child {
            border-right: none;
        }

        .stmt-col {
            padding: 12px 7px 24px 7px;
            font-size: 9pt;
            line-height: 1.28;
            color: #000;
            height: 100%;
        }

        .corp-name {
            font-size: 8.2pt;
            font-weight: 700;
            text-align: center;
            white-space: nowrap;
            margin: 0 0 11px 0;
            letter-spacing: -0.2px;
        }

        .corp-addr {
            font-size: 8.2pt;
            font-weight: 400;
            text-align: center;
            margin: 0 0 2px 0;
        }

        .corp-sub {
            font-size: 9.2pt;
            font-weight: 400;
            text-align: center;
            margin: 0 0 2px 0;
            letter-spacing: 0.15px;
        }

        .bill-kind {
            font-size: 8.8pt;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            margin: 0 0 14px 0;
        }

        .cust-block {
            margin: 0 0 10px 0;
        }

        .cust-name {
            font-size: 9.2pt;
            font-weight: 700;
            margin: 0 0 4px 0;
        }

        .cust-addr {
            font-size: 8.5pt;
            line-height: 1.32;
        }

        .cust-addr-label {
            font-size: 8.8pt;
            font-weight: 400;
        }

        .cust-addr-text {
            font-size: 7.4pt;
            font-weight: 400;
        }

        .rule-solid {
            border-top: 1px solid #000;
            margin: 7px 1px 8px 1px;
        }

        .rule-after-period {
            margin: 6px 1px 8px 1px;
        }

        .rule-tight {
            margin: 7px 1px 7px 1px;
        }

        .notice-heading {
            font-size: 11.8pt;
            font-weight: 400;
            text-align: center;
            margin: 3px 0 3px 0;
            letter-spacing: 0.25px;
        }

        .notice-period {
            font-size: 9pt;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            margin: 0 0 3px 0;
        }

        .reading-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .reading-table th {
            font-size: 8.8pt;
            font-weight: 700;
            text-align: center;
            padding: 2px 2px 4px 2px;
        }

        .reading-table td {
            font-size: 8.8pt;
            padding: 2.5px 2px;
            vertical-align: middle;
        }

        .col-desc { width: 38%; text-align: left; }
        .col-mid  { width: 34%; text-align: center; }
        .col-val  { width: 28%; text-align: center; }

        .charges-heading {
            font-size: 8.6pt;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            margin: 6px 0 5px 0;
        }

        .charges-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .charges-table th {
            font-size: 8.5pt;
            font-weight: 700;
            padding: 2px 2px 5px 2px;
            text-align: center;
        }

        .charges-table th.c-desc {
            text-align: center;
            width: 47%;
        }

        .charges-table th.c-comp {
            width: 28%;
        }

        .charges-table th.c-amt {
            width: 25%;
        }

        .charges-table td {
            font-size: 8.5pt;
            padding: 3px 2px;
            vertical-align: middle;
            height: 20px;
        }

        .charges-table td.c-desc-sm {
            font-size: 7.2pt;
            white-space: nowrap;
        }

        .charges-table td.c-comp-sm {
            font-size: 7.5pt;
        }

        .charges-table tr.spacer-row td {
            height: 20px;
        }

        .totals-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 30px;
        }

        .totals-table td {
            font-size: 8.8pt;
            font-weight: 700;
            padding: 2.5px 2px;
        }

        .totals-table td.t-label {
            width: 75%;
            text-align: left;
        }

        .totals-table td.t-amt {
            width: 25%;
            text-align: center;
        }

        .dates-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 26px;
        }

        .dates-table td {
            font-size: 8.5pt;
            font-weight: 400;
            padding: 2px 2px;
        }

        .dates-table td.d-label {
            width: 75%;
            text-align: left;
        }

        .dates-table td.d-val {
            width: 25%;
            text-align: center;
        }

        .note-block {
            margin-top: 18px;
            font-size: 8.5pt;
            line-height: 1.35;
        }

        .note-title {
            font-weight: 700;
            margin-bottom: 3px;
        }

        .conforme-block {
            margin-top: 30px;
            font-size: 8.5pt;
        }

        .conforme-label {
            font-weight: 700;
        }

        .conforme-name {
            margin-top: 32px;
            text-align: center;
            font-weight: 700;
            font-size: 8.8pt;
            text-transform: uppercase;
        }

        .conforme-role {
            text-align: center;
            font-size: 8.5pt;
            margin-top: 2px;
        }

        .fw-bold { font-weight: 700; }
        .text-center { text-align: center; }

        @media print {
            html, body {
                background: #fff;
                margin: 0;
                padding: 0;
            }
            /* Flush top-left with tight 4mm inset so the remaining blank paper on the right is usable */
            .preview-stage {
                display: block;
                width: auto;
                min-height: 0;
                padding: 4mm;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="preview-stage">
        <table class="sheet-table">
            <tr>
                @foreach($bills as $bill)
                    <td class="sheet-cell">
                        @include('admin.utility.partials.statement_column', ['bill' => $bill])
                    </td>
                @endforeach
            </tr>
        </table>
    </div>
</body>
</html>
