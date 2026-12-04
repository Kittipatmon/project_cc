<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\EstockCategory;
use App\Models\EstockItem;
use App\Models\EstockRequest;
use App\Models\EstockRequestItem;
use App\Models\EstockStockLog;
use App\Models\CcRole;
use App\Models\CcRoleAssignment;
use App\Models\CcRbacLog;
use App\Models\CcUserSignature;
use App\Support\EstockNotificationService;
use App\Support\SimpleXlsxExporter;

class EStockController extends Controller
{
    public function index()
    {
        return view('estock.index');
    }

    /**
     * Render official A4 Material Requisition Form with 4-Step e-Signatures
     */
    public function showRequestForm(EstockRequest $estockRequest)
    {
        if (!session('auth_employee')) {
            return redirect()->route('login');
        }

        $estockRequest->load(['items.item']);

        $items = $estockRequest->items->map(function ($i) {
            $unitCost = (float) ($i->unit_cost > 0 ? $i->unit_cost : ($i->item->unit_cost ?? 0));
            $qty = (int) $i->qty;
            return [
                'code' => $i->item->code ?? '—',
                'name' => $i->item_name,
                'image' => $i->item->image ?? '',
                'category' => $i->item->category ?? '—',
                'qty' => $qty,
                'unit' => $i->unit,
                'unitCost' => $unitCost,
                'lineCost' => round($qty * $unitCost, 2),
                'returnDate' => $i->return_date,
                'returnStatus' => $i->return_status,
                'returnSignerName' => $i->return_signer_name,
                'returnedAt' => $i->returned_at ? $i->returned_at->format('Y-m-d H:i:s') : null,
            ];
        })->values();

        return view('estock.request_form', [
            'req' => $estockRequest,
            'items' => $items,
            'totalCost' => round((float) $items->sum('lineCost'), 2),
        ]);
    }

