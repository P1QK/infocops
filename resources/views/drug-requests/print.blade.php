<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>{{ $copyType === 'copy' ? 'สำเนาสำหรับฝ่ายจัดซื้อ' : 'ใบจริงเสนอผู้บริหาร' }} — {{ $drugRequest->request_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm 14mm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Sarabun', 'TH Sarabun New', 'Thonburi', 'Tahoma', sans-serif;
            font-size: 13px;
            line-height: 1.45;
            color: #111;
            margin: 0;
            background: #e2e8f0;
        }
        .toolbar {
            background: #0f766e;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .toolbar a, .toolbar button {
            background: #fff;
            color: #0f766e;
            border: none;
            border-radius: 6px;
            padding: 7px 14px;
            font-weight: 700;
            font-family: inherit;
            font-size: 13.5px;
            cursor: pointer;
            text-decoration: none;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 14px auto;
            background: #fff;
            padding: 12mm 14mm;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.14);
            position: relative;
        }
        .watermark {
            position: fixed;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-32deg);
            font-size: 56px;
            font-weight: 800;
            color: rgba(190, 18, 60, 0.11);
            border: 6px solid rgba(190, 18, 60, 0.14);
            padding: 10px 30px;
            pointer-events: none;
            white-space: nowrap;
        }
        .doc-copy-banner {
            text-align: center;
            padding: 5px 10px;
            font-weight: 800;
            font-size: 13.5px;
            margin-bottom: 8px;
            border-radius: 4px;
        }
        .banner-copy { background: #ffe4e6; color: #9f1239; border: 1.5px solid #be123c; }
        .banner-original { background: #f0fdfa; color: #115e59; border: 1.5px solid #0f766e; }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 2px solid #111;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }
        .header-logo-wrap {
            width: 115px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            font-size: 10.5px;
        }
        .hospital-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            margin-bottom: 2px;
        }
        .header-center { text-align: center; flex: 1; }
        .header-center h1 { margin: 0; font-size: 16px; }
        .header-center h2 { margin: 2px 0; font-size: 15px; font-weight: 700; }
        .header-center p { margin: 0; font-size: 14px; font-weight: 700; }
        table.form-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        table.form-box td, table.form-box th {
            border: 1px solid #222;
            padding: 5px 8px;
            vertical-align: top;
        }
        .drug-banner {
            text-align: center;
            font-size: 16px;
            font-weight: 800;
            background: #f8fafc;
        }
        .highlight-pay {
            background: #fef08a;
            font-weight: 800;
            padding: 4px 8px;
            display: inline-block;
            border: 1px solid #ca8a04;
            margin-top: 4px;
        }
        .chk {
            display: inline-block;
            width: 13px;
            height: 13px;
            border: 1px solid #111;
            text-align: center;
            line-height: 11px;
            font-size: 11px;
            font-weight: 800;
            margin-right: 4px;
        }
        .sig-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 12px;
        }
        .sig-box { flex: 1; text-align: center; }
        .footer-meta {
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            font-size: 11.5px;
            color: #444;
        }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { margin: 0; padding: 0; box-shadow: none; width: auto; min-height: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>
            <strong>{{ $copyType === 'copy' ? 'โหมดพิมพ์สำเนา — สำหรับฝ่ายจัดซื้อ' : 'โหมดพิมพ์ใบจริง — เสนอผู้บริหารลงนามเป็นลายลักษณ์อักษร' }}</strong>
            ({{ $drugRequest->request_number }})
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('drug-requests.print', [$drugRequest, 'type' => $copyType === 'copy' ? 'original' : 'copy']) }}">
                สลับเป็น {{ $copyType === 'copy' ? 'ใบจริง (ผู้บริหาร)' : 'สำเนา (ฝ่ายจัดซื้อ)' }}
            </a>
            <button type="button" onclick="window.print()">พิมพ์เอกสาร (Print A4)</button>
            <a href="{{ route('drug-requests.show', $drugRequest) }}">กลับหน้ารายละเอียด</a>
        </div>
    </div>

    <div class="sheet">
        @if ($copyType === 'copy')
            <div class="watermark">สำเนา — ฝ่ายจัดซื้อ</div>
            <div class="doc-copy-banner banner-copy">
                สำเนา (COPY) — สำหรับส่งฝ่ายจัดซื้อดำเนินการจัดหายา (ผ่านการตรวจสอบคณะกรรมการแล้ว)
            </div>
        @else
            <div class="doc-copy-banner banner-original">
                ฉบับจริง (ORIGINAL) — สำหรับเสนอผู้บริหารพิจารณาอนุมัติใช้ยาเป็นลายลักษณ์อักษร
            </div>
        @endif

        <div class="header-row">
            <div class="header-logo-wrap">
                <img src="{{ asset('images/hospital-logo.jpg') }}" alt="ตราโรงพยาบาลสวรรค์ประชารักษ์" class="hospital-logo">
                <strong>{{ $drugRequest->drug?->drug_code }}</strong>
            </div>
            <div class="header-center">
                <h1>โรงพยาบาลสวรรค์ประชารักษ์ (Sawanpracharuk Hospital)</h1>
                <h2>High Cost Oncology Drug Under Regulation</h2>
                <p>ใบกำกับการใช้ยาและประเมินการใช้ยา (DUE — Non-OCPA)</p>
            </div>
            <div style="width:125px; text-align:right; font-size:11.5px;">
                เลขที่คำขอ<br><strong>{{ $drugRequest->request_number }}</strong><br>
                วันที่ {{ $drugRequest->formatThaiDate($drugRequest->requested_date) }}
            </div>
        </div>

        <table class="form-box">
            <tr>
                <td colspan="2">
                    <strong>ชื่อ-นามสกุล:</strong> {{ $drugRequest->patient_name }}
                    &nbsp;&nbsp; <strong>เพศ:</strong>
                    <span class="chk">{{ $drugRequest->gender === 'male' ? '✓' : '' }}</span>ชาย
                    <span class="chk">{{ $drugRequest->gender === 'female' ? '✓' : '' }}</span>หญิง
                    <br>
                    <strong>BW:</strong> {{ $drugRequest->weight_kg ?: '......' }} kg
                    &nbsp; <strong>Ht:</strong> {{ $drugRequest->height_cm ?: '......' }} cm
                    &nbsp; <strong>BSA:</strong> {{ $drugRequest->bsa !== null ? number_format($drugRequest->bsa, 2) : '......' }} m²
                    &nbsp;&nbsp; <strong>HN:</strong> {{ $drugRequest->hn }}
                    &nbsp;&nbsp; <strong>สิทธิการรักษา:</strong> {{ $drugRequest->rights_type }}
                </td>
            </tr>
            <tr>
                <td colspan="2" class="drug-banner">
                    {{ $drugRequest->requested_drug_display_name }}
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:center; font-weight:700; font-size:12.5px;">
                    ข้อมูลประกอบการอนุมัติและข้อมูลการใช้ยา (การวินิจฉัย: {{ $drugRequest->cancer_diagnosis }} {{ $drugRequest->cancer_stage ? '(' . $drugRequest->cancer_stage . ')' : '' }})
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    @if ($drugRequest->custom_drug_name)
                        <div style="margin-bottom:4px;">
                            <strong>ยากลุ่ม:</strong>
                            @foreach (\App\Models\DrugApprovalRequest::CUSTOM_DRUG_GROUPS as $grp)
                                &nbsp;<span class="chk">{{ $drugRequest->custom_drug_group === $grp ? '✓' : '' }}</span>{{ $grp }}
                            @endforeach
                        </div>
                        @if ($drugRequest->custom_fda_indication)
                            <div style="margin-bottom:4px;"><strong>ข้อบ่งชี้ตามที่ได้รับขึ้นทะเบียนอาหารและยา (อย.):</strong> {{ $drugRequest->custom_fda_indication }}</div>
                        @endif
                    @endif
                    <strong>ข้อบ่งชี้:</strong> {{ $drugRequest->drug?->indication_header }}
                    @if (!empty($drugRequest->drug?->indication_criteria))
                        <div style="margin:4px 0 4px 10px;">
                            @foreach ($drugRequest->drug->indication_criteria as $crit)
                                @php $isChecked = in_array($crit, $drugRequest->checked_indications ?? [], true); @endphp
                                <div><span class="chk">{{ $isChecked ? '✓' : '' }}</span> {{ $crit }}</div>
                            @endforeach
                        </div>
                    @endif
                    @if ($drugRequest->other_indication)
                        <div style="margin-top:4px;"><strong>ข้อบ่งชี้อื่น (ไม่ตรงเงื่อนไขการเบิกจ่าย):</strong> {{ $drugRequest->other_indication }}</div>
                    @endif
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>ยาที่ขออนุมัติ:</strong> {{ $drugRequest->requested_drug_display_name }}
                    &nbsp;&nbsp; <strong>ขนาดยา:</strong> {{ $drugRequest->requested_dose ?: '-' }}<br>
                    <strong>ราคายาต่อเดือน:</strong> {{ number_format((float) $drugRequest->monthly_cost, 2) }} บาท
                    &times; <strong>{{ $drugRequest->requested_months }}</strong> เดือน
                    = <strong>{{ number_format((float) $drugRequest->estimated_total_cost, 2) }} บาท</strong>
                    &nbsp;&nbsp;|&nbsp;&nbsp; <strong>จะเริ่มใช้ยาวันที่:</strong> {{ $drugRequest->formatThaiDate($drugRequest->planned_start_date) }}<br>
                    <span class="highlight-pay">
                        ****** เงื่อนไขการชำระเงิน (Non-OCPA): {{ $drugRequest->payment_label }}
                        @if ($drugRequest->is_w34_snapshot) [อยู่ในรายการ ว.34] @endif
                    </span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>ประวัติการใช้ยาที่ผ่านมา (DUE):</strong>
                    <table style="width:100%; border-collapse:collapse; margin-top:4px; font-size:12px;">
                        <tr>
                            <th style="border:1px solid #555; padding:3px 5px; width:45px;">Line</th>
                            <th style="border:1px solid #555; padding:3px 5px;">ยา / สูตรยาเดิม</th>
                            <th style="border:1px solid #555; padding:3px 5px; width:95px;">ระยะเวลา/รอบ</th>
                            <th style="border:1px solid #555; padding:3px 5px; width:75px;">ตอบสนอง</th>
                            <th style="border:1px solid #555; padding:3px 5px;">เหตุผลที่หยุด/เปลี่ยนยา &amp; ADR</th>
                        </tr>
                        @foreach ($drugRequest->dueHistories as $h)
                            <tr>
                                <td style="border:1px solid #555; padding:3px 5px; text-align:center;">L{{ $h->line_of_therapy }}</td>
                                <td style="border:1px solid #555; padding:3px 5px;">{{ $h->previous_drug_regimen }}</td>
                                <td style="border:1px solid #555; padding:3px 5px;">{{ $h->duration_or_cycles ?: '-' }}</td>
                                <td style="border:1px solid #555; padding:3px 5px;">{{ $h->treatment_response ?: '-' }}</td>
                                <td style="border:1px solid #555; padding:3px 5px;">{{ trim(($h->reason_for_discontinuation ?: '') . ($h->adverse_events_notes ? ' / ' . $h->adverse_events_notes : '')) ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </table>
                    @if ($drugRequest->clinical_justification)
                        <div style="margin-top:4px; font-size:12px;"><strong>ข้อมูลคลินิก/CPG:</strong> {{ $drugRequest->cpg_protocol_reference ? '[' . $drugRequest->cpg_protocol_reference . '] ' : '' }}{{ $drugRequest->clinical_justification }}</div>
                    @endif
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>กรณีขอต่ออายุตั้งแต่ครั้งที่สอง — ผลการรักษา มีการตอบสนอง:</strong>
                    @foreach (\App\Models\DrugApprovalRequest::RENEWAL_RESPONSES as $resp)
                        &nbsp;<span class="chk">{{ $drugRequest->request_type === 'renewal' && $drugRequest->renewal_response === $resp ? '✓' : '' }}</span>{{ $resp }}
                    @endforeach
                    <br>
                    <strong>เหตุผลของการใช้ยานอกบัญชียาหลักแห่งชาติ:</strong>
                    @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $code)
                        &nbsp;<span class="chk">{{ $drugRequest->ned_reason === $code ? '✓' : '' }}</span>{{ $code }}
                    @endforeach
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong><u>ขอรับรองว่าข้อมูลข้างต้นเป็นความจริงทุกประการ</u></strong><br>
                    ลงนามแพทย์ผู้สั่งใช้ยา .................................................... ({{ $drugRequest->physician_name }})
                    &nbsp; ว. <strong>{{ $drugRequest->physician_license_no ?: '................' }}</strong>
                    &nbsp; วันที่ {{ $drugRequest->formatThaiDate($drugRequest->requested_date) }}<br>
                    <span class="chk">✓</span> {{ $drugRequest->physician_specialty ?: 'อายุรแพทย์สาขา Oncology' }}
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>ผลการตรวจสอบของคณะกรรมการ (ตรวจสอบความครบถ้วนของข้อมูล DUE และความสอดคล้อง CPG/Protocol):</strong>
                    @if ($approvedReviews->isEmpty())
                        <div style="color:#666;">อยู่ระหว่างรอคณะกรรมการตรวจสอบ</div>
                    @else
                        <div style="margin-top:3px; font-size:12px;">
                            @foreach ($approvedReviews as $idx => $rev)
                                <div>
                                    {{ $idx + 1 }}. <strong>[{{ $rev->committee_type_label }}]</strong> {{ $rev->reviewer?->name }}
                                    ({{ $rev->reviewer?->license_number ?: ($rev->reviewer?->specialty ?: 'กรรมการ') }}) —
                                    <span class="chk">✓</span>ข้อมูลครบถ้วน
                                    <span class="chk">✓</span>ตาม CPG/Protocol
                                    [เห็นชอบเมื่อ {{ $rev->reviewed_at->format('d/m/Y H:i') }}]
                                    @if ($rev->comment) — <em>{{ $rev->comment }}</em> @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <!-- Executive Approval Section (matching Sawanpracharuk Hospital original form) -->
        <div style="border:1px solid #222; padding:8px 10px; margin-top:6px;">
            <div style="font-weight:800; margin-bottom:4px;">ผลการขออนุมัติใช้ยา (ผู้บริหาร / ผู้อำนวยการ)</div>
            <div>
                <span class="chk">{{ $drugRequest->executive_decision_type === 'approved_reimbursable' ? '✓' : '' }}</span>
                อนุมัติให้ใช้ยาโดยเบิกจ่ายได้ตามข้อบ่งชี้ที่ขึ้นทะเบียนกับคณะกรรมการอาหารและยา
            </div>
            <div>
                <span class="chk">{{ $drugRequest->executive_decision_type === 'approved_non_reimbursable' ? '✓' : '' }}</span>
                อนุมัติให้ใช้ยาได้โดยไม่อยู่ในข้อบ่งชี้ที่สามารถเบิกจ่ายได้
            </div>
            <div>
                <span class="chk">{{ $drugRequest->executive_decision_type === 'approved_other' ? '✓' : '' }}</span>
                อื่น ๆ {{ $drugRequest->executive_comment ?: '........................................................................................................................' }}
            </div>

            <div class="sig-row">
                <div class="sig-box">
                    @if ($drugRequest->executive_decided_at)
                        <div style="font-size:12px; color:#0f766e;">
                            [อนุมัติออนไลน์โดย {{ $drugRequest->executive?->name }} เมื่อ {{ $drugRequest->executive_decided_at->format('d/m/Y H:i') }}]
                        </div>
                    @endif
                    <div style="margin-top:18px;">
                        ลงชื่อ ........................................................................... ผู้บริหารหรือผู้ที่ได้รับมอบหมาย
                        &nbsp;&nbsp; วันที่ ......../......../..........
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-meta">
            <span>InfoCOPS — หน่วยเภสัชมะเร็งวิทยาคลินิก โรงพยาบาลสวรรค์ประชารักษ์</span>
            <span>{{ $drugRequest->requested_drug_display_name }} | {{ $drugRequest->request_number }} | {{ $copyType === 'copy' ? 'COPY (จัดซื้อ)' : 'ORIGINAL (ผู้บริหาร)' }}</span>
        </div>
    </div>
</body>
</html>
