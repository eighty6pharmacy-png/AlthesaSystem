@php
    $tz = config('app.timezone', 'Asia/Manila');
    $billingPeriodDate = $bill->billing_period ?? $bill->created_at;
    $billingMonthYear = strtoupper(\Carbon\Carbon::parse($billingPeriodDate)->format('F Y'));

    $prevDate = $bill->previous_reading_date
        ? \Carbon\Carbon::parse($bill->previous_reading_date)->format('d/m/Y')
        : \Carbon\Carbon::parse($bill->created_at)->subMonth()->format('d/m/Y');
    $currDate = $bill->current_reading_date
        ? \Carbon\Carbon::parse($bill->current_reading_date)->format('d/m/Y')
        : \Carbon\Carbon::parse($bill->created_at)->format('d/m/Y');

    $issuedDateFormatted = $bill->created_at ? \Carbon\Carbon::parse($bill->created_at)->format('d/m/Y') : 'N/A';
    $dueDateFormatted = $bill->due_date ? \Carbon\Carbon::parse($bill->due_date)->format('d/m/Y') : 'N/A';

    $fmtTrim = function ($val): string {
        $num = (float) ($val ?? 0);
        if (abs($num - round($num)) < 0.00001) {
            return (string) (int) round($num);
        }
        return rtrim(rtrim(number_format($num, 2, '.', ''), '0'), '.');
    };
    $fmtAmt = function ($val): string {
        return number_format((float) ($val ?? 0), 2, '.', '');
    };

    $currentCharges = (float) $bill->amount;
    $prevBalance = (float) ($bill->previous_balance ?? 0);
    $amountBeforeDue = $currentCharges + $prevBalance;

    $penaltyKey = $bill->type === 'electricity' ? 'electricity_penalty' : 'water_penalty';
    $penaltyRate = (float) (\App\Models\Setting::find($penaltyKey)?->value ?? 5);
    $penaltyAmount = round($amountBeforeDue * ($penaltyRate / 100), 2);
    $amountAfterDue = $amountBeforeDue + $penaltyAmount;

    $residentName = $bill->user->name ?? $bill->billed_to_name ?? 'Resident';
    $blockVal = $bill->lot->block ?? 'N/A';
    $lotVal = $bill->lot->lot_number ?? 'N/A';

    $isWater = $bill->type === 'water';

    if ($isWater) {
        $waterMinM3 = (float) (\App\Models\Setting::find('water_min_m3')?->value ?? 10);
        $waterMinRate = (float) (\App\Models\Setting::find('water_min_rate')?->value ?? 250.00);
        $excessM3 = max(0, (float) $bill->usage_value - $waterMinM3);
        if ($excessM3 > 0 && $currentCharges > $waterMinRate) {
            $waterExcessRate = round(($currentCharges - $waterMinRate) / $excessM3, 2);
            $excessCharge = $currentCharges - $waterMinRate;
        } else {
            $waterExcessRate = (float) (\App\Models\Setting::find('water_rate')?->value ?? 25.00);
            $excessCharge = $excessM3 * $waterExcessRate;
        }
        $displayMinRate = $currentCharges > 0 ? $waterMinRate : 0;
        $waterExcessComp = $excessM3 > 0
            ? ($fmtTrim($excessM3) . 'x' . $fmtTrim($waterExcessRate))
            : ('_x' . $fmtTrim($waterExcessRate));
        $waterExcessAmt = $excessCharge > 0 ? $fmtAmt($excessCharge) : '0';
    } else {
        $elecRate = (float) $bill->usage_value > 0
            ? ($currentCharges / (float) $bill->usage_value)
            : (float) (\App\Models\Setting::find('elec_rate')?->value ?? 10.00);
        $elecComp = $fmtTrim($bill->usage_value) . 'x' . number_format($elecRate, 2, '.', '');
    }
@endphp