    /**
     * Render official A4 Enterprise Budget & Inventory Valuation Report (Memo ข้อ 7)
     */
    public function budgetReport(Request $request)
    {
        $payload = $this->buildStatePayload();
        $budget = $payload['budgetSummary'];
        $deptFilter = (string) $request->query('dept', 'all');
        $statusFilter = (string) $request->query('status', 'all');

        $activities = collect($budget['byActivity'])->filter(function ($act) use ($deptFilter, $statusFilter) {
            $matchDept = ($deptFilter === 'all' || $deptFilter === '') || $act['dept'] === $deptFilter;
            $matchStatus = ($statusFilter === 'all' || $statusFilter === '')
                || ($statusFilter === 'approved' && $act['approvalStep'] >= 4)
                || ($statusFilter === 'pending' && $act['approvalStep'] < 4);
            return $matchDept && $matchStatus;
        })->values();

        $now = now();
        $thaiMonths = [1 => 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $yearBE = (int) $now->format('Y') + 543;
        $issuedAtThai = (int) $now->format('d') . ' ' . $thaiMonths[(int) $now->format('n')] . ' ' . $yearBE . ' เวลา ' . $now->format('H:i:s') . ' น.';
        $issuedDateShortThai = (int) $now->format('d') . ' ' . $thaiMonths[(int) $now->format('n')] . ' ' . $yearBE;

        $authEmp = session('auth_employee');
        $preparedByName = !empty($authEmp['full_name']) ? $authEmp['full_name'] : 'เจ้าหน้าที่ฝ่ายสื่อสารองค์กร';
        $preparedByCode = !empty($authEmp['emp_code']) ? $authEmp['emp_code'] : null;
        $preparedByDept = !empty($authEmp['dept_name']) ? $authEmp['dept_name'] : 'Corporate Communication';

        return view('estock.budget_report', [
            'docNo' => 'KW-CC-BDG-' . $now->format('Ym') . '-' . $now->format('dHi'),
            'issuedAtThai' => $issuedAtThai,
            'issuedDateShortThai' => $issuedDateShortThai,
            'preparedByName' => $preparedByName,
            'preparedByCode' => $preparedByCode,
            'preparedByDept' => $preparedByDept,
            'ccManagerName' => $payload['ccTeam']['managerName'] ?? 'ผู้จัดการฝ่ายสื่อสารองค์กร',
            'budget' => $budget,
            'activities' => $activities,
            'activitiesTotalCost' => round((float) $activities->sum('totalCost'), 2),
            'deptFilter' => $deptFilter,
            'statusFilter' => $statusFilter,
            'autoPrint' => $request->boolean('print'),
        ]);
    }

    /**
     * Custom Report Builder & Exporter (.xlsx / .csv / .pdf) with Auto Thai Filename (Memo ข้อ 8)
     */
    public function exportReport(Request $request)
    {
        $type = in_array($request->query('type'), ['requests', 'inventory', 'logs'], true)
            ? (string) $request->query('type')
            : 'requests';
        $format = in_array($request->query('format'), ['xlsx', 'csv', 'pdf'], true)
            ? (string) $request->query('format')
            : 'xlsx';
        $dateFrom = trim((string) $request->query('dateFrom', ''));
        $dateTo = trim((string) $request->query('dateTo', ''));
        $deptFilter = trim((string) $request->query('dept', 'all'));
        $categoryFilter = trim((string) $request->query('category', 'all'));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $payload = $this->buildStatePayload();
        $thaiMonths = [1 => 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];

        $fmtThaiDT = function (?string $val) use ($thaiMonths): string {
            if (!$val) return '—';
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2})(?::(\d{2}))?)?/', trim($val), $m)) {
                $y = (int) $m[1] + 543;
                $mo = $thaiMonths[(int) $m[2]] ?? $m[2];
                $d = (int) $m[3];
                if (!empty($m[4]) && !empty($m[5])) {
                    $sec = !empty($m[6]) ? ":{$m[6]}" : '';
                    return "{$d} {$mo} {$y} {$m[4]}:{$m[5]}{$sec} น.";
                }
                return "{$d} {$mo} {$y}";
            }
            return $val;
        };

        // Field catalogs per dataset
        $fieldCatalogs = [
            'requests' => [
                'code' => 'เลขที่ใบเบิก',
                'requestedAt' => 'วันที่ขอเบิก',
                'neededDate' => 'วันที่รับของ',
                'dept' => 'ฝ่าย/แผนก',
                'requesterName' => 'ผู้ขอเบิก',
                'itemsSummary' => 'รายการวัสดุและจำนวน',
                'reason' => 'กิจกรรม/เหตุผล',
                'status' => 'สถานะคำขอ',
                'approverName' => 'ผู้อนุมัติ',
                'approvedAt' => 'วันเวลาอนุมัติ',
                'isRetroactiveLabel' => 'ประเภทคำขอ (ปกติ/ย้อนหลัง)',
                'returnStatus' => 'สถานะคืนอุปกรณ์บูธ',
                'totalCost' => 'มูลค่ารวม (บาท)',
            ],
            'inventory' => [
                'code' => 'รหัสวัสดุ',
                'name' => 'ชื่อรายการวัสดุ',
                'category' => 'หมวดหมู่',
                'stock' => 'คงเหลือ',
                'unit' => 'หน่วยนับ',
                'unitCost' => 'ต้นทุน/ชิ้น (บาท)',
                'totalValue' => 'มูลค่าคงคลัง (บาท)',
                'expiryDate' => 'วันหมดอายุ',
                'addedAt' => 'วันที่เพิ่มเข้าคลัง',
            ],
            'logs' => [
                'timestamp' => 'วันและเวลาบันทึก',
                'itemName' => 'รายการวัสดุ',
                'typeLabel' => 'ประเภท',
                'qtySigned' => 'จำนวนที่ปรับ',
                'unit' => 'หน่วยนับ',
                'balance' => 'คงเหลือหลังปรับ',
                'note' => 'หมายเหตุ',
                'recordedBy' => 'ผู้บันทึก',
            ],
        ];

        $availableFields = $fieldCatalogs[$type];
        $requestedFieldsRaw = trim((string) $request->query('fields', ''));
        $selectedKeys = $requestedFieldsRaw !== ''
            ? array_values(array_intersect(array_keys($availableFields), array_map('trim', explode(',', $requestedFieldsRaw))))
            : array_keys($availableFields);
        if (empty($selectedKeys)) {
            $selectedKeys = array_keys($availableFields);
        }

        $headers = array_map(fn ($k) => $availableFields[$k], $selectedKeys);
        $rows = [];

        if ($type === 'requests') {
            $reportTitle = 'รายงานคำขอเบิกและการใช้วัสดุฝ่ายสื่อสารองค์กร (Material Requisition Report)';
            $prefix = 'รายงานเบิกวัสดุ';
            $actMap = collect($payload['budgetSummary']['byActivity'])->keyBy('id');

            $filtered = collect($payload['requests'])->filter(function ($r) use ($dateFrom, $dateTo, $deptFilter, $statusFilter) {
                $reqDate = substr((string) ($r['timestamps']['requestedAt'] ?? ''), 0, 10);
                if ($dateFrom !== '' && $reqDate !== '' && $reqDate < $dateFrom) return false;
                if ($dateTo !== '' && $reqDate !== '' && $reqDate > $dateTo) return false;
                if ($deptFilter !== '' && $deptFilter !== 'all' && $r['dept'] !== $deptFilter) return false;
                if ($statusFilter !== '' && $statusFilter !== 'all') {
                    if ($statusFilter === 'approved' && ($r['approvalStep'] ?? 1) < 4) return false;
                    if ($statusFilter === 'pending' && ($r['approvalStep'] ?? 1) >= 4) return false;
                }
                return true;
            })->values();

            foreach ($filtered as $r) {
                $act = $actMap->get($r['id']) ?? [];
                $record = [
                    'code' => $r['code'],
                    'requestedAt' => $fmtThaiDT($r['timestamps']['requestedAt'] ?? ''),
                    'neededDate' => $fmtThaiDT($r['neededDate'] ?? ''),
                    'dept' => $r['dept'],
                    'requesterName' => $r['requesterName'],
                    'itemsSummary' => $r['itemsSummary'],
                    'reason' => $r['reason'],
                    'status' => $r['status'],
                    'approverName' => !empty($act['approverName']) ? "{$act['approverName']} ({$act['approverRole']})" : 'รออนุมัติ',
                    'approvedAt' => !empty($act['approvedAt']) ? $fmtThaiDT($act['approvedAt']) : '—',
                    'isRetroactiveLabel' => !empty($r['isRetroactive'])
                        ? 'เบิกย้อนหลัง (ใช้จริง ' . $fmtThaiDT($r['actualUsedDate'] ?? $r['neededDate']) . ')'
                        : 'เบิกปกติ',
                    'returnStatus' => $r['returnStatus'] ?? 'ไม่ต้องคืน',
                    'totalCost' => round((float) ($r['totalCost'] ?? 0), 2),
                ];
                $rows[] = array_map(fn ($k) => $record[$k] ?? '', $selectedKeys);
            }
        } elseif ($type === 'inventory') {
            $reportTitle = 'รายงานสต็อกวัสดุและมูลค่าคงคลังฝ่ายสื่อสารองค์กร (Material Inventory Report)';
            $prefix = 'รายงานวัสดุ';

            $filtered = collect($payload['inventory'])->filter(function ($i) use ($dateFrom, $dateTo, $categoryFilter) {
                $addDate = substr((string) ($i['addedAt'] ?? ''), 0, 10);
                if ($dateFrom !== '' && $addDate !== '' && $addDate < $dateFrom) return false;
                if ($dateTo !== '' && $addDate !== '' && $addDate > $dateTo) return false;
                if ($categoryFilter !== '' && $categoryFilter !== 'all' && $i['category'] !== $categoryFilter) return false;
                return true;
            })->values();

            foreach ($filtered as $i) {
                $record = [
                    'code' => $i['code'],
                    'name' => $i['name'],
                    'category' => $i['category'],
                    'stock' => (int) $i['stock'],
                    'unit' => $i['unit'],
                    'unitCost' => round((float) $i['unitCost'], 2),
                    'totalValue' => round((float) ($i['stock'] * $i['unitCost']), 2),
                    'expiryDate' => !empty($i['expiryDate']) ? ($i['isExpired'] ? 'หมดอายุ (' . $fmtThaiDT($i['expiryDate']) . ')' : $fmtThaiDT($i['expiryDate'])) : 'ไม่มีวันหมดอายุ',
                    'addedAt' => $fmtThaiDT($i['addedAt'] ?? ''),
                ];
                $rows[] = array_map(fn ($k) => $record[$k] ?? '', $selectedKeys);
            }
        } else {
            $reportTitle = 'รายงานประวัติความเคลื่อนไหวสต็อกวัสดุ (Stock Movement Audit Log)';
            $prefix = 'รายงานความเคลื่อนไหววัสดุ';

            $filtered = collect($payload['stockLogs'])->filter(function ($l) use ($dateFrom, $dateTo) {
                $logDate = substr((string) ($l['timestamp'] ?? ''), 0, 10);
                if ($dateFrom !== '' && $logDate !== '' && $logDate < $dateFrom) return false;
                if ($dateTo !== '' && $logDate !== '' && $logDate > $dateTo) return false;
                return true;
            })->values();

            foreach ($filtered as $l) {
                $record = [
                    'timestamp' => $fmtThaiDT($l['timestamp'] ?? ''),
                    'itemName' => $l['itemName'],
                    'typeLabel' => $l['type'] === 'IN' ? 'เพิ่มสต็อก (+)' : 'ตัดสต็อก (-)',
                    'qtySigned' => (int) ($l['type'] === 'IN' ? $l['qty'] : -$l['qty']),
                    'unit' => $l['unit'],
                    'balance' => (int) $l['balance'],
                    'note' => $l['note'],
                    'recordedBy' => $l['recordedBy'],
                ];
                $rows[] = array_map(fn ($k) => $record[$k] ?? '', $selectedKeys);
            }
        }

        // Build automatic Thai period label (e.g., ต.ค.-ธ.ค.69)
        $baseFilename = $this->buildAutoReportFilename($prefix, $dateFrom, $dateTo, $thaiMonths);
        $now = now();
        $issuedAtThai = $fmtThaiDT($now->format('Y-m-d H:i:s'));
        $authEmp = session('auth_employee');
        $preparedBy = !empty($authEmp['full_name'])
            ? $authEmp['full_name']
            : 'เจ้าหน้าที่ฝ่ายสื่อสารองค์กร';

        $scopeParts = [];
        if ($dateFrom !== '' || $dateTo !== '') {
            $scopeParts[] = 'ช่วงวันที่: ' . ($dateFrom !== '' ? $fmtThaiDT($dateFrom) : 'เริ่มต้น') . ' ถึง ' . ($dateTo !== '' ? $fmtThaiDT($dateTo) : 'ปัจจุบัน');
        } else {
            $scopeParts[] = 'ช่วงวันที่: ข้อมูลทั้งหมด';
        }
        $scopeParts[] = 'จำนวน ' . count($rows) . ' รายการ';
        $scopeParts[] = 'ออกรายงานเมื่อ ' . $issuedAtThai . ' โดย ' . $preparedBy;
        $reportSubtitle = implode(' • ', $scopeParts);

        if ($format === 'xlsx') {
            $binary = SimpleXlsxExporter::build($prefix, $reportTitle, $reportSubtitle, $headers, $rows);
            $filename = $baseFilename . '.xlsx';
            $encoded = rawurlencode($filename);
            return response($binary, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename=\"report.xlsx\"; filename*=UTF-8''{$encoded}",
                'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
            ]);
        }

        if ($format === 'csv') {
            $filename = $baseFilename . '.csv';
            $encoded = rawurlencode($filename);
            $callback = function () use ($reportTitle, $reportSubtitle, $headers, $rows) {
                $out = fopen('php://output', 'w');
                // UTF-8 BOM for Microsoft Excel Thai compatibility
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, [$reportTitle]);
                fputcsv($out, [$reportSubtitle]);
                fputcsv($out, []);
                fputcsv($out, $headers);
                foreach ($rows as $r) {
                    fputcsv($out, $r);
                }
                fclose($out);
            };
            return response()->stream($callback, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"report.csv\"; filename*=UTF-8''{$encoded}",
                'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
            ]);
        }

        // PDF (Official A4 Print/Save-as-PDF Document with exact auto-generated Thai filename in <title>)
        return view('estock.custom_report_pdf', [
            'baseFilename' => $baseFilename,
            'docNo' => 'KW-CC-RPT-' . $now->format('Ym') . '-' . $now->format('dHi'),
            'reportTitle' => $reportTitle,
            'reportSubtitle' => $reportSubtitle,
            'issuedAtThai' => $issuedAtThai,
            'preparedBy' => $preparedBy,
            'ccManagerName' => $payload['ccTeam']['managerName'] ?? 'ผู้จัดการฝ่ายสื่อสารองค์กร',
            'headers' => $headers,
            'rows' => $rows,
            'landscape' => count($headers) > 6,
        ]);
    }

    private function buildAutoReportFilename(string $prefix, string $dateFrom, string $dateTo, array $thaiMonths): string
    {
        $parseMY = function (string $d) use ($thaiMonths): ?array {
            if (preg_match('/^(\d{4})-(\d{2})/', $d, $m)) {
                $yrShort = substr((string) ((int) $m[1] + 543), -2);
                $mo = $thaiMonths[(int) $m[2]] ?? $m[2];
                return ['mo' => $mo, 'yr' => $yrShort];
            }
            return null;
        };

        $f = $parseMY($dateFrom);
        $t = $parseMY($dateTo);

        if ($f && $t) {
            if ($f['yr'] === $t['yr']) {
                if ($f['mo'] === $t['mo']) {
                    return "{$prefix}_{$f['mo']}{$f['yr']}";
                }
                return "{$prefix}_{$f['mo']}-{$t['mo']}{$t['yr']}";
            }
            return "{$prefix}_{$f['mo']}{$f['yr']}-{$t['mo']}{$t['yr']}";
        }
        if ($f) {
            return "{$prefix}_ตั้งแต่_{$f['mo']}{$f['yr']}";
        }
        if ($t) {
            return "{$prefix}_ถึง_{$t['mo']}{$t['yr']}";
        }

        $now = now();
        $mo = $thaiMonths[(int) $now->format('n')];
        $yr = substr((string) ((int) $now->format('Y') + 543), -2);
        return "{$prefix}_{$mo}{$yr}";
    }

    /**
     * Resolve the real actor name from authenticated session first, then optional fallback.
     */
    private function resolveRecordedBy(?string $fallback = null): string
    {
        $authEmp = session('auth_employee');
        if (!empty($authEmp['full_name'])) {
            return trim($authEmp['full_name']);
        }
        if ($fallback !== null && trim($fallback) !== '') {
            return trim($fallback);
        }
        return 'ไม่ระบุผู้บันทึก';
    }

    /**
     * Format all eStock state from DB for frontend consumption
     */
    public function state(): JsonResponse
    {
        return response()->json($this->buildStatePayload());
    }

    private function buildStatePayload(): array
    {
        $inventory = EstockItem::orderByDesc('created_at')->get()->map(function (EstockItem $item) {
            return [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'category' => $item->category,
                'desc' => $item->description ?? '',
                'image' => $item->image ?? '',
                'unit' => $item->unit,
                'unitCost' => (float) $item->unit_cost,
                'stock' => (int) $item->stock,
                'expiryDate' => $item->expiry_date ?? '',
                'isExpired' => (bool) $item->is_expired,
                'isPublished' => (bool) ($item->is_published ?? true),
                'addedAt' => $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '',
            ];
        })->values();

        $requests = EstockRequest::with(['items.item'])->orderByDesc('id')->get()->map(function (EstockRequest $req) {
            $summary = $req->items->map(fn ($i) => "{$i->item_name} ({$i->qty} {$i->unit})")->implode(', ');
            $mappedItems = $req->items->map(function ($i) use ($req) {
                $isBooth = ($i->item && $i->item->category === 'อุปกรณ์ออกบูธ') || !empty($i->return_date);
                $unitCost = (float) ($i->unit_cost > 0 ? $i->unit_cost : ($i->item->unit_cost ?? 0));
                $qty = (int) $i->qty;
                return [
                    'reqItemId' => $i->id,
                    'id' => $i->item_id,
                    'name' => $i->item_name,
                    'category' => $i->item->category ?? 'ไม่ระบุหมวดหมู่',
                    'qty' => $qty,
                    'unit' => $i->unit,
                    'unitCost' => $unitCost,
                    'lineCost' => round($qty * $unitCost, 2),
                    'isBooth' => $isBooth,
                    'returnDate' => $i->return_date ?? ($isBooth ? $req->return_date : null),
                    'returnStatus' => $i->return_status ?? ($isBooth ? ($req->return_status ?? 'รอคืนอุปกรณ์') : null),
                    'returnInfo' => [
                        'signerName' => $i->return_signer_name ?? $req->return_signer_name,
                        'note' => $i->return_note ?? ($req->return_note ?? ''),
                        'signature' => $i->return_signature ?? $req->return_signature,
                        'returnedAt' => $i->returned_at
                            ? $i->returned_at->format('Y-m-d H:i:s')
                            : ($req->returned_at ? $req->returned_at->format('Y-m-d H:i:s') : null),
                    ],
                ];
            })->values();

            $boothItems = $mappedItems->filter(fn ($i) => $i['isBooth'])->values();
            $boothTotalCount = $boothItems->count();
            $boothReturnedCount = $boothItems->filter(fn ($i) => $i['returnStatus'] === 'คืนแล้ว')->count();
            $hasBoothItems = $boothTotalCount > 0;
            $totalCost = round((float) $mappedItems->sum('lineCost'), 2);

            return [
                'id' => $req->id,
                'code' => $req->code,
                'dept' => $req->department,
                'requesterName' => $req->requester_name,
                'neededDate' => $req->needed_date,
                'returnDate' => $req->return_date,
                'returnStatus' => $hasBoothItems
                    ? ($boothReturnedCount >= $boothTotalCount ? 'คืนแล้ว' : 'รอคืนอุปกรณ์')
                    : null,
                'hasBoothItems' => $hasBoothItems,
                'boothTotalCount' => $boothTotalCount,
                'boothReturnedCount' => $boothReturnedCount,
                'returnInfo' => [
                    'signerName' => $req->return_signer_name,
                    'note' => $req->return_note ?? '',
                    'signature' => $req->return_signature,
                    'returnedAt' => $req->returned_at ? $req->returned_at->format('Y-m-d H:i:s') : null,
                ],
                'reason' => $req->reason,
                'note' => $req->note ?? '',
                'isRetroactive' => (bool) $req->is_retroactive,
                'actualUsedDate' => $req->actual_used_date,
                'retroactiveReason' => $req->retroactive_reason ?? '',
                'itemsSummary' => $summary,
                'items' => $mappedItems,
                'totalCost' => $totalCost,
                'status' => $req->status,
                'approvalStep' => (int) ($req->approval_step ?? 1),
                'hasSignature' => !empty($req->requester_signature),
                'signatures' => [
                    'step1' => [
                        'role' => 'ผู้ขอเบิก',
                        'signerName' => $req->requester_name,
                        'note' => $req->note ?? '',
                        'signature' => $req->requester_signature,
                        'signedAt' => $req->requested_at ? $req->requested_at->format('Y-m-d H:i:s') : null,
                    ],
                    'step2' => [
                        'role' => 'หัวหน้าผู้ขอเบิก',
                        'signerName' => $req->head_signer_name,
                        'note' => $req->head_note ?? '',
                        'signature' => $req->head_signature,
                        'signedAt' => $req->head_signed_at ? $req->head_signed_at->format('Y-m-d H:i:s') : null,
                    ],
                    'step3' => [
                        'role' => 'Admin ฝ่าย CC',
                        'signerName' => $req->admin_cc_signer_name,
                        'note' => $req->admin_cc_note ?? '',
                        'signature' => $req->admin_cc_signature,
                        'signedAt' => $req->admin_cc_signed_at ? $req->admin_cc_signed_at->format('Y-m-d H:i:s') : null,
                    ],
                    'step4' => [
                        'role' => 'ผู้จัดการฝ่าย CC',
                        'signerName' => $req->manager_cc_signer_name,
                        'note' => $req->manager_cc_note ?? '',
                        'signature' => $req->manager_cc_signature,
                        'signedAt' => $req->manager_cc_signed_at ? $req->manager_cc_signed_at->format('Y-m-d H:i:s') : null,
                    ],
                ],
                'timestamps' => [
                    'requestedAt' => $req->requested_at ? $req->requested_at->format('Y-m-d H:i:s') : null,
                    'approvedAt' => $req->approved_at ? $req->approved_at->format('Y-m-d H:i:s') : null,
                    'stockCutAt' => $req->stock_cut_at ? $req->stock_cut_at->format('Y-m-d H:i:s') : null,
                ],
            ];
        })->values();

        $stockLogs = EstockStockLog::orderByDesc('recorded_at')->orderByDesc('id')->limit(200)->get()->map(function (EstockStockLog $log) {
            return [
                'id' => $log->id,
                'timestamp' => $log->recorded_at ? $log->recorded_at->format('Y-m-d H:i:s') : '',
                'itemName' => $log->item_name,
                'type' => $log->type,
                'qty' => (int) $log->qty,
                'unit' => $log->unit,
                'balance' => (int) $log->balance_after,
                'note' => $log->note ?? '',
                'recordedBy' => $log->recorded_by,
            ];
        })->values();

        $directory = $this->buildDirectoryData();
        $budgetSummary = $this->buildBudgetSummary($inventory, $requests);
        $rbac = $this->buildRbacPayload($directory);
        $notifications = EstockNotificationService::forCurrentEmployee($rbac['current']);

        $authSafe = session('auth_employee') ? [
            'id' => session('auth_employee')['id'] ?? null,
            'full_name' => session('auth_employee')['full_name'] ?? '',
            'dept_id' => session('auth_employee')['dept_id'] ?? null,
            'dept_name' => session('auth_employee')['dept_name'] ?? '',
            'role' => session('auth_employee')['role'] ?? 'staff',
        ] : null;

        // Scope requests by logged-in user (Guests NEVER receive any requests or stock logs)
        $roleSlug = $rbac['current']['roleSlug'] ?? 'guest';
        $canViewAllRequests = $authSafe && in_array($roleSlug, ['super_admin', 'manager_cc', 'admin_cc'], true);
        if (!$authSafe) {
            $scopedRequests = collect();
            $scopedStockLogs = collect();
        } elseif ($canViewAllRequests) {
            $scopedRequests = $requests;
            $scopedStockLogs = $stockLogs;
        } else {
            $myName = trim((string) ($authSafe['full_name'] ?? ''));
            $myDept = trim((string) ($authSafe['dept_name'] ?? ''));
            $isDeptHead = $roleSlug === 'dept_head';
            $scopedRequests = $requests->filter(function (array $r) use ($myName, $myDept, $isDeptHead) {
                $isMine = $myName !== '' && trim((string) ($r['requesterName'] ?? '')) === $myName;
                $isMyDept = $isDeptHead && $myDept !== '' && trim((string) ($r['dept'] ?? '')) === $myDept;
                return $isMine || $isMyDept;
            })->values();
            $scopedStockLogs = collect();
        }

        $categories = [];
        try {
            $categories = EstockCategory::orderBy('sort_order')->orderBy('id')->get()->map(fn (EstockCategory $c) => [
                'id'           => $c->id,
                'name'         => $c->name,
                'description'  => $c->description ?? '',
                'isReturnable' => (bool) $c->is_returnable,
                'itemCount'    => $inventory->where('category', $c->name)->count(),
            ])->values()->all();
        } catch (\Throwable $e) {
            $categories = [];
        }

        $currentUserSignature = null;
        if (!empty($authEmployee['emp_code'])) {
            try {
                $sigRow = CcUserSignature::where('emp_code', (string) $authEmployee['emp_code'])->first();
                if ($sigRow && !empty($sigRow->signature_path)) {
                    $currentUserSignature = $sigRow->signature_path;
                }
            } catch (\Throwable $e) {
                $currentUserSignature = null;
            }
        }

        return [
            'authUser' => $authSafe,
            'currentUserSignature' => $currentUserSignature,
            'rbac' => $rbac,
            'categories' => $categories,
            'inventory' => $inventory,
            'requests' => $scopedRequests,
            'stockLogs' => $scopedStockLogs,
            'notifications' => $authSafe ? $notifications : [],
            'budgetSummary' => $canViewAllRequests ? $budgetSummary : [],
            'departments' => $directory['departments'],
            'employees' => $authSafe ? $directory['employees'] : [],
            'ccTeam' => $directory['ccTeam'],
        ];
    }

    /**
     * Persist the authenticated employee's signature in appkum_cc.cc_user_signatures for reuse across forms.
     */
    private function persistUserSignature(?array $authEmployee, ?string $signature): void
    {
        if (empty($authEmployee['emp_code']) || empty($signature)) {
            return;
        }
        $trimmed = trim($signature);
        if ($trimmed === '') {
            return;
        }
        try {
            $isDataUrl = (bool) preg_match('/^data:image\/(png|jpeg|webp);base64,([A-Za-z0-9+\/=]+)$/', $trimmed, $m);
            $isLocalUpload = str_starts_with($trimmed, '/uploads/signatures/') && !str_contains($trimmed, '..');
            if (!$isDataUrl && !$isLocalUpload) {
                return;
            }
            if ($isDataUrl) {
                $binary = base64_decode($m[2], true);
                if ($binary === false || strlen($binary) > 2 * 1024 * 1024 || @getimagesizefromstring($binary) === false) {
                    return;
                }
            }
            $sigType = $isDataUrl ? 'canvas' : 'upload';
            CcUserSignature::updateOrCreate(
                ['emp_code' => (string) $authEmployee['emp_code']],
                [
                    'employee_name' => (string) ($authEmployee['full_name'] ?? ''),
                    'signature_path' => $trimmed,
                    'signature_type' => $sigType,
                ]
            );
        } catch (\Throwable $e) {
            // Non-blocking: never fail request submission if signature cache fails
        }
    }

    /**
     * Resolve current logged-in employee's RBAC role & permissions from appkum_cc (separated from appkum_user)
     */
    private function resolveCurrentAuthRole(?array $directory = null): array
    {
        $authEmp = session('auth_employee');
        if (empty($authEmp)) {
            return [
                'isAuthenticated' => false,
                'roleSlug' => 'guest',
                'roleName' => 'ผู้เยี่ยมชม (กรุณาเข้าสู่ระบบ)',
                'source' => 'guest',
                'permissions' => [],
            ];
        }

        $empCode = (string) ($authEmp['emp_code'] ?? '');
        $deptId = isset($authEmp['dept_id']) ? (string) $authEmp['dept_id'] : '';
        $empId = isset($authEmp['id']) ? (int) $authEmp['id'] : 0;

        // 1. Check individual assignment in appkum_cc.cc_role_assignments
        $empAssign = $empCode !== ''
            ? CcRoleAssignment::with('role')->where('target_type', 'employee')->where('target_key', $empCode)->first()
            : null;
        if ($empAssign && $empAssign->role) {
            return [
                'isAuthenticated' => true,
                'roleSlug' => $empAssign->role->slug,
                'roleName' => $empAssign->role->name,
                'source' => 'individual',
                'permissions' => $empAssign->role->permissions ?? [],
            ];
        }

        // 2. Check department-level assignment in appkum_cc.cc_role_assignments
        $deptAssign = $deptId !== ''
            ? CcRoleAssignment::with('role')->where('target_type', 'department')->where('target_key', $deptId)->first()
            : null;
        if ($deptAssign && $deptAssign->role) {
            return [
                'isAuthenticated' => true,
                'roleSlug' => $deptAssign->role->slug,
                'roleName' => $deptAssign->role->name,
                'source' => 'department',
                'permissions' => $deptAssign->role->permissions ?? [],
            ];
        }

        // 3. Auto-detect Department Head from appkum_user.departments.manager_id
        $depts = $directory['departments'] ?? $this->buildDirectoryData()['departments'];
        $isDeptManager = collect($depts)->contains(fn ($d) => !empty($d['managerId']) && (int) $d['managerId'] === $empId);
        if ($isDeptManager) {
            $headRole = CcRole::where('slug', 'dept_head')->first();
            return [
                'isAuthenticated' => true,
                'roleSlug' => 'dept_head',
                'roleName' => $headRole->name ?? 'หัวหน้าฝ่าย / ผู้อนุมัติ (Dept Head)',
                'source' => 'auto_dept_head',
                'permissions' => $headRole->permissions ?? ['export_report', 'sign_step2'],
            ];
        }

        // 4. Default Requester role
        $reqRole = CcRole::where('slug', 'requester')->first();
        return [
            'isAuthenticated' => true,
            'roleSlug' => 'requester',
            'roleName' => $reqRole->name ?? 'พนักงานทั่วไป (Requester)',
            'source' => 'default',
            'permissions' => $reqRole->permissions ?? [],
        ];
    }

    private function assertPermission(string $permission, string $errorMessage): ?JsonResponse
    {
        $resolved = $this->resolveCurrentAuthRole();
        if (!$resolved['isAuthenticated']) {
            return response()->json([
                'message' => 'กรุณาเข้าสู่ระบบด้วยรหัสพนักงานก่อนทำรายการนี้',
            ], 401);
        }
        if (!in_array($permission, $resolved['permissions'] ?? [], true)) {
            return response()->json([
                'message' => $errorMessage . " (สิทธิ์ปัจจุบันของคุณ: {$resolved['roleName']})",
            ], 403);
        }
        return null;
    }

    private function buildRbacPayload(array $directory): array
    {
        $current = $this->resolveCurrentAuthRole($directory);
        $roles = CcRole::orderBy('id')->get()->map(fn (CcRole $r) => [
            'id' => $r->id,
            'slug' => $r->slug,
            'name' => $r->name,
            'description' => $r->description ?? '',
            'permissions' => $r->permissions ?? [],
            'isSystem' => (bool) $r->is_system,
        ])->values();

        $empIdByCode = [];
        try {
            $empRows = DB::connection('userkmlnew')->table('employees')->get(['id', 'emp_code']);
            foreach ($empRows as $er) {
                if (!empty($er->emp_code)) {
                    $empIdByCode[(string) $er->emp_code] = (int) $er->id;
                }
            }
        } catch (\Throwable $e) {}

        $assignments = CcRoleAssignment::with('role')->orderByDesc('updated_at')->get()->map(fn (CcRoleAssignment $a) => [
            'id' => $a->id,
            'targetType' => $a->target_type,
            'targetId' => $a->target_type === 'employee'
                ? ($empIdByCode[(string) $a->target_key] ?? null)
                : (ctype_digit((string) $a->target_key) ? (int) $a->target_key : null),
            'targetLabel' => preg_replace('/\s*\([^)]+\)\s*$/u', '', (string) $a->target_label),
            'roleId' => $a->role_id,
            'roleSlug' => $a->role->slug ?? '',
            'roleName' => $a->role->name ?? '',
            'assignedBy' => preg_replace('/\s*\([^)]+\)\s*$/u', '', (string) ($a->assigned_by ?? 'System')),
            'assignedSignature' => $a->assigned_signature,
            'updatedAt' => $a->updated_at ? $a->updated_at->format('Y-m-d H:i:s') : '',
        ])->values();

        // Load current logged-in user's saved signature from appkum_cc.cc_user_signatures (without exposing emp_code)
        $mySignature = null;
        $authEmpCode = (string) (session('auth_employee')['emp_code'] ?? '');
        if ($authEmpCode !== '') {
            try {
                $sigRow = CcUserSignature::where('emp_code', $authEmpCode)->first();
                if ($sigRow) {
                    $mySignature = [
                        'signatureType' => $sigRow->signature_type,
                        'signatureData' => $sigRow->signature_data,
                        'updatedAt'     => $sigRow->updated_at ? $sigRow->updated_at->timezone('Asia/Bangkok')->format('Y-m-d H:i:s') : '',
                    ];
                }
            } catch (\Throwable $e) {
                $mySignature = null;
            }
        }

        $logs = [];
        try {
            $logs = CcRbacLog::orderByDesc('created_at')->orderByDesc('id')->limit(500)->get()->map(fn (CcRbacLog $l) => [
                'id'          => $l->id,
                'action'      => $l->action,
                'targetType'  => $l->target_type,
                'targetLabel' => preg_replace('/\s*\([^)]+\)\s*$/u', '', (string) $l->target_label),
                'oldValue'    => $l->old_value,
                'newValue'    => $l->new_value,
                'actorName'   => preg_replace('/\s*\([^)]+\)\s*$/u', '', (string) $l->actor_name),
                'note'        => $l->note ?? '',
                'createdAt'   => $l->created_at ? $l->created_at->timezone('Asia/Bangkok')->format('Y-m-d H:i:s') : '',
            ])->values()->all();
        } catch (\Throwable $e) {
            $logs = [];
        }

        return [
            'current' => $current,
            'roles' => $roles,
            'assignments' => $assignments,
            'mySignature' => $mySignature,
            'logs' => $logs,
            'permissionCatalog' => [
                ['key' => 'manage_stock', 'label' => 'จัดการสต็อกวัสดุ (เพิ่ม/แก้ไข/ปรับยอด)'],
                ['key' => 'view_budget', 'label' => 'ดูงบประมาณและออกรายงาน A4'],
                ['key' => 'export_report', 'label' => 'ออกรายงาน & Export (.xlsx/.csv/.pdf)'],
                ['key' => 'sign_step2', 'label' => 'ลงนามอนุมัติขั้นที่ 2 (หัวหน้าฝ่าย)'],
                ['key' => 'sign_step3', 'label' => 'ลงนามจัดเตรียมของขั้นที่ 3 (Admin CC)'],
                ['key' => 'sign_step4', 'label' => 'ลงนามอนุมัติขั้นที่ 4 ตัดสต็อก (ผจก. CC)'],
                ['key' => 'sign_return', 'label' => 'เซ็นรับคืนอุปกรณ์ออกบูธออนไลน์'],
                ['key' => 'view_all_requests', 'label' => 'ดูคำขอเบิกของทุกฝ่าย'],
                ['key' => 'manage_permissions', 'label' => 'ตั้งค่าสิทธิ์ผู้ใช้งานและบทบาท (RBAC)'],
            ],
        ];
    }

    /**
     * Assign a Role in appkum_cc to an individual employee or a department
     */
    public function storeRoleAssignment(Request $request): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_permissions', 'คุณไม่มีสิทธิ์ตั้งค่าผู้ใช้งานและบทบาท')) {
            return $denied;
        }

        $validated = $request->validate([
            'targetType' => 'required|in:employee,department',
            'targetKey' => 'required|string|max:60',
            'targetLabel' => 'required|string|max:200',
            'roleId' => 'required|integer|exists:cc_roles,id',
            'signatureMode' => 'nullable|in:saved,upload,draw',
            'signatureData' => 'nullable|string',
            'signatureFile' => 'nullable|file|mimes:png,jpg,jpeg,webp|max:4096',
        ]);

        $targetKey = trim($validated['targetKey']);
        $targetLabel = trim($validated['targetLabel']);

        // Security: resolve emp_code server-side from employee numeric ID so emp_code is never exposed to frontend
        if ($validated['targetType'] === 'employee' && ctype_digit($targetKey)) {
            $emp = DB::connection('userkmlnew')->table('employees')->where('id', (int) $targetKey)->first(['emp_code', 'firstname', 'lastname']);
            if (!$emp) {
                return response()->json(['message' => 'ไม่พบข้อมูลพนักงานที่เลือก'], 422);
            }
            $targetKey = (string) $emp->emp_code;
            $targetLabel = trim("{$emp->firstname} {$emp->lastname}");
        }

        $existing = CcRoleAssignment::with('role')
            ->where('target_type', $validated['targetType'])
            ->where('target_key', $targetKey)
            ->first();
        $oldRoleName = $existing?->role?->name;
        $newRole = CcRole::find($validated['roleId']);
        $actorName = $this->resolveRecordedBy();
        $authEmpCode = (string) (session('auth_employee')['emp_code'] ?? '');
        $resolvedSignature = null;
        $sigSource = 'saved';

        // Handle Assigner Signature (stored separately in appkum_cc.cc_user_signatures)
        if ($request->hasFile('signatureFile') && $request->file('signatureFile')->isValid()) {
            $sigSource = 'upload';
            $file = $request->file('signatureFile');
            $destDir = public_path('uploads/signatures');
            if (!is_dir($destDir)) {
                @mkdir($destDir, 0775, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            $safeName = 'sig_' . now()->format('YmdHis') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            $file->move($destDir, $safeName);
            $resolvedSignature = asset('uploads/signatures/' . $safeName);

            if ($authEmpCode !== '') {
                CcUserSignature::updateOrCreate(
                    ['emp_code' => $authEmpCode],
                    [
                        'employee_name'  => $actorName,
                        'signature_type' => 'upload',
                        'signature_data' => $resolvedSignature,
                    ]
                );
            }
        } elseif (!empty($validated['signatureData']) && str_starts_with((string) $validated['signatureData'], 'data:image/')) {
            $sigSource = 'draw';
            $resolvedSignature = (string) $validated['signatureData'];
            if ($authEmpCode !== '') {
                CcUserSignature::updateOrCreate(
                    ['emp_code' => $authEmpCode],
                    [
                        'employee_name'  => $actorName,
                        'signature_type' => 'draw',
                        'signature_data' => $resolvedSignature,
                    ]
                );
            }
        } elseif ($authEmpCode !== '') {
            $savedSig = CcUserSignature::where('emp_code', $authEmpCode)->first();
            $resolvedSignature = $savedSig?->signature_data;
        }

        if (!$resolvedSignature) {
            return response()->json([
                'message' => 'กรุณาอัปโหลดไฟล์ลายเซ็นหรือวาดลายเซ็นผู้กำหนดสิทธิ์ก่อนบันทึก',
            ], 422);
        }

        CcRoleAssignment::updateOrCreate(
            [
                'target_type' => $validated['targetType'],
                'target_key' => $targetKey,
            ],
            [
                'target_label' => $targetLabel,
                'role_id' => $validated['roleId'],
                'assigned_by' => $actorName,
                'assigned_signature' => $resolvedSignature,
            ]
        );

        $roleChanged = !$existing || ((int) $existing->role_id !== (int) $validated['roleId']);
        $sigSourceText = match ($sigSource) {
            'upload' => 'อัปโหลดไฟล์ลายเซ็นใหม่',
            'draw'   => 'วาดลายเซ็นใหม่',
            default  => 'ใช้ลายเซ็นเดิมที่บันทึกไว้',
        };
        if (!$existing) {
            $logAction = 'assign';
            $logNote = "กำหนดสิทธิ์ใหม่ในระบบ ({$sigSourceText})";
        } elseif (!$roleChanged) {
            $logAction = 'update_signature';
            $logNote = "อัปเดตลายเซ็นผู้กำหนดสิทธิ์ ({$sigSourceText}) — บทบาทคงเดิม";
        } else {
            $logAction = 'update';
            $logNote = "เปลี่ยนแปลงบทบาทผู้ใช้งาน ({$sigSourceText})";
        }

        CcRbacLog::create([
            'action'       => $logAction,
            'target_type'  => $validated['targetType'],
            'target_label' => preg_replace('/\s*\([^)]+\)\s*$/u', '', $targetLabel),
            'old_value'    => $oldRoleName,
            'new_value'    => $newRole?->name ?? '—',
            'actor_name'   => $actorName,
            'note'         => $logNote,
        ]);

        return response()->json([
            'message' => 'บันทึกการกำหนดสิทธิ์เรียบร้อยแล้ว',
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * Remove a Role assignment in appkum_cc
     */
    public function destroyRoleAssignment(CcRoleAssignment $assignment): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_permissions', 'คุณไม่มีสิทธิ์ลบการกำหนดสิทธิ์')) {
            return $denied;
        }

        $authEmp = session('auth_employee');
        if ($assignment->target_type === 'employee' && !empty($authEmp['emp_code']) && $assignment->target_key === (string) $authEmp['emp_code']) {
            return response()->json([
                'message' => 'ไม่สามารถลบสิทธิ์ของบัญชีที่คุณกำลังใช้งานอยู่ได้',
            ], 422);
        }

        $assignment->load('role');
        $oldRoleName = $assignment->role?->name ?? '—';
        $cleanLabel = preg_replace('/\s*\([^)]+\)\s*$/u', '', (string) $assignment->target_label);
        $targetType = $assignment->target_type;

        $assignment->delete();

        CcRbacLog::create([
            'action'       => 'revoke',
            'target_type'  => $targetType,
            'target_label' => $cleanLabel,
            'old_value'    => $oldRoleName,
            'new_value'    => 'ยกเลิกสิทธิ์ (กลับเป็นค่าเริ่มต้น)',
            'actor_name'   => $this->resolveRecordedBy(),
            'note'         => 'ลบรายการกำหนดสิทธิ์ออกจากระบบ',
        ]);

        return response()->json([
            'message' => 'ยกเลิกการกำหนดสิทธิ์เรียบร้อยแล้ว',
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * Update permissions matrix of a Role in appkum_cc
     */
    public function updateRolePermissions(Request $request, CcRole $role): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_permissions', 'คุณไม่มีสิทธิ์แก้ไขตารางสิทธิ์บทบาท')) {
            return $denied;
        }

        if ($role->slug === 'super_admin') {
            return response()->json([
                'message' => 'ไม่สามารถลดสิทธิ์ของบทบาทผู้ดูแลระบบ (System Admin) ได้',
            ], 422);
        }

        $validated = $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'string|max:60',
        ]);

        $oldCount = count($role->permissions ?? []);
        $newPerms = array_values(array_unique($validated['permissions'] ?? []));

        $role->update([
            'permissions' => $newPerms,
        ]);

        CcRbacLog::create([
            'action'       => 'role_permissions',
            'target_type'  => 'role',
            'target_label' => $role->name,
            'old_value'    => "{$oldCount} สิทธิ์",
            'new_value'    => count($newPerms) . ' สิทธิ์',
            'actor_name'   => $this->resolveRecordedBy(),
            'note'         => 'ปรับปรุงตารางสิทธิ์ประจำบทบาท (Permission Matrix)',
        ]);

        return response()->json([
            'message' => "อัปเดตสิทธิ์ของบทบาท {$role->name} เรียบร้อยแล้ว",
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * POST /estock/api/categories — Create a new Material Category
     */
    public function storeCategory(Request $request): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_stock', 'คุณไม่มีสิทธิ์จัดการประเภทวัสดุ/อุปกรณ์')) {
            return $denied;
        }

        $validated = $request->validate([
            'name'         => 'required|string|max:120|unique:estock_categories,name',
            'description'  => 'nullable|string|max:255',
            'isReturnable' => 'nullable|boolean',
        ]);

        EstockCategory::create([
            'name'          => trim($validated['name']),
            'description'   => trim((string) ($validated['description'] ?? '')),
            'is_returnable' => (bool) ($validated['isReturnable'] ?? false),
            'sort_order'    => ((int) EstockCategory::max('sort_order')) + 1,
        ]);

        return response()->json([
            'message' => 'เพิ่มประเภทวัสดุ/อุปกรณ์เรียบร้อยแล้ว',
            'state'   => $this->buildStatePayload(),
        ], 201);
    }

    /**
     * PUT /estock/api/categories/{category} — Update Material Category (cascades rename to items)
     */
    public function updateCategory(Request $request, EstockCategory $category): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_stock', 'คุณไม่มีสิทธิ์แก้ไขประเภทวัสดุ/อุปกรณ์')) {
            return $denied;
        }

        $validated = $request->validate([
            'name'         => 'required|string|max:120|unique:estock_categories,name,' . $category->id,
            'description'  => 'nullable|string|max:255',
            'isReturnable' => 'nullable|boolean',
        ]);

        $oldName = $category->name;
        $newName = trim($validated['name']);

        $category->update([
            'name'          => $newName,
            'description'   => trim((string) ($validated['description'] ?? '')),
            'is_returnable' => (bool) ($validated['isReturnable'] ?? false),
        ]);

        if ($oldName !== $newName) {
            EstockItem::where('category', $oldName)->update(['category' => $newName]);
        }

        return response()->json([
            'message' => 'บันทึกการแก้ไขประเภทวัสดุ/อุปกรณ์เรียบร้อยแล้ว',
            'state'   => $this->buildStatePayload(),
        ]);
    }

    /**
     * DELETE /estock/api/categories/{category} — Delete Material Category if unused
     */
    public function destroyCategory(EstockCategory $category): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_stock', 'คุณไม่มีสิทธิ์ลบประเภทวัสดุ/อุปกรณ์')) {
            return $denied;
        }

        $inUse = EstockItem::where('category', $category->name)->count();
        if ($inUse > 0) {
            return response()->json([
                'message' => "ไม่สามารถลบประเภท \"{$category->name}\" ได้ เนื่องจากยังมีรายการวัสดุใช้งานอยู่ {$inUse} รายการ",
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'ลบประเภทวัสดุ/อุปกรณ์เรียบร้อยแล้ว',
            'state'   => $this->buildStatePayload(),
        ]);
    }

    /**
     * Build Budget & Cost Tracking Summary (Memo ข้อ 7)
     */
    private function buildBudgetSummary($inventory, $requests): array
    {
        $inventoryTotalValue = round((float) $inventory->sum(fn ($i) => $i['isExpired'] ? 0 : ($i['stock'] * $i['unitCost'])), 2);
        $expiredInventoryValue = round((float) $inventory->sum(fn ($i) => $i['isExpired'] ? ($i['stock'] * $i['unitCost']) : 0), 2);
        $approvedSpentTotal = round((float) $requests->filter(fn ($r) => ($r['approvalStep'] ?? 1) >= 4)->sum('totalCost'), 2);
        $pendingEstimatedTotal = round((float) $requests->filter(fn ($r) => ($r['approvalStep'] ?? 1) < 4)->sum('totalCost'), 2);
        $grandRequestTotal = round($approvedSpentTotal + $pendingEstimatedTotal, 2);

        $deptMap = [];
        foreach ($requests as $req) {
            $dept = $req['dept'] ?: 'ไม่ระบุฝ่าย';
            if (!isset($deptMap[$dept])) {
                $deptMap[$dept] = [
                    'dept' => $dept,
                    'requestCount' => 0,
                    'approvedCount' => 0,
                    'approvedCost' => 0.0,
                    'pendingCost' => 0.0,
                    'totalCost' => 0.0,
                    'totalQty' => 0,
                ];
            }
            $deptMap[$dept]['requestCount']++;
            $isApproved = ($req['approvalStep'] ?? 1) >= 4;
            if ($isApproved) {
                $deptMap[$dept]['approvedCount']++;
                $deptMap[$dept]['approvedCost'] += (float) $req['totalCost'];
            } else {
                $deptMap[$dept]['pendingCost'] += (float) $req['totalCost'];
            }
            $deptMap[$dept]['totalCost'] += (float) $req['totalCost'];
            foreach ($req['items'] as $ri) {
                $deptMap[$dept]['totalQty'] += (int) $ri['qty'];
            }
        }

        $byDepartment = collect($deptMap)->map(function ($row) use ($grandRequestTotal) {
            $row['approvedCost'] = round($row['approvedCost'], 2);
            $row['pendingCost'] = round($row['pendingCost'], 2);
            $row['totalCost'] = round($row['totalCost'], 2);
            $row['sharePct'] = $grandRequestTotal > 0 ? round(($row['totalCost'] / $grandRequestTotal) * 100, 1) : 0;
            return $row;
        })->sortByDesc('totalCost')->values()->all();

        $categories = EstockCategory::orderBy('sort_order')->orderBy('id')->pluck('name')->all();
        if (empty($categories)) {
            $categories = ['สื่อสิ่งพิมพ์', 'ของที่ระลึก', 'เอกสารสำนักงาน', 'อุปกรณ์ออกบูธ'];
        }
        $byCategory = [];
        foreach ($categories as $cat) {
            $catItems = $inventory->filter(fn ($i) => $i['category'] === $cat);
            $spent = 0.0;
            $usedQty = 0;
            foreach ($requests as $req) {
                if (($req['approvalStep'] ?? 1) < 4) {
                    continue;
                }
                foreach ($req['items'] as $ri) {
                    if (($ri['category'] ?? '') === $cat) {
                        $spent += (float) $ri['lineCost'];
                        $usedQty += (int) $ri['qty'];
                    }
                }
            }
            $byCategory[] = [
                'category' => $cat,
                'itemCount' => $catItems->count(),
                'stockQty' => (int) $catItems->sum('stock'),
                'inventoryValue' => round((float) $catItems->sum(fn ($i) => $i['isExpired'] ? 0 : ($i['stock'] * $i['unitCost'])), 2),
                'approvedSpentCost' => round($spent, 2),
                'approvedUsedQty' => $usedQty,
            ];
        }

        $byActivity = $requests->map(function ($req) {
            $step4 = $req['signatures']['step4'] ?? [];
            $step3 = $req['signatures']['step3'] ?? [];
            $step2 = $req['signatures']['step2'] ?? [];

            $approverName = null;
            $approverRole = null;
            $approvedAt = null;

            if (!empty($step4['signerName'])) {
                $approverName = $step4['signerName'];
                $approverRole = 'ผู้จัดการฝ่าย CC';
                $approvedAt = $step4['signedAt'] ?? $req['timestamps']['stockCutAt'] ?? $req['timestamps']['approvedAt'];
            } elseif (!empty($step3['signerName'])) {
                $approverName = $step3['signerName'];
                $approverRole = 'Admin ฝ่าย CC';
                $approvedAt = $step3['signedAt'] ?? null;
            } elseif (!empty($step2['signerName'])) {
                $approverName = $step2['signerName'];
                $approverRole = 'หัวหน้าผู้ขอเบิก';
                $approvedAt = $step2['signedAt'] ?? $req['timestamps']['approvedAt'];
            }

            return [
                'id' => $req['id'],
                'code' => $req['code'],
                'dept' => $req['dept'],
                'requesterName' => $req['requesterName'],
                'reason' => $req['reason'],
                'neededDate' => $req['neededDate'],
                'status' => $req['status'],
                'approvalStep' => $req['approvalStep'],
                'itemsSummary' => $req['itemsSummary'],
                'totalCost' => $req['totalCost'],
                'requestedAt' => $req['timestamps']['requestedAt'],
                'stockCutAt' => $req['timestamps']['stockCutAt'],
                'approverName' => $approverName,
                'approverRole' => $approverRole,
                'approvedAt' => $approvedAt,
            ];
        })->values()->all();

        return [
            'inventoryTotalValue' => $inventoryTotalValue,
            'expiredInventoryValue' => $expiredInventoryValue,
            'approvedSpentTotal' => $approvedSpentTotal,
            'pendingEstimatedTotal' => $pendingEstimatedTotal,
            'grandRequestTotal' => $grandRequestTotal,
            'activeDeptCount' => count($byDepartment),
            'byDepartment' => $byDepartment,
            'byCategory' => $byCategory,
            'byActivity' => $byActivity,
        ];
    }

    /**
     * Load real departments, employees, and Corporate Communication approvers from appkum_user DB
     */
    private function buildDirectoryData(): array
    {
        try {
            $userDb = DB::connection('userkmlnew');

            $departments = $userDb->table('departments as d')
                ->leftJoin('employees as m', 'd.manager_id', '=', 'm.id')
                ->select(
                    'd.id',
                    'd.name',
                    'd.manager_id',
                    DB::raw("TRIM(CONCAT(COALESCE(m.firstname, ''), ' ', COALESCE(m.lastname, ''))) as manager_name")
                )
                ->orderBy('d.name')
                ->get()
                ->map(fn ($d) => [
                    'id' => (int) $d->id,
                    'name' => $d->name,
                    'managerId' => $d->manager_id ? (int) $d->manager_id : null,
                    'managerName' => trim((string) $d->manager_name) !== '' ? trim((string) $d->manager_name) : null,
                ])
                ->values();

            $employees = $userDb->table('employees as e')
                ->leftJoin('departments as d', 'e.dept_id', '=', 'd.id')
                ->where('e.status', 'active')
                ->select(
                    'e.id',
                    'e.emp_code',
                    'e.firstname',
                    'e.lastname',
                    'e.email',
                    'e.dept_id',
                    'e.role',
                    'd.name as dept_name'
                )
                ->orderBy('e.firstname')
                ->get()
                ->map(function ($e) {
                    $fullName = trim("{$e->firstname} {$e->lastname}");
                    return [
                        'id' => (int) $e->id,
                        'fullName' => $fullName,
                        'deptId' => $e->dept_id ? (int) $e->dept_id : null,
                        'deptName' => $e->dept_name ?? 'ไม่ระบุฝ่าย',
                        'role' => $e->role,
                    ];
                })
                ->values();

            $ccDept = $departments->first(fn ($d) => stripos($d['name'], 'Corporate Communication') !== false);
            $ccDeptId = $ccDept ? $ccDept['id'] : 5;
            $ccStaff = $employees->filter(fn ($e) => $e['deptId'] === $ccDeptId)->pluck('fullName')->values();
            $ccManagerName = $ccDept && $ccDept['managerName'] ? $ccDept['managerName'] : ($ccStaff->first() ?? 'ผู้จัดการฝ่าย CC');

            return [
                'departments' => $departments,
                'employees' => $employees,
                'ccTeam' => [
                    'deptName' => $ccDept['name'] ?? 'Corporate Communication',
                    'managerName' => $ccManagerName,
                    'staffNames' => $ccStaff,
                ],
            ];
        } catch (\Throwable $e) {
            return [
                'departments' => [],
                'employees' => [],
                'ccTeam' => [
                    'deptName' => 'Corporate Communication',
                    'managerName' => 'ผู้จัดการฝ่าย CC',
                    'staffNames' => [],
                ],
            ];
        }
    }

    /**
     * Build automated real-time notifications from DB:
     * 1) Pending approval requests (Step 1 -> 2 -> 3 -> 4)
     * 2) Low stock items (<= 5)
     * 3) Expiring soon (within 30-60 days) & expired items
     * 4) Upcoming booth equipment return deadlines
     */
    private function buildNotifications(): array
    {
        $alerts = [];
        $today = now()->startOfDay();

        // 1. Pending approval requests
        $pendingReqs = EstockRequest::where('approval_step', '<', 4)->orderByDesc('id')->get();
        foreach ($pendingReqs as $req) {
            $step = (int) ($req->approval_step ?? 1);
            $nextRole = match ($step) {
                1 => 'รอหัวหน้าฝ่ายอนุมัติ (ขั้นที่ 2)',
                2 => 'รอ Admin ฝ่าย CC จัดเตรียมของ (ขั้นที่ 3)',
                3 => 'รอผู้จัดการฝ่าย CC อนุมัติตัดสต็อก (ขั้นที่ 4)',
                default => 'รอดำเนินการ',
            };
            $isRetro = (bool) $req->is_retroactive;
            $alerts[] = [
                'id' => "req-{$req->id}-step-{$step}",
                'category' => 'approval',
                'severity' => $isRetro ? 'danger' : 'info',
                'title' => ($isRetro ? '[เบิกย้อนหลัง • อนุมัติพิเศษ] ' : 'มีคำขอเบิก ') . "{$req->code} จาก{$req->department}",
                'message' => "ผู้ขอ: {$req->requester_name} • {$nextRole}",
                'time' => $req->requested_at ? $req->requested_at->format('Y-m-d H:i') : '',
                'actionType' => 'open_request',
                'targetId' => $req->id,
            ];
        }

        // 2. Low stock & Expiring (30-60 days) / Expired items
        $items = EstockItem::all();
        foreach ($items as $item) {
            if ($item->is_expired) {
                $alerts[] = [
                    'id' => "exp-{$item->id}",
                    'category' => 'stock',
                    'severity' => 'danger',
                    'title' => "วัสดุหมดอายุแล้ว: {$item->name}",
                    'message' => "รหัส {$item->code} หมดอายุเมื่อ {$item->expiry_date} (ระงับการขอเบิกอัตโนมัติ)",
                    'time' => $item->expiry_date,
                    'actionType' => 'filter_expired',
                    'targetId' => $item->id,
                ];
            } elseif (!empty($item->expiry_date)) {
                $daysLeft = (int) $today->diffInDays(\Carbon\Carbon::parse($item->expiry_date)->startOfDay(), false);
                if ($daysLeft >= 0 && $daysLeft <= 60) {
                    $alerts[] = [
                        'id' => "exp-soon-{$item->id}",
                        'category' => 'stock',
                        'severity' => 'warning',
                        'title' => "ใกล้หมดอายุใน {$daysLeft} วัน: {$item->name}",
                        'message' => "รหัส {$item->code} จะหมดอายุวันที่ {$item->expiry_date} (เตือนล่วงหน้า 30–60 วัน)",
                        'time' => $item->expiry_date,
                        'actionType' => 'filter_expiring',
                        'targetId' => $item->id,
                    ];
                }
            }

            if (!$item->is_expired && $item->stock <= 5) {
                $alerts[] = [
                    'id' => "low-{$item->id}-qty-{$item->stock}",
                    'category' => 'stock',
                    'severity' => $item->stock === 0 ? 'danger' : 'warning',
                    'title' => "{$item->name} เหลือ {$item->stock} {$item->unit}",
                    'message' => "สต็อกใกล้หมด (รหัส {$item->code}) กรุณาวางแผนจัดซื้อ/ผลิตเพิ่มล่วงหน้า 30–60 วัน",
                    'time' => 'เรียลไทม์',
                    'actionType' => 'filter_low_stock',
                    'targetId' => $item->id,
                ];
            }
        }

        // 3. Upcoming booth equipment returns per item (only those NOT yet signed/returned)
        $unreturnedBoothItems = EstockRequestItem::with('request')
            ->whereNotNull('return_date')
            ->where(function ($q) {
                $q->whereNull('return_status')->orWhere('return_status', '!=', 'คืนแล้ว');
            })
            ->whereHas('request', fn ($q) => $q->where('approval_step', '>=', 4))
            ->get();

        foreach ($unreturnedBoothItems as $ri) {
            $req = $ri->request;
            if (!$req) continue;
            $daysToReturn = (int) $today->diffInDays(\Carbon\Carbon::parse($ri->return_date)->startOfDay(), false);
            if ($daysToReturn <= 3) {
                $alerts[] = [
                    'id' => "ret-item-{$ri->id}",
                    'category' => 'return',
                    'severity' => $daysToReturn < 0 ? 'danger' : 'warning',
                    'title' => $daysToReturn < 0
                        ? "เกินกำหนดคืนอุปกรณ์: {$ri->item_name} ({$req->code})"
                        : "ใกล้ครบกำหนดคืนใน {$daysToReturn} วัน: {$ri->item_name}",
                    'message' => "{$req->department} • จำนวน {$ri->qty} {$ri->unit} • กำหนดคืน {$ri->return_date}",
                    'time' => $ri->return_date,
                    'actionType' => 'open_request',
                    'targetId' => $req->id,
                ];
            }
        }

        return $alerts;
    }

    /**
     * Create a new stock item
     */
    public function storeItem(Request $request): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_stock', 'คุณไม่มีสิทธิ์เพิ่มรายการวัสดุในคลัง')) {
            return $denied;
        }

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:estock_items,code',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'desc' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'unit' => 'required|string|max:50',
            'unitCost' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'expiryDate' => 'nullable|date',
            'isPublished' => 'nullable|boolean',
        ]);

        $recordedBy = $this->resolveRecordedBy($request->input('recordedBy'));

        DB::transaction(function () use ($validated, $recordedBy) {
            $item = EstockItem::create([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'category' => $validated['category'],
                'description' => $validated['desc'] ?? null,
                'image' => $validated['image'] ?? null,
                'unit' => $validated['unit'],
                'unit_cost' => $validated['unitCost'] ?? 0,
                'stock' => $validated['stock'],
                'expiry_date' => !empty($validated['expiryDate']) ? $validated['expiryDate'] : null,
                'is_published' => array_key_exists('isPublished', $validated) ? (bool) $validated['isPublished'] : true,
            ]);

            if ($item->stock > 0) {
                EstockStockLog::create([
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'type' => 'IN',
                    'qty' => $item->stock,
                    'unit' => $item->unit,
                    'balance_after' => $item->stock,
                    'note' => 'เพิ่มรายการวัสดุใหม่และยอดแรกเข้า',
                    'recorded_by' => $recordedBy,
                    'recorded_at' => now(),
                ]);
            }
        });

        return response()->json([
            'message' => 'เพิ่มรายการวัสดุเรียบร้อยแล้ว',
            'state' => $this->buildStatePayload(),
        ], 201);
    }

    /**
     * Update an existing stock item
     */
    public function updateItem(Request $request, EstockItem $item): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_stock', 'คุณไม่มีสิทธิ์แก้ไขข้อมูลวัสดุในคลัง')) {
            return $denied;
        }

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:estock_items,code,' . $item->id,
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'desc' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'unit' => 'required|string|max:50',
            'unitCost' => 'nullable|numeric|min:0',
            'expiryDate' => 'nullable|date',
            'isPublished' => 'nullable|boolean',
        ]);

        $item->update([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['desc'] ?? null,
            'image' => $validated['image'] ?? null,
            'unit' => $validated['unit'],
            'unit_cost' => $validated['unitCost'] ?? $item->unit_cost,
            'expiry_date' => !empty($validated['expiryDate']) ? $validated['expiryDate'] : null,
            'is_published' => array_key_exists('isPublished', $validated) ? (bool) $validated['isPublished'] : (bool) ($item->is_published ?? true),
        ]);

        return response()->json([
            'message' => 'แก้ไขข้อมูลวัสดุเรียบร้อยแล้ว',
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * Delete a stock item
     */
    public function destroyItem(EstockItem $item): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_stock', 'คุณไม่มีสิทธิ์ลบรายการวัสดุในคลัง')) {
            return $denied;
        }

        $item->delete();

        return response()->json([
            'message' => 'ลบรายการวัสดุเรียบร้อยแล้ว',
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * Adjust stock quantity (IN / OUT) with movement log
     */
    public function adjustStock(Request $request, EstockItem $item): JsonResponse
    {
        if ($denied = $this->assertPermission('manage_stock', 'คุณไม่มีสิทธิ์ปรับยอดสต็อกวัสดุ')) {
            return $denied;
        }

        $validated = $request->validate([
            'type' => 'required|in:IN,OUT',
            'qty' => 'required|integer|min:1',
            'note' => 'required|string|max:500',
        ]);

        if ($validated['type'] === 'OUT' && $item->stock < $validated['qty']) {
            return response()->json([
                'message' => 'ไม่สามารถลดสต็อกมากกว่ายอดคงเหลือในคลังได้',
            ], 422);
        }

        $recordedBy = $this->resolveRecordedBy($request->input('recordedBy'));

        DB::transaction(function () use ($item, $validated, $recordedBy) {
            if ($validated['type'] === 'IN') {
                $item->increment('stock', $validated['qty']);
            } else {
                $item->decrement('stock', $validated['qty']);
            }
            $item->refresh();

            EstockStockLog::create([
                'item_id' => $item->id,
                'item_name' => $item->name,
                'type' => $validated['type'],
                'qty' => $validated['qty'],
                'unit' => $item->unit,
                'balance_after' => $item->stock,
                'note' => $validated['note'],
                'recorded_by' => $recordedBy,
                'recorded_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'ปรับยอดสต็อกเรียบร้อยแล้ว',
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * Submit a new material requisition request
     */
    public function storeRequest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dept' => 'required|string|max:150',
            'requesterName' => 'required|string|max:150',
            'neededDate' => 'nullable|date',
            'isRetroactive' => 'nullable|boolean',
            'actualUsedDate' => 'nullable|date',
            'retroactiveReason' => 'nullable|string|max:1000',
            'reason' => 'required|string|max:1000',
            'note' => 'nullable|string|max:1000',
            'signature' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.itemId' => 'required|integer|exists:estock_items,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.returnDate' => 'nullable|date',
        ]);

        $isRetroactive = (bool) ($validated['isRetroactive'] ?? false);
        if ($isRetroactive) {
            if (empty($validated['actualUsedDate'])) {
                return response()->json(['message' => 'กรุณาระบุวันที่ใช้งานจริงสำหรับการขอเบิกย้อนหลัง'], 422);
            }
            if (\Carbon\Carbon::parse($validated['actualUsedDate'])->startOfDay()->gt(now()->startOfDay())) {
                return response()->json(['message' => 'วันที่ใช้งานจริงในโหมดเบิกย้อนหลังต้องไม่เกินวันที่ปัจจุบัน'], 422);
            }
            if (trim((string) ($validated['retroactiveReason'] ?? '')) === '') {
                return response()->json(['message' => 'กรุณาระบุเหตุผลความจำเป็นในการขอเบิกย้อนหลัง'], 422);
            }
            $effectiveNeededDate = $validated['actualUsedDate'];
        } else {
            if (empty($validated['neededDate'])) {
                return response()->json(['message' => 'กรุณาระบุวันที่ต้องการรับของ'], 422);
            }
            $effectiveNeededDate = $validated['neededDate'];
        }

        // Pre-validate booth equipment per-item return dates
        $invMap = EstockItem::whereIn('id', collect($validated['items'])->pluck('itemId'))->get()->keyBy('id');
        $boothReturnDates = [];
        foreach ($validated['items'] as $row) {
            $invItem = $invMap->get($row['itemId']);
            if ($invItem && $invItem->category === 'อุปกรณ์ออกบูธ') {
                if (empty($row['returnDate'])) {
                    return response()->json([
                        'message' => "กรุณาระบุวันที่กำหนดคืนสำหรับ {$invItem->name}",
                    ], 422);
                }
                if ($row['returnDate'] < $effectiveNeededDate) {
                    return response()->json([
                        'message' => "วันที่กำหนดคืนของ {$invItem->name} ต้องไม่ก่อนวันที่รับของ/วันที่ใช้งานจริง",
                    ], 422);
                }
                $boothReturnDates[] = $row['returnDate'];
            }
        }

        $hasBooth = count($boothReturnDates) > 0;
        sort($boothReturnDates);
        $earliestReturnDate = $hasBooth ? $boothReturnDates[0] : null;

        $authEmployee = session('auth_employee');
        $resolvedDept = (!empty($authEmployee['dept_name'])) ? $authEmployee['dept_name'] : $validated['dept'];
        $resolvedRequester = (!empty($authEmployee['full_name'])) ? $authEmployee['full_name'] : $validated['requesterName'];

        $this->persistUserSignature($authEmployee, $validated['signature'] ?? null);

        $createdRequest = DB::transaction(function () use ($validated, $hasBooth, $earliestReturnDate, $resolvedDept, $resolvedRequester, $isRetroactive, $effectiveNeededDate) {
            $nextNumber = (EstockRequest::max('id') ?? 0) + 1;
            $code = 'REQ-' . now()->format('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

            $req = EstockRequest::create([
                'code' => $code,
                'department' => $resolvedDept,
                'requester_name' => $resolvedRequester,
                'needed_date' => $effectiveNeededDate,
                'return_date' => $earliestReturnDate,
                'return_status' => $hasBooth ? 'รอคืนอุปกรณ์' : null,
                'reason' => $validated['reason'],
                'note' => $validated['note'] ?? null,
                'is_retroactive' => $isRetroactive,
                'actual_used_date' => $isRetroactive ? $validated['actualUsedDate'] : null,
                'retroactive_reason' => $isRetroactive ? trim((string) $validated['retroactiveReason']) : null,
                'status' => 'รอหัวหน้าอนุมัติ',
                'approval_step' => 1,
                'requester_signature' => $validated['signature'],
                'requested_at' => now(),
            ]);

            foreach ($validated['items'] as $row) {
                $invItem = EstockItem::findOrFail($row['itemId']);
                if ($invItem->is_expired) {
                    abort(422, "วัสดุ {$invItem->name} หมดอายุแล้ว ไม่สามารถขอเบิกได้");
                }
                if ($row['qty'] > $invItem->stock) {
                    abort(422, "วัสดุ {$invItem->name} คงเหลือไม่เพียงพอ (คงเหลือ {$invItem->stock} {$invItem->unit})");
                }
                $isBooth = $invItem->category === 'อุปกรณ์ออกบูธ';
                EstockRequestItem::create([
                    'request_id' => $req->id,
                    'item_id' => $invItem->id,
                    'item_name' => $invItem->name,
                    'unit' => $invItem->unit,
                    'qty' => $row['qty'],
                    'unit_cost' => $invItem->unit_cost,
                    'return_date' => $isBooth ? ($row['returnDate'] ?? null) : null,
                    'return_status' => $isBooth ? 'รอคืนอุปกรณ์' : null,
                ]);
            }

            return $req;
        });

        return response()->json([
            'message' => 'ส่งคำขอเบิกวัสดุเรียบร้อยแล้ว',
            'code' => $createdRequest->code,
            'requestedAt' => $createdRequest->requested_at->format('Y-m-d H:i:s'),
            'state' => $this->buildStatePayload(),
        ], 201);
    }

    /**
     * Sign e-Signature step 2, 3, or 4 in sequence (Step 4 deducts stock)
     */
    public function signStep(Request $request, EstockRequest $estockRequest): JsonResponse
    {
        $validated = $request->validate([
            'step' => 'required|integer|in:2,3,4',
            'signerName' => 'required|string|max:150',
            'note' => 'nullable|string|max:1000',
            'signature' => 'required|string',
        ]);

        $step = (int) $validated['step'];
        $requiredPerm = 'sign_step' . $step;
        if ($denied = $this->assertPermission($requiredPerm, "คุณไม่มีสิทธิ์ลงนามอนุมัติในขั้นตอนที่ {$step}")) {
            return $denied;
        }

        $currentStep = (int) ($estockRequest->approval_step ?? 1);

        if ($currentStep >= 4 || $estockRequest->status === 'อนุมัติเรียบร้อย') {
            return response()->json(['message' => 'คำขอนี้ผ่านการอนุมัติครบทั้ง 4 ขั้นตอนแล้ว'], 422);
        }

        if ($step !== $currentStep + 1) {
            return response()->json([
                'message' => 'กรุณาลงนามตามลำดับขั้นตอน (ขั้นถัดไปคือขั้นที่ ' . ($currentStep + 1) . ')',
            ], 422);
        }

        $now = now();
        $message = '';

        $this->persistUserSignature(session('auth_employee'), $validated['signature'] ?? null);

        DB::transaction(function () use ($estockRequest, $step, $validated, $now, &$message) {
            if ($step === 2) {
                $estockRequest->update([
                    'approval_step' => 2,
                    'status' => 'หัวหน้าอนุมัติแล้ว',
                    'head_signer_name' => $validated['signerName'],
                    'head_note' => $validated['note'] ?? null,
                    'head_signature' => $validated['signature'],
                    'head_signed_at' => $now,
                    'approved_at' => $now,
                ]);
                $message = "ขั้นที่ 2: หัวหน้าผู้ขอเบิก ({$validated['signerName']}) ลงนามอนุมัติเรียบร้อยแล้ว";
            } elseif ($step === 3) {
                $estockRequest->update([
                    'approval_step' => 3,
                    'status' => 'เตรียมของเสร็จแล้ว',
                    'admin_cc_signer_name' => $validated['signerName'],
                    'admin_cc_note' => $validated['note'] ?? null,
                    'admin_cc_signature' => $validated['signature'],
                    'admin_cc_signed_at' => $now,
                ]);
                $message = "ขั้นที่ 3: Admin ฝ่าย CC ({$validated['signerName']}) ลงนามจัดเตรียมของเรียบร้อยแล้ว";
            } elseif ($step === 4) {
                $estockRequest->load('items');

                foreach ($estockRequest->items as $reqItem) {
                    if (!$reqItem->item_id) {
                        continue;
                    }
                    $invItem = EstockItem::lockForUpdate()->find($reqItem->item_id);
                    if (!$invItem) {
                        continue;
                    }
                    $deduct = min($invItem->stock, $reqItem->qty);
                    $invItem->decrement('stock', $deduct);
                    $invItem->refresh();

                    EstockStockLog::create([
                        'item_id' => $invItem->id,
                        'item_name' => $invItem->name,
                        'type' => 'OUT',
                        'qty' => $reqItem->qty,
                        'unit' => $invItem->unit,
                        'balance_after' => $invItem->stock,
                        'note' => "ตัดสต็อกตามใบเบิก {$estockRequest->code} ({$estockRequest->department})",
                        'recorded_by' => $this->resolveRecordedBy($validated['signerName']),
                        'recorded_at' => $now,
                    ]);
                }

                $estockRequest->update([
                    'approval_step' => 4,
                    'status' => 'อนุมัติเรียบร้อย',
                    'manager_cc_signer_name' => $validated['signerName'],
                    'manager_cc_note' => $validated['note'] ?? null,
                    'manager_cc_signature' => $validated['signature'],
                    'manager_cc_signed_at' => $now,
                    'approved_at' => $estockRequest->approved_at ?? $now,
                    'stock_cut_at' => $now,
                ]);
                $message = "ขั้นที่ 4: ผู้จัดการฝ่าย CC ({$validated['signerName']}) อนุมัติขั้นสุดท้ายและตัดสต็อกเรียบร้อยแล้ว";
            }
        });

        return response()->json([
            'message' => $message,
            'timestamp' => $now->format('Y-m-d H:i:s'),
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * Sign online return for booth equipment per item (Memo ข้อ 6: ไม่เซ็น = ถือว่ายังไม่คืน)
     */
    public function signReturn(Request $request, EstockRequest $estockRequest): JsonResponse
    {
        if ($denied = $this->assertPermission('sign_return', 'คุณไม่มีสิทธิ์เซ็นรับคืนอุปกรณ์ออกบูธ')) {
            return $denied;
        }

        $validated = $request->validate([
            'requestItemIds' => 'required|array|min:1',
            'requestItemIds.*' => 'integer',
            'signerName' => 'required|string|max:150',
            'note' => 'nullable|string|max:1000',
            'signature' => 'required|string',
        ]);

        if ((int) $estockRequest->approval_step < 4) {
            return response()->json(['message' => 'คำขอนี้ยังไม่ผ่านการอนุมัติครบ 4 ขั้นตอน'], 422);
        }

        $now = now();
        $returnedNames = [];

        DB::transaction(function () use ($estockRequest, $validated, $now, &$returnedNames) {
            $targetItems = EstockRequestItem::with('item')
                ->where('request_id', $estockRequest->id)
                ->whereIn('id', $validated['requestItemIds'])
                ->where(function ($q) {
                    $q->whereNull('return_status')->orWhere('return_status', '!=', 'คืนแล้ว');
                })
                ->get();

            if ($targetItems->isEmpty()) {
                abort(422, 'ไม่พบรายการอุปกรณ์ที่รอรับคืนตามที่เลือก');
            }

            foreach ($targetItems as $reqItem) {
                if ($reqItem->item_id) {
                    $invItem = EstockItem::lockForUpdate()->find($reqItem->item_id);
                    if ($invItem && $invItem->category === 'อุปกรณ์ออกบูธ') {
                        $invItem->increment('stock', $reqItem->qty);
                        $invItem->refresh();

                        EstockStockLog::create([
                            'item_id' => $invItem->id,
                            'item_name' => $invItem->name,
                            'type' => 'IN',
                            'qty' => $reqItem->qty,
                            'unit' => $invItem->unit,
                            'balance_after' => $invItem->stock,
                            'note' => "รับคืนอุปกรณ์ออกบูธ {$reqItem->item_name} ตามใบเบิก {$estockRequest->code} (เซ็นรับคืนโดย {$validated['signerName']})",
                            'recorded_by' => $this->resolveRecordedBy($validated['signerName']),
                            'recorded_at' => $now,
                        ]);
                    }
                }

                $reqItem->update([
                    'return_status' => 'คืนแล้ว',
                    'return_signer_name' => $validated['signerName'],
                    'return_note' => $validated['note'] ?? null,
                    'return_signature' => $validated['signature'],
                    'returned_at' => $now,
                ]);

                $returnedNames[] = "{$reqItem->item_name} ({$reqItem->qty} {$reqItem->unit})";
            }

            // Check if all booth items in this request are now returned
            $remainingUnreturned = EstockRequestItem::where('request_id', $estockRequest->id)
                ->whereNotNull('return_date')
                ->where(function ($q) {
                    $q->whereNull('return_status')->orWhere('return_status', '!=', 'คืนแล้ว');
                })
                ->count();

            $estockRequest->update([
                'return_status' => $remainingUnreturned === 0 ? 'คืนแล้ว' : 'รอคืนอุปกรณ์',
                'return_signer_name' => $validated['signerName'],
                'return_note' => $validated['note'] ?? null,
                'return_signature' => $validated['signature'],
                'returned_at' => $remainingUnreturned === 0 ? $now : $estockRequest->returned_at,
            ]);
        });

        $listText = implode(', ', $returnedNames);

        return response()->json([
            'message' => "เซ็นรับคืนอุปกรณ์: {$listText} เรียบร้อยแล้ว และคืนสต็อกกลับเข้าคลังทันที",
            'timestamp' => $now->format('Y-m-d H:i:s'),
            'state' => $this->buildStatePayload(),
        ]);
    }

    /**
     * Approve request and deduct stock in real time
     */
    public function approveRequest(EstockRequest $estockRequest): JsonResponse
    {
        if ($estockRequest->status === 'ตัดสต็อกแล้ว') {
            return response()->json(['message' => 'คำขอนี้ได้รับการอนุมัติและตัดสต็อกไปแล้ว'], 422);
        }

        $now = now();

        DB::transaction(function () use ($estockRequest, $now) {
            $estockRequest->load('items');

            foreach ($estockRequest->items as $reqItem) {
                if (!$reqItem->item_id) {
                    continue;
                }
                $invItem = EstockItem::lockForUpdate()->find($reqItem->item_id);
                if (!$invItem) {
                    continue;
                }
                $deduct = min($invItem->stock, $reqItem->qty);
                $invItem->decrement('stock', $deduct);
                $invItem->refresh();

                EstockStockLog::create([
                    'item_id' => $invItem->id,
                    'item_name' => $invItem->name,
                    'type' => 'OUT',
                    'qty' => $reqItem->qty,
                    'unit' => $invItem->unit,
                    'balance_after' => $invItem->stock,
                    'note' => "ตัดสต็อกตามใบเบิก {$estockRequest->code} ({$estockRequest->department})",
                    'recorded_by' => $this->resolveRecordedBy('ผู้จัดการ CC'),
                    'recorded_at' => $now,
                ]);
            }

            $estockRequest->update([
                'status' => 'ตัดสต็อกแล้ว',
                'approved_at' => $now,
                'stock_cut_at' => $now,
            ]);
        });

        return response()->json([
            'message' => "อนุมัติและตัดสต็อกคำขอ {$estockRequest->code} เรียบร้อยแล้ว",
            'timestamp' => $now->format('Y-m-d H:i:s'),
            'state' => $this->buildStatePayload(),
        ]);
    }
}
