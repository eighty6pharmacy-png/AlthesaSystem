@php
    $isWater = ($utilityType ?? 'electricity') === 'water';
    $unitLabel = $isWater ? 'm³' : 'kWh';
    $accentColor = $isWater ? '#0284c7' : '#d97706';
    $accentBg = $isWater ? '#e0f2fe' : '#fef3c7';
    $utilityTitle = $isWater ? 'Water Meter Reading' : 'Electricity Meter Reading';
    $utilityIcon = $isWater ? '💧' : '⚡';

    $initElecRate = (float) (\App\Models\Setting::find('elec_rate')?->value ?? 10);
    $initWaterRate = (float) (\App\Models\Setting::find('water_rate')?->value ?? 15);
    $initWaterMinM3 = (float) (\App\Models\Setting::find('water_min_m3')?->value ?? 10);
    $initWaterMinRate = (float) (\App\Models\Setting::find('water_min_rate')?->value ?? 250);
@endphp

<!-- Admin Meter Reading Entry Modal -->
<div id="adminMeterReadingModal" class="bill-modal" style="display: none; align-items: center; justify-content: center; z-index: 2200; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(6px); padding: 20px;" onclick="if (event.target === this) closeMeterReadingModal()">
    <div class="bill-modal-content" style="max-width: 540px; width: 100%; max-height: 92vh; overflow-y: auto; padding: 0; border-radius: 18px; background: #ffffff; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);">
        <!-- Modal Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 20px 24px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; border-radius: 18px 18px 0 0;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: {{ $accentBg }}; color: {{ $accentColor }}; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                    {{ $utilityIcon }}
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0f172a;">{{ $utilityTitle }}</h3>
                    <div style="font-size: 12.5px; color: #64748b; margin-top: 2px;">
                        <span id="mrResidentName" style="font-weight: 700; color: #334155;">Resident</span>
                        <span>&bull;</span>
                        <span id="mrLotBadge" style="font-weight: 700; color: {{ $accentColor }};">Block - Lot -</span>
                    </div>
                </div>
            </div>
            <button type="button" onclick="closeMeterReadingModal()" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #64748b;">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 20px 24px;">
            <div id="mrBaselineNotice" style="display: none; padding: 11px 14px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; margin-bottom: 16px; font-size: 12.5px; color: #1e40af; line-height: 1.45;">
                <strong>Initial Meter Baseline:</strong> No prior reading recorded for this lot. Enter the starting physical meter reading as the Previous Reading.
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label for="mrPrevInput" style="font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.03em;">Previous ({{ $unitLabel }})</label>
                        <button type="button" id="mrTogglePrevBtn" onclick="toggleMeterPrevEdit()" style="background: none; border: none; font-size: 11px; font-weight: 700; color: {{ $accentColor }}; cursor: pointer; text-decoration: underline; padding: 0;">Unlock / Edit</button>
                    </div>
                    <input type="number" step="any" min="0" id="mrPrevInput" readonly oninput="recalcMeterReading()"
                           style="width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 14px; font-weight: 700; color: #0f172a; background: #f1f5f9; box-sizing: border-box;">
                    <div id="mrPrevHint" style="display: none; font-size: 10.5px; color: #64748b; margin-top: 4px;">Editable baseline or meter adjustment</div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label for="mrCurrInput" style="font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.03em;">Current ({{ $unitLabel }})</label>
                    </div>
                    <input type="number" step="any" min="0" id="mrCurrInput" placeholder="Enter reading" oninput="recalcMeterReading()"
                           style="width: 100%; padding: 10px 12px; border-radius: 10px; border: 1.5px solid {{ $accentColor }}; font-size: 14px; font-weight: 700; color: #0f172a; background: #ffffff; box-sizing: border-box;">
                    <div id="mrValidationWarn" style="display: none; font-size: 11px; font-weight: 600; color: #dc2626; margin-top: 4px;">Current reading cannot be lower than previous reading.</div>
                </div>
            </div>

            <!-- Live Bill Computation Box -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; flex-direction: column; gap: 9px; font-size: 13px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #64748b;">Consumption (Usage)</span>
                    <strong id="mrCalcUsage" style="color: #0f172a;">0.00 {{ $unitLabel }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #64748b;">Tariff Rate</span>
                    <span id="mrCalcRate" style="font-weight: 600; color: #334155;">—</span>
                </div>
                <div id="mrTierRow" style="display: none; justify-content: space-between; align-items: center; font-size: 11.5px; color: #475569; background: #eef2f6; padding: 5px 9px; border-radius: 6px;">
                    <span id="mrTierLabel">Minimum Base</span>
                    <span id="mrTierValue" style="font-weight: 700;">₱0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #64748b;">Current Month Charges</span>
                    <strong id="mrCalcCurrent" style="color: #0f172a;">₱0.00</strong>
                </div>
                <div id="mrArrearsRow" style="display: none; justify-content: space-between; align-items: center; color: #dc2626;">
                    <span>Previous Unpaid Balance</span>
                    <strong id="mrCalcArrears">₱0.00</strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 9px; border-top: 1px dashed #cbd5e1; font-size: 15px;">
                    <strong style="color: #0f172a;">Total Amount Due</strong>
                    <strong id="mrCalcTotal" style="color: {{ $accentColor }}; font-size: 17px;">₱0.00</strong>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="display: flex; justify-content: flex-end; gap: 10px; padding: 14px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; border-radius: 0 0 18px 18px;">
            <button type="button" class="btn btn-outline" onclick="closeMeterReadingModal()" style="padding: 9px 18px; font-size: 13px; font-weight: 700;">Cancel</button>
            <button type="button" id="mrSubmitBtn" onclick="submitMeterReading()" style="padding: 9px 20px; font-size: 13px; font-weight: 700; border: none; border-radius: 8px; background: {{ $accentColor }}; color: #ffffff; cursor: pointer;">Save Reading</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const UTILITY_TYPE = @json($isWater ? 'water' : 'electricity');
        const IS_WATER = @json($isWater);
        const UNIT_LABEL = @json($unitLabel);

        let mrRates = {
            elec_rate: {{ $initElecRate }},
            water_rate: {{ $initWaterRate }},
            water_min_m3: {{ $initWaterMinM3 }},
            water_min_rate: {{ $initWaterMinRate }},
        };

        let mrActiveBill = null;

        function refreshRatesFromApi() {
            return fetch('/api/settings', { headers: { 'Accept': 'application/json' } })
                .then(r => r.ok ? r.json() : null)
                .then(data => {
                    if (!data) return;
                    if (data.elec_rate !== undefined) mrRates.elec_rate = parseFloat(data.elec_rate) || mrRates.elec_rate;
                    if (data.water_rate !== undefined) mrRates.water_rate = parseFloat(data.water_rate) || mrRates.water_rate;
                    if (data.water_min_m3 !== undefined) mrRates.water_min_m3 = parseFloat(data.water_min_m3) || mrRates.water_min_m3;
                    if (data.water_min_rate !== undefined) mrRates.water_min_rate = parseFloat(data.water_min_rate) || mrRates.water_min_rate;
                })
                .catch(() => {});
        }

        function getBillsList() {
            if (typeof allBillsRaw !== 'undefined' && Array.isArray(allBillsRaw)) {
                return allBillsRaw;
            }
            const jsonEl = document.getElementById('cycle-bills-json');
            if (jsonEl) {
                try {
                    return JSON.parse(jsonEl.textContent) || [];
                } catch (e) {
                    return [];
                }
            }
            return [];
        }

        function setPrevEditable(editable, hintText) {
            const prevInput = document.getElementById('mrPrevInput');
            const toggleBtn = document.getElementById('mrTogglePrevBtn');
            const hint = document.getElementById('mrPrevHint');

            if (editable) {
                prevInput.removeAttribute('readonly');
                prevInput.style.background = '#ffffff';
                toggleBtn.textContent = 'Lock';
                if (hintText) hint.textContent = hintText;
                hint.style.display = 'block';
            } else {
                prevInput.setAttribute('readonly', 'readonly');
                prevInput.style.background = '#f1f5f9';
                toggleBtn.textContent = 'Unlock / Edit';
                hint.style.display = 'none';
            }
        }

        window.toggleMeterPrevEdit = function () {
            const prevInput = document.getElementById('mrPrevInput');
            const isReadonly = prevInput.hasAttribute('readonly');
            setPrevEditable(isReadonly, 'Editable baseline or meter adjustment');
            if (isReadonly) {
                prevInput.focus();
            }
            window.recalcMeterReading();
        };

        window.openMeterReadingModal = function (billId) {
            const bills = getBillsList();
            const bill = bills.find(b => String(b.db_id ?? b.id) === String(billId));
            if (!bill) {
                Swal.fire({ icon: 'error', title: 'Record Not Found', text: 'Unable to locate this billing record.' });
                return;
            }
            if (!bill.db_id) {
                Swal.fire({ icon: 'warning', title: 'No Active Bill', text: 'Please generate a billing cycle first before entering meter readings.' });
                return;
            }
            if (!IS_WATER && bill.provider_managed) {
                Swal.fire({ icon: 'info', title: 'Provider Managed', text: 'Electricity for this lot is directly managed by CASURECO.' });
                return;
            }
            if (String(bill.status || '').toLowerCase() === 'paid') {
                Swal.fire({ icon: 'info', title: 'Already Paid', text: 'This bill has already been marked as Paid. Readings cannot be modified.' });
                return;
            }

            mrActiveBill = bill;

            document.getElementById('mrResidentName').textContent = bill.resident || 'Resident';
            document.getElementById('mrLotBadge').textContent = bill.lot || (`B${bill.block} L${bill.lot_number}`);

            const prevInput = document.getElementById('mrPrevInput');
            const currInput = document.getElementById('mrCurrInput');
            const baselineNotice = document.getElementById('mrBaselineNotice');
            const toggleBtn = document.getElementById('mrTogglePrevBtn');
            const submitBtn = document.getElementById('mrSubmitBtn');

            const prevVal = parseFloat(bill.prev_reading) || 0;
            const hasReading = Boolean(bill.has_reading);
            const isBaseline = Boolean(bill.is_baseline) || prevVal === 0;

            prevInput.value = prevVal;
            currInput.value = hasReading ? (parseFloat(bill.curr_reading) || 0) : '';

            if (isBaseline) {
                baselineNotice.style.display = 'block';
                toggleBtn.style.display = 'none';
                setPrevEditable(true, 'Input initial starting meter baseline');
            } else {
                baselineNotice.style.display = 'none';
                toggleBtn.style.display = 'inline-block';
                setPrevEditable(false);
            }

            submitBtn.textContent = hasReading ? 'Update Reading' : 'Save Reading';
            submitBtn.disabled = false;

            const modal = document.getElementById('adminMeterReadingModal');
            modal.style.display = 'flex';

            window.recalcMeterReading();
            refreshRatesFromApi().then(() => window.recalcMeterReading());

            setTimeout(() => {
                currInput.focus();
            }, 60);
        };

        window.closeMeterReadingModal = function () {
            document.getElementById('adminMeterReadingModal').style.display = 'none';
            mrActiveBill = null;
        };

        window.recalcMeterReading = function () {
            const prevRaw = document.getElementById('mrPrevInput').value;
            const currRaw = document.getElementById('mrCurrInput').value;
            const prev = parseFloat(prevRaw) || 0;
            const curr = currRaw === '' ? NaN : parseFloat(currRaw);

            const warnEl = document.getElementById('mrValidationWarn');
            const hasCurr = !isNaN(curr);
            const isInvalid = hasCurr && curr < prev;
            warnEl.style.display = isInvalid ? 'block' : 'none';

            let usage = hasCurr ? Math.max(0, curr - prev) : 0;
            document.getElementById('mrCalcUsage').textContent = `${usage.toFixed(2)} ${UNIT_LABEL}`;

            let currentCharges = 0;
            const tierRow = document.getElementById('mrTierRow');

            if (IS_WATER) {
                const minM3 = mrRates.water_min_m3;
                const minRate = mrRates.water_min_rate;
                const excessRate = mrRates.water_rate;
                document.getElementById('mrCalcRate').textContent = `Base ₱${minRate.toFixed(2)} + ₱${excessRate.toFixed(2)}/m³ excess`;

                if (hasCurr && !isInvalid) {
                    if (usage <= minM3) {
                        currentCharges = minRate;
                        tierRow.style.display = 'flex';
                        document.getElementById('mrTierLabel').textContent = `Base charge (up to ${minM3.toFixed(2)} m³)`;
                        document.getElementById('mrTierValue').textContent = `₱${minRate.toFixed(2)}`;
                    } else {
                        const excess = usage - minM3;
                        currentCharges = minRate + (excess * excessRate);
                        tierRow.style.display = 'flex';
                        document.getElementById('mrTierLabel').textContent = `Base (₱${minRate.toFixed(2)}) + Excess (${excess.toFixed(2)} m³ × ₱${excessRate.toFixed(2)})`;
                        document.getElementById('mrTierValue').textContent = `₱${currentCharges.toFixed(2)}`;
                    }
                } else {
                    tierRow.style.display = 'none';
                }
            } else {
                const rate = mrRates.elec_rate;
                document.getElementById('mrCalcRate').textContent = `₱${rate.toFixed(2)} / kWh`;
                tierRow.style.display = 'none';
                if (hasCurr && !isInvalid) {
                    currentCharges = usage * rate;
                }
            }

            document.getElementById('mrCalcCurrent').textContent = `₱${currentCharges.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

            const arrears = parseFloat(mrActiveBill?.previous_balance) || 0;
            const arrearsRow = document.getElementById('mrArrearsRow');
            if (arrears > 0) {
                arrearsRow.style.display = 'flex';
                document.getElementById('mrCalcArrears').textContent = `₱${arrears.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            } else {
                arrearsRow.style.display = 'none';
            }

            const total = currentCharges + arrears;
            document.getElementById('mrCalcTotal').textContent = `₱${total.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        };

        window.submitMeterReading = async function () {
            if (!mrActiveBill) return;

            const prevRaw = document.getElementById('mrPrevInput').value;
            const currRaw = document.getElementById('mrCurrInput').value;

            if (currRaw === '' || isNaN(parseFloat(currRaw))) {
                Swal.fire({ icon: 'warning', title: 'Input Required', text: 'Please enter a valid current reading.' });
                return;
            }

            const prev = parseFloat(prevRaw) || 0;
            const curr = parseFloat(currRaw);

            if (prev < 0 || curr < 0) {
                Swal.fire({ icon: 'error', title: 'Invalid Reading', text: 'Meter readings cannot be negative.' });
                return;
            }

            if (curr < prev) {
                Swal.fire({ icon: 'error', title: 'Invalid Reading', text: `Current reading (${curr}) cannot be lower than previous reading (${prev}).` });
                return;
            }

            const cycleEl = document.getElementById('summaryMonth');
            const activeCycle = cycleEl ? cycleEl.value : '';
            const submitBtn = document.getElementById('mrSubmitBtn');
            const origText = submitBtn.textContent;
            submitBtn.textContent = 'Saving...';
            submitBtn.disabled = true;

            try {
                const response = await fetch('/admin/api/billing/reading', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        type: UTILITY_TYPE,
                        bill_id: mrActiveBill.db_id,
                        block: mrActiveBill.block,
                        lot: mrActiveBill.lot_number,
                        cycle: activeCycle,
                        previous_reading: prev,
                        current_reading: curr
                    })
                });

                const text = await response.text();
                let body = {};
                try {
                    body = JSON.parse(text);
                } catch (e) {
                    body = { success: false, message: 'Server returned an unexpected response.' };
                }

                if (response.ok && body.success) {
                    const residentName = mrActiveBill.resident || 'Resident';
                    const lotLabel = mrActiveBill.lot || '';
                    const amtFmt = Number(body.bill?.amount || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    const usageFmt = Number(body.bill?.usage || 0).toFixed(2);

                    window.closeMeterReadingModal();

                    await Swal.fire({
                        icon: 'success',
                        title: 'Reading Saved',
                        text: `${residentName} (${lotLabel}) — ${usageFmt} ${UNIT_LABEL} billed at ₱${amtFmt}.`,
                        timer: 2200,
                        showConfirmButton: true
                    });

                    if (typeof fetchCycle === 'function' && activeCycle) {
                        fetchCycle(activeCycle);
                    } else {
                        window.location.reload();
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed to Save Reading',
                        text: body.message || 'Unable to save meter reading.'
                    });
                }
            } catch (err) {
                console.error('Meter reading error:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'An unexpected error occurred while saving the meter reading.'
                });
            } finally {
                submitBtn.textContent = origText;
                submitBtn.disabled = false;
            }
        };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('adminMeterReadingModal');
                if (modal && modal.style.display === 'flex') {
                    window.closeMeterReadingModal();
                }
            }
        });
    })();
</script>