<div class="stmt-col">
    <div class="corp-name">Mayon Builders Realty &amp; Development Corporation</div>
    <div class="corp-addr">Zone 1, Tagbong, Pili, Camarines Sur</div>
    <div class="corp-sub">STATEMENT OF ACCOUNT</div>
    <div class="bill-kind">{{ $isWater ? 'WATER BILL' : 'ELECTRICITY BILL' }}</div>

    <div class="cust-block">
        <div class="cust-name">Name: {{ $residentName }}</div>
        <div class="cust-addr">
            <span class="cust-addr-label">Address:</span>
            <span class="cust-addr-text">Block {{ $blockVal }}, Lot {{ $lotVal }}<br>Z1, Tagbong, Pili, Camarines Sur</span>
        </div>
    </div>

    <div class="rule-solid"></div>

    <div class="notice-heading">BILLING NOTICE</div>
    <div class="notice-period">{{ $billingMonthYear }}</div>

    <div class="rule-solid rule-after-period"></div>

    <table class="reading-table">
        <thead>
            <tr>
                <th class="col-desc"></th>
                <th class="col-mid">Date</th>
                <th class="col-val">Reading</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-bold">Previous</td>
                <td class="text-center">{{ $prevDate }}</td>
                <td class="text-center">{{ $fmtTrim($bill->previous_reading) }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Present</td>
                <td class="text-center">{{ $currDate }}</td>
                <td class="text-center">{{ $bill->current_reading !== null ? $fmtTrim($bill->current_reading) : '0' }}</td>
            </tr>
        </tbody>
    </table>

    <div class="rule-solid rule-tight"></div>

    <table class="reading-table">
        <tbody>
            <tr>
                <td class="col-desc">Consumption</td>
                <td class="col-mid text-center">:</td>
                <td class="col-val text-center">{{ $fmtTrim($bill->usage_value) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="rule-solid rule-tight"></div>

    <div class="charges-heading">SUMMARY OF CHARGES</div>

    <table class="charges-table">
        <thead>
            <tr>
                <th class="c-desc">Description</th>
                <th class="c-comp">Computation</th>
                <th class="c-amt">Amount</th>
            </tr>
        </thead>
        <tbody>
            @if($isWater)
                <tr>
                    <td class="c-desc-sm">Current Bill (Minimum)</td>
                    <td class="text-center">First {{ $fmtTrim($waterMinM3) }}m&sup3;</td>
                    <td class="text-center">{{ $fmtAmt($displayMinRate) }}</td>
                </tr>
                <tr>
                    <td class="c-desc-sm">Excess Consumption</td>
                    <td class="text-center">{{ $waterExcessComp }}</td>
                    <td class="text-center">{{ $waterExcessAmt }}</td>
                </tr>
            @else
                <tr class="spacer-row">
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Consumption</td>
                    <td class="text-center c-comp-sm">{{ $elecComp }}</td>
                    <td class="text-center">{{ $fmtAmt($currentCharges) }}</td>
                </tr>
            @endif
            <tr>
                <td>Previous Unpaid Bill</td>
                <td class="text-center">Arrears</td>
                <td class="text-center">{{ $fmtAmt($prevBalance) }}</td>
            </tr>
            <tr>
                <td>Late Payment Bill</td>
                <td class="text-center">{{ $fmtTrim($penaltyRate) }}%</td>
                <td class="text-center">{{ $fmtAmt($penaltyAmount) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="totals-table">
        <tbody>
            <tr>
                <td class="t-label">Amount Before {{ $dueDateFormatted }}</td>
                <td class="t-amt">{{ $fmtAmt($amountBeforeDue) }}</td>
            </tr>
            <tr>
                <td class="t-label">Amount After {{ $dueDateFormatted }}</td>
                <td class="t-amt">{{ $fmtAmt($amountAfterDue) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="dates-table">
        <tbody>
            <tr>
                <td class="d-label">Date Issued:</td>
                <td class="d-val">{{ $issuedDateFormatted }}</td>
            </tr>
            <tr>
                <td class="d-label">Due Date:</td>
                <td class="d-val">{{ $dueDateFormatted }}</td>
            </tr>
        </tbody>
    </table>

    <div class="note-block">
        <div class="note-title">Note:</div>
        <div class="note-text">Please settle your payable on/<br>before the due date. Thank you!</div>
    </div>

    <div class="conforme-block">
        <div class="conforme-label">Conforme:</div>
        <div class="conforme-name">{{ strtoupper($residentName) }}</div>
        <div class="conforme-role">Owner</div>
    </div>
</div>
