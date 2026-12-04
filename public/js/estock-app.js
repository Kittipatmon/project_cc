function estockApp() {
            return {
                currentMode: 'catalog',
                authUser: null,
                rbac: {
                    current: { isAuthenticated: false, roleSlug: 'guest', roleName: 'ผู้เยี่ยมชม', source: 'guest', permissions: [] },
                    roles: [],
                    assignments: [],
                    permissionCatalog: []
                },
                rbacForm: {
                    targetType: 'employee',
                    targetKey: '',
                    roleId: ''
                },
                rbacEmpSearch: '',
                rbacEmpDropdownOpen: false,
                selectedRbacAssignmentId: null,
                isEditingRoleMatrix: false,
                isSavingRoleMatrix: false,
                roleMatrixDraft: {},
                toast: { show: false, type: 'success', message: '' },
                toastTimer: null,
                rbacSigMode: 'draw',
                rbacSigFile: null,
                rbacSigFilePreview: '',
                rbacSigCtx: null,
                rbacSigHasDrawn: false,
                rbacLogActionFilter: 'all',
                rbacLogSearch: '',
                myEstockReqPage: 1,
                myEstockReqPerPage: 10,
                stockLogPage: 1,
                stockLogPerPage: 10,
                adminEstockReqPage: 1,
                adminEstockReqPerPage: 10,
                adminMediaReqPage: 1,
                adminMediaReqPerPage: 10,
                rbacAssignPage: 1,
                rbacAssignPerPage: 5,
                rbacLogPage: 1,
                rbacLogPerPage: 10,
                currentUser: {
                    id: null,
                    empCode: '',
                    name: '',
                    deptName: '',
                    role: ''
                },
                departments: [],
                employees: [],
                ccTeam: { deptName: 'Corporate Communication', managerName: 'ผู้จัดการฝ่าย CC', staffNames: [] },
                showUserDropdown: false,
                showMobileNav: false,
                userSearchQuery: '',

                // Catalog & Cart state
                categories: [],
                showCategoryModal: false,
                categoryForm: { id: null, name: '', description: '', isReturnable: false },
                catalogSearch: '',
                catalogCategory: 'all',
                cart: [],
                cardQtys: {},
                showCartDropdown: false,

                // Admin Master Requests Table Filters
                adminReqSearch: '',

                // CC Media Admin Management State
                mediaRequests: [],
                mediaServices: [],
                mediaReqSearch: '',
                mediaReqTypeFilter: 'all',
                mediaReqStatusFilter: 'all',
                mediaReqCompFilter: 'all',
                mediaTypeCategoryFilter: 'all',
                mediaReviewTarget: null,
                mediaReviewFiles: [],
                isSavingMediaReview: false,
                mediaReviewSavedNotice: '',
                mediaReviewForm: { completeness_status: 'pending', status: 'รอยืนยันข้อมูล', approve_next_step: false, add_revision: false, comment_message: '' },
                showMediaServiceModal: false,
                mediaServiceForm: { id: null, media_type: 'graphic', subtype: '', description: '', sla_days: 7, revision_days: 3, is_active: true },
                mediaAdminSigCtx: null,
                mediaAdminHasSigned: false,
                mediaDashYear: 'all',
                mediaDashMonth: 'all',
                mediaThaiMonthsFull: ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'],
                mediaReportFilter: { media_type: 'all', media_subtype: 'all', status: 'all', dept: 'all', requester: '', retroactive: 'all', date_from: '', date_to: '' },
                mediaReportAllCols: [
                    { key: 'code', label: 'เลขที่คำขอ' },
                    { key: 'requested_at', label: 'วันที่ส่งคำขอ' },
                    { key: 'media_type', label: 'ประเภทสื่อ' },
                    { key: 'media_subtype', label: 'รูปแบบงาน' },
                    { key: 'title', label: 'ชื่องาน' },
                    { key: 'department_name', label: 'ฝ่าย / แผนก' },
                    { key: 'requester_name', label: 'ผู้ร้องขอ' },
                    { key: 'assigned_staff', label: 'ผู้รับผิดชอบ (CC)' },
                    { key: 'deadline_date', label: 'กำหนดส่ง (SLA)' },
                    { key: 'status', label: 'สถานะงาน' },
                    { key: 'info_request_count', label: 'จำนวนครั้งขอข้อมูล' },
                    { key: 'revision_count', label: 'จำนวนครั้งแก้ไข' },
                    { key: 'delay_days', label: 'จำนวนวันล่าช้า' },
                    { key: 'satisfaction_rating', label: 'ความพึงพอใจ (ดาว)' },
                    { key: 'is_retroactive', label: 'งานย้อนหลัง' },
                ],
                mediaReportSelectedCols: ['code', 'requested_at', 'media_subtype', 'title', 'department_name', 'assigned_staff', 'deadline_date', 'status', 'info_request_count', 'delay_days', 'is_retroactive'],
                adminReqDeptFilter: 'all',
                adminReqStatusFilter: 'all',
                adminReqTypeFilter: 'all',
                adminReqDateFrom: '',
                adminReqDateTo: '',

                // Backend filters
                selectedCategory: 'all',
                searchQuery: '',
                stockStatusFilter: 'all',
                expiryFilter: 'all',
                sortBy: 'newest',
                stockViewMode: localStorage.getItem('kumwell_estock_stock_view') || 'table',
                logTypeFilter: 'all',

                // Budget & Cost Tracking (Memo ข้อ 7)
                budgetSummary: {
                    inventoryTotalValue: 0,
                    expiredInventoryValue: 0,
                    approvedSpentTotal: 0,
                    pendingEstimatedTotal: 0,
                    grandRequestTotal: 0,
                    activeDeptCount: 0,
                    byDepartment: [],
                    byCategory: [],
                    byActivity: []
                },
                budgetDeptFilter: 'all',
                budgetStatusFilter: 'all',

                // Report Builder & Exporter (Memo ข้อ 8)
                reportType: 'requests',
                reportDateFrom: '',
                reportDateTo: '',
                reportDeptFilter: 'all',
                reportCategoryFilter: 'all',
                reportStatusFilter: 'all',
                reportFieldCatalogs: {
                    requests: [
                        { key: 'code', label: 'เลขที่ใบเบิก', numeric: false },
                        { key: 'requestedAt', label: 'วันที่ขอเบิก', numeric: false },
                        { key: 'neededDate', label: 'วันที่รับของ', numeric: false },
                        { key: 'dept', label: 'ฝ่าย/แผนก', numeric: false },
                        { key: 'requesterName', label: 'ผู้ขอเบิก', numeric: false },
                        { key: 'itemsSummary', label: 'รายการวัสดุและจำนวน', numeric: false },
                        { key: 'reason', label: 'กิจกรรม/เหตุผล', numeric: false },
                        { key: 'status', label: 'สถานะคำขอ', numeric: false },
                        { key: 'approverName', label: 'ผู้อนุมัติ', numeric: false },
                        { key: 'approvedAt', label: 'วันเวลาอนุมัติ', numeric: false },
                        { key: 'isRetroactiveLabel', label: 'ประเภทคำขอ (ปกติ/ย้อนหลัง)', numeric: false },
                        { key: 'returnStatus', label: 'สถานะคืนอุปกรณ์บูธ', numeric: false },
                        { key: 'totalCost', label: 'มูลค่ารวม (บาท)', numeric: true }
                    ],
                    inventory: [
                        { key: 'code', label: 'รหัสวัสดุ', numeric: false },
                        { key: 'name', label: 'ชื่อรายการวัสดุ', numeric: false },
                        { key: 'category', label: 'หมวดหมู่', numeric: false },
                        { key: 'stock', label: 'คงเหลือ', numeric: true },
                        { key: 'unit', label: 'หน่วยนับ', numeric: false },
                        { key: 'unitCost', label: 'ต้นทุน/ชิ้น (บาท)', numeric: true },
                        { key: 'totalValue', label: 'มูลค่าคงคลัง (บาท)', numeric: true },
                        { key: 'expiryDate', label: 'วันหมดอายุ', numeric: false },
                        { key: 'addedAt', label: 'วันที่เพิ่มเข้าคลัง', numeric: false }
                    ],
                    logs: [
                        { key: 'timestamp', label: 'วันและเวลาบันทึก', numeric: false },
                        { key: 'itemName', label: 'รายการวัสดุ', numeric: false },
                        { key: 'typeLabel', label: 'ประเภท', numeric: false },
                        { key: 'qtySigned', label: 'จำนวนที่ปรับ', numeric: true },
                        { key: 'unit', label: 'หน่วยนับ', numeric: false },
                        { key: 'balance', label: 'คงเหลือหลังปรับ', numeric: true },
                        { key: 'note', label: 'หมายเหตุ', numeric: false },
                        { key: 'recordedBy', label: 'ผู้บันทึก', numeric: false }
                    ]
                },
                reportSelectedFields: {
                    requests: ['code', 'requestedAt', 'dept', 'requesterName', 'itemsSummary', 'status', 'approverName', 'approvedAt', 'totalCost'],
                    inventory: ['code', 'name', 'category', 'stock', 'unit', 'unitCost', 'totalValue', 'expiryDate'],
                    logs: ['timestamp', 'itemName', 'typeLabel', 'qtySigned', 'unit', 'balance', 'note', 'recordedBy']
                },
                logSearchQuery: '',

                // Frontend history filters
                reqHistoryDeptFilter: 'all',
                reqHistoryStatusFilter: 'all',
                reqHistorySearch: '',

                // Modals
                showItemModal: false,
                isEditing: false,
                showAdjustModal: false,
                adjustAction: 'IN',
                adjustQty: 10,
                adjustNote: '',
                adjustTarget: {},

                // 4-Step e-Signature Approval Modal
                showSignModal: false,
                activeSignReqId: null,
                signForm: {
                    signerName: '',
                    note: ''
                },
                approveIsDrawing: false,
                approveHasSigned: false,
                approveSigCtx: null,
                trackStatuses: [
                    { label: 'ส่งคำขอแล้ว' },
                    { label: 'รอหัวหน้าอนุมัติ' },
                    { label: 'หัวหน้าอนุมัติแล้ว' },
                    { label: 'เตรียมของเสร็จแล้ว' },
                    { label: 'อนุมัติเรียบร้อย' }
                ],

                // Date validation
                dateWarning: '',
                earliestValidDateThai: '',

                // Requisition Form
                reqForm: {
                    dept: 'ฝ่ายการตลาด',
                    neededDate: '',
                    isRetroactive: false,
                    actualUsedDate: '',
                    retroactiveReason: '',
                    returnDate: '',
                    reason: '',
                    note: '',
                    confirmed: false
                },

                // Booth Equipment Return Modal (Memo ข้อ 6)
                showReturnModal: false,
                activeReturnReqId: null,
                returnSelectedIds: [],
                returnForm: {
                    signerName: '',
                    note: ''
                },
                returnIsDrawing: false,
                returnHasSigned: false,
                returnSigCtx: null,
                reqRows: [
                    { uid: 1, itemId: '', qty: 1, returnDate: '' }
                ],

                // Signature pad state
                isDrawing: false,
                hasSigned: false,
                savedUserSignature: null,
                reqSigMode: 'draw',
                reqUploadedSig: null,
                approveSigMode: 'draw',
                approveUploadedSig: null,
                sigCtx: null,

                modalItem: {
                    id: null,
                    code: '',
                    name: '',
                    category: 'สื่อสิ่งพิมพ์',
                    desc: '',
                    image: '',
                    unit: 'ชุด',
                    stock: 100,
                    expiryDate: ''
                },

                apiBase: (window.KW_ESTOCK_CONFIG?.apiBase || '/estock/api'),
                isLoading: true,
                inventory: [],
                requests: [],
                stockLogs: [],
                notifications: [],
                showNotifDropdown: false,
                notifTab: 'all',
                reqSubTab: 'mine',
                readNotifIds: [],

                async initApp() {
                    this.calculateEarliestDate();
                    try {
                        const savedRead = localStorage.getItem('kumwell_estock_read_notifs');
                        if (savedRead) this.readNotifIds = JSON.parse(savedRead);
                    } catch (e) {}

                    // Sync initial view from URL query (?view=catalog|requests|stock|form&tab=approvals)
                    const params = new URLSearchParams(window.location.search);
                    const view = params.get('view');
                    const tab = params.get('tab');
                    if (tab === 'approvals') this.reqSubTab = 'approvals';
                    if (view === 'requests') this.currentMode = 'requests';
                    else if (view === 'admin_requests') this.currentMode = 'admin_requests';
                    else if (view === 'media_requests') this.currentMode = 'media_requests';
                    else if (view === 'media_types') this.currentMode = 'media_types';
                    else if (view === 'media_reports') this.currentMode = 'media_reports';
                    else if (view === 'stock') this.currentMode = 'backend';
                    else if (view === 'stock_categories') this.currentMode = 'stock_categories';
                    else if (view === 'budget') this.currentMode = 'budget';
                    else if (view === 'reports') this.currentMode = 'reports';
                    else if (view === 'permissions') this.currentMode = 'permissions';
                    else if (view === 'form') this.currentMode = 'frontend';
                    else if (view === 'catalog') this.currentMode = 'catalog';

                    await this.loadState();
                    if (this.isManagementMode) {
                        this.loadMediaAdminState();
                    }

                    this.$nextTick(() => this.initSignatureCanvas());
                    this.$watch('currentMode', (val) => {
                        if (val === 'frontend') {
                            this.$nextTick(() => this.initSignatureCanvas());
                        }
                    });
                },

                async apiRequest(path, method = 'GET', body = null) {
                    const headers = {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    };
                    const options = { method, headers };
                    if (body !== null) {
                        headers['Content-Type'] = 'application/json';
                        options.body = JSON.stringify(body);
                    }
                    const res = await fetch(`${this.apiBase}${path}`, options);
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const errMsg = data.message || (data.errors ? Object.values(data.errors).flat().join('\n') : 'เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล');
                        throw new Error(errMsg);
                    }
                    return data;
                },

                applyState(state) {
                    if (!state) return;
                    this.authUser = state.authUser || null;
                    this.savedUserSignature = state.currentUserSignature || state.rbac?.currentAssignerSignature || null;
                    if (this.savedUserSignature && !this.hasSigned && this.reqSigMode === 'draw') {
                        this.reqSigMode = 'saved';
                        this.hasSigned = true;
                    }
                    if (state.rbac) {
                        this.rbac = state.rbac;
                        if (state.rbac.mySignature) {
                            this.rbacSigMode = 'saved';
                        } else if (this.rbacSigMode === 'saved') {
                            this.rbacSigMode = 'draw';
                        }
                        if (this.currentMode === 'permissions' && this.rbacSigMode === 'draw') {
                            this.$nextTick(() => this.initRbacSigPad());
                        }
                    }
                    if (Array.isArray(state.categories)) {
                        this.categories = state.categories;
                    }
                    this.inventory = state.inventory || [];
                    this.requests = state.requests || [];
                    this.stockLogs = state.stockLogs || [];
                    this.notifications = state.notifications || [];
                    if (state.budgetSummary) {
                        this.budgetSummary = state.budgetSummary;
                    }
                    if (state.departments && state.departments.length > 0) {
                        this.departments = state.departments;
                    }
                    if (state.employees && state.employees.length > 0) {
                        this.employees = state.employees;
                    }
                    if (this.authUser) {
                        this.selectCurrentUser({
                            id: this.authUser.id,
                            empCode: '',
                            fullName: this.authUser.full_name,
                            deptName: this.authUser.dept_name || 'ไม่ระบุฝ่าย',
                            role: this.authUser.role || 'staff'
                        }, false);
                    } else {
                        localStorage.removeItem('kumwell_estock_emp_id');
                        this.currentUser = { id: null, empCode: '', name: '', deptName: '', role: '' };
                        this.reqForm.dept = '';
                    }
                    if (state.ccTeam) {
                        this.ccTeam = state.ccTeam;
                    }
                    this.inventory.forEach(item => {
                        if (!this.cardQtys[item.id]) this.cardQtys[item.id] = 1;
                    });
                },

                selectCurrentUser(emp, closeMenu = true) {
                    this.currentUser = {
                        id: emp.id,
                        empCode: emp.empCode,
                        name: emp.fullName,
                        deptName: emp.deptName,
                        role: emp.role
                    };
                    if (emp.deptName && emp.deptName !== 'ไม่ระบุฝ่าย') {
                        this.reqForm.dept = emp.deptName;
                    }
                    if (closeMenu) this.showUserDropdown = false;
                },

                get userInitials() {
                    const name = (this.currentUser.name || '').trim();
                    if (!name) return 'KW';
                    const parts = name.split(/\s+/);
                    if (parts.length >= 2) {
                        return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
                    }
                    return name.substring(0, 2).toUpperCase();
                },

                get filteredEmployees() {
                    const q = this.userSearchQuery.trim().toLowerCase();
                    if (!q) return this.employees.slice(0, 40);
                    return this.employees.filter(e =>
                        e.fullName.toLowerCase().includes(q) ||
                        e.empCode.toLowerCase().includes(q) ||
                        e.deptName.toLowerCase().includes(q)
                    ).slice(0, 40);
                },

                get selectedDeptManagerName() {
                    const dept = this.departments.find(d => d.name === this.reqForm.dept);
                    return (dept && dept.managerName) ? dept.managerName : 'หัวหน้าฝ่ายที่เลือก';
                },

                // Notification Helpers (Memo ข้อ 5)
                isNotifRead(id) {
                    return this.readNotifIds.includes(id);
                },

                get unreadNotifCount() {
                    return this.notifications.filter(n => !this.isNotifRead(n.id)).length;
                },

                get filteredNotifications() {
                    if (this.notifTab === 'all') return this.notifications;
                    return this.notifications.filter(n => n.category === this.notifTab);
                },

                markAllNotifsRead() {
                    const allIds = this.notifications.map(n => n.id);
                    this.readNotifIds = Array.from(new Set([...this.readNotifIds, ...allIds]));
                    localStorage.setItem('kumwell_estock_read_notifs', JSON.stringify(this.readNotifIds));
                },

                handleNotifClick(n) {
                    if (!this.isNotifRead(n.id)) {
                        this.readNotifIds.push(n.id);
                        localStorage.setItem('kumwell_estock_read_notifs', JSON.stringify(this.readNotifIds));
                    }
                    this.showNotifDropdown = false;

                    if (n.actionType === 'open_url' && n.url) {
                        window.location.href = n.url;
                        return;
                    }
                    if (n.actionType === 'open_approval' || (n.url && n.url.includes('tab=approvals'))) {
                        this.reqSubTab = 'approvals';
                        this.myEstockReqPage = 1;
                        this.switchMode('requests');
                    } else if (n.actionType === 'open_request') {
                        this.reqSubTab = 'mine';
                        this.myEstockReqPage = 1;
                        this.switchMode('requests');
                    } else if (n.actionType === 'filter_low_stock') {
                        this.resetBackendFilters();
                        this.stockStatusFilter = 'low';
                        this.switchMode('backend');
                    } else if (n.actionType === 'filter_expired') {
                        this.resetBackendFilters();
                        this.expiryFilter = 'expired';
                        this.switchMode('backend');
                    } else if (n.actionType === 'filter_expiring') {
                        this.resetBackendFilters();
                        this.expiryFilter = 'has_expiry';
                        this.switchMode('backend');
                    }
                },

                async loadState() {
                    this.isLoading = true;
                    const startedAt = Date.now();
                    try {
                        const data = await this.apiRequest('/state', 'GET');
                        this.applyState(data);
                    } catch (err) {
                        console.error(err);
                        alert('ไม่สามารถโหลดข้อมูลจากฐานข้อมูลได้: ' + err.message);
                    } finally {
                        const elapsed = Date.now() - startedAt;
                        if (elapsed < 380) {
                            await new Promise(resolve => setTimeout(resolve, 380 - elapsed));
                        }
                        this.isLoading = false;
                    }
                },

                switchMode(mode) {
                    const permMap = {
                        backend: 'manage_stock',
                        stock_categories: 'manage_stock',
                        budget: 'view_budget',
                        reports: 'export_report',
                        permissions: 'manage_permissions'
                    };
                    if (permMap[mode] && !this.can(permMap[mode])) {
                        alert(`คุณไม่มีสิทธิ์เข้าถึงหน้านี้ (บทบาทปัจจุบัน: ${this.rbac.current.roleName})`);
                        return;
                    }
                    this.currentMode = mode;
                    this.mediaReviewTarget = null;
                    this.mediaReviewSavedNotice = '';
                    const viewMap = { catalog: 'catalog', frontend: 'form', requests: 'requests', admin_requests: 'admin_requests', media_requests: 'media_requests', media_types: 'media_types', media_reports: 'media_reports', backend: 'stock', stock_categories: 'stock_categories', budget: 'budget', reports: 'reports', permissions: 'permissions' };
                    const url = new URL(window.location.href);
                    url.searchParams.set('view', viewMap[mode] || 'catalog');
                    window.history.replaceState({}, '', url.toString());
                    if ((mode === 'media_requests' || mode === 'media_types' || mode === 'media_reports') && this.mediaRequests.length === 0 && this.mediaServices.length === 0) {
                        this.loadMediaAdminState();
                    }
                    if (mode === 'permissions' && this.rbacSigMode === 'draw') {
                        this.$nextTick(() => this.initRbacSigPad());
                    }
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                // RBAC Helpers (Memo ข้อ 9 — appkum_cc.cc_roles & cc_role_assignments)
                get isManagementMode() {
                    return ['admin_requests', 'media_requests', 'media_types', 'media_reports', 'budget', 'reports', 'backend', 'stock_categories', 'permissions'].includes(this.currentMode);
                },

                get mediaAvailableYears() {
                    const set = new Set([new Date().getFullYear()]);
                    (this.mediaRequests || []).forEach(r => {
                        const dt = (r.requestedAt || r.deadlineDate || '').slice(0, 4);
                        if (/^\d{4}$/.test(dt)) set.add(parseInt(dt, 10));
                    });
                    return Array.from(set).sort((a, b) => b - a);
                },

                get mediaDashPeriodLabel() {
                    if (this.mediaDashYear === 'all') return 'แสดงข้อมูลภาพรวมทุกปี ทุกเดือน';
                    const beYear = parseInt(this.mediaDashYear, 10) + 543;
                    if (this.mediaDashMonth === 'all') return `แสดงข้อมูลทั้งปี พ.ศ. ${beYear}`;
                    const mName = this.mediaThaiMonthsFull[parseInt(this.mediaDashMonth, 10) - 1] || '';
                    return `แสดงข้อมูลเฉพาะเดือน ${mName} พ.ศ. ${beYear}`;
                },

                get mediaDashFilteredRequests() {
                    return (this.mediaRequests || []).filter(r => {
                        const iso = (r.requestedAt || r.deadlineDate || '').slice(0, 10);
                        if (this.mediaDashYear !== 'all' && !iso.startsWith(this.mediaDashYear)) return false;
                        if (this.mediaDashYear !== 'all' && this.mediaDashMonth !== 'all') {
                            const mm = String(parseInt(this.mediaDashMonth, 10)).padStart(2, '0');
                            if (iso.slice(5, 7) !== mm) return false;
                        }
                        return true;
                    });
                },

                get mediaMonthlySeries() {
                    const shorts = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                    const counts = Array(12).fill(0);
                    (this.mediaRequests || []).forEach(r => {
                        const iso = (r.requestedAt || r.deadlineDate || '').slice(0, 10);
                        if (this.mediaDashYear !== 'all' && !iso.startsWith(this.mediaDashYear)) return;
                        const m = parseInt(iso.slice(5, 7), 10);
                        if (m >= 1 && m <= 12) counts[m - 1]++;
                    });
                    return shorts.map((short, idx) => ({ month: idx + 1, short, count: counts[idx] }));
                },

                get mediaMonthlyMax() {
                    return Math.max(0, ...this.mediaMonthlySeries.map(m => m.count));
                },

                get mediaKpi() {
                    const list = this.mediaDashFilteredRequests;
                    const total = list.length;
                    const finishedList = list.filter(r => r.status === 'เสร็จสิ้น');
                    const onTime = finishedList.filter(r => !r.deadlineDate || !r.completedAt || r.completedAt.slice(0, 10) <= r.deadlineDate).length;
                    const totalInfo = list.reduce((s, r) => s + (r.infoRequestCount || 0), 0);
                    const turnaroundList = list
                        .filter(r => r.requestedAt && r.completedAt)
                        .map(r => Math.max(0, (new Date(r.completedAt.replace(' ', 'T')) - new Date(r.requestedAt.replace(' ', 'T'))) / 86400000));
                    const avgTurnaroundDays = turnaroundList.length > 0
                        ? (turnaroundList.reduce((a, b) => a + b, 0) / turnaroundList.length).toFixed(1)
                        : '0.0';
                    const ratedList = list.filter(r => r.satisfactionRating && Number(r.satisfactionRating) > 0);
                    const avgSatisfaction = ratedList.length > 0
                        ? (ratedList.reduce((s, r) => s + Number(r.satisfactionRating), 0) / ratedList.length).toFixed(1)
                        : '0.0';
                    const qCounts = [0, 0, 0, 0];
                    list.forEach(r => {
                        const iso = (r.requestedAt || '').slice(0, 10);
                        if (iso.length >= 7) {
                            const m = parseInt(iso.slice(5, 7), 10);
                            if (m >= 1 && m <= 12) qCounts[Math.floor((m - 1) / 3)]++;
                        }
                    });
                    return {
                        total,
                        finished: finishedList.length,
                        onTimeRate: finishedList.length > 0 ? Math.round((onTime / finishedList.length) * 100) : 100,
                        avgInfoReqs: total > 0 ? (totalInfo / total).toFixed(1) : '0.0',
                        retroCount: list.filter(r => r.isRetroactive).length,
                        totalRevisions: list.reduce((s, r) => s + (r.revisionCount || 0), 0),
                        avgTurnaroundDays,
                        avgSatisfaction,
                        ratedCount: ratedList.length,
                        quarters: [
                            { q: 1, months: 'ม.ค.–มี.ค.', count: qCounts[0] },
                            { q: 2, months: 'เม.ย.–มิ.ย.', count: qCounts[1] },
                            { q: 3, months: 'ก.ค.–ก.ย.', count: qCounts[2] },
                            { q: 4, months: 'ต.ค.–ธ.ค.', count: qCounts[3] },
                        ],
                    };
                },

                get mediaReportSubtypeOptions() {
                    const set = new Set();
                    this.mediaServices.forEach(s => {
                        if (this.mediaReportFilter.media_type === 'all' || s.type === this.mediaReportFilter.media_type) {
                            if (s.subtype) set.add(s.subtype);
                        }
                    });
                    this.mediaRequests.forEach(r => {
                        if (this.mediaReportFilter.media_type === 'all' || r.mediaType === this.mediaReportFilter.media_type) {
                            if (r.mediaSubtype) set.add(r.mediaSubtype);
                        }
                    });
                    return Array.from(set);
                },

                get mediaReportDeptOptions() {
                    const set = new Set();
                    this.mediaRequests.forEach(r => { if (r.departmentName) set.add(r.departmentName); });
                    return Array.from(set).sort((a, b) => a.localeCompare(b, 'th'));
                },

                get mediaStaffStats() {
                    const map = {};
                    this.mediaDashFilteredRequests.forEach(r => {
                        const name = r.assignedStaffName || 'ยังไม่มอบหมาย';
                        if (!map[name]) map[name] = { name, total: 0, active: 0, done: 0, infoReqs: 0 };
                        map[name].total++;
                        if (r.status === 'เสร็จสิ้น') map[name].done++;
                        else if (r.status !== 'ยกเลิก') map[name].active++;
                        map[name].infoReqs += (r.infoRequestCount || 0);
                    });
                    return Object.values(map).sort((a, b) => b.total - a.total);
                },

                get mediaTypeBreakdown() {
                    const list = this.mediaDashFilteredRequests;
                    const total = Math.max(1, list.length);
                    const defs = [
                        { type: 'graphic', label: 'งานกราฟิก (7 วันทำการ)', barClass: 'bg-[#0B3D8D]' },
                        { type: 'video', label: 'งานวิดีโอ (14 วันทำการ)', barClass: 'bg-[#FFB800]' },
                        { type: 'photo', label: 'งานถ่ายภาพ (5 วันทำการ)', barClass: 'bg-emerald-600' },
                    ];
                    return defs.map(d => {
                        const count = list.filter(r => r.mediaType === d.type).length;
                        return { ...d, count, pct: list.length ? Math.round((count / total) * 100) : 0 };
                    });
                },

                get mediaReportAutoFilename() {
                    const now = new Date();
                    const months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                    const yy = String(now.getFullYear() + 543).slice(-2);
                    return `รายงานคำขอจัดทำสื่อ_${months[now.getMonth()]}${yy}`;
                },

                get mediaReportPreviewColumns() {
                    const selected = this.mediaReportSelectedCols || [];
                    const cols = this.mediaReportAllCols.filter(c => selected.includes(c.key));
                    return cols.length ? cols : this.mediaReportAllCols;
                },

                get mediaReportPreviewRows() {
                    const f = this.mediaReportFilter;
                    const reqQuery = (f.requester || '').trim().toLowerCase();
                    let df = f.date_from || '';
                    let dt = f.date_to || '';
                    if (!df && !dt && this.mediaDashYear !== 'all') {
                        const y = parseInt(this.mediaDashYear, 10);
                        if (this.mediaDashMonth === 'all') {
                            df = `${y}-01-01`;
                            dt = `${y}-12-31`;
                        } else {
                            const m = parseInt(this.mediaDashMonth, 10);
                            const lastDay = new Date(y, m, 0).getDate();
                            const mm = String(m).padStart(2, '0');
                            df = `${y}-${mm}-01`;
                            dt = `${y}-${mm}-${String(lastDay).padStart(2, '0')}`;
                        }
                    }
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    return this.mediaRequests.filter(r => {
                        if (f.media_type !== 'all' && r.mediaType !== f.media_type) return false;
                        if (f.media_subtype && f.media_subtype !== 'all' && r.mediaSubtype !== f.media_subtype) return false;
                        if (f.status !== 'all' && r.status !== f.status) return false;
                        if (f.dept && f.dept !== 'all' && r.departmentName !== f.dept) return false;
                        if (reqQuery && !(r.requesterName || '').toLowerCase().includes(reqQuery)) return false;
                        if (f.retroactive === 'yes' && !r.isRetroactive) return false;
                        if (f.retroactive === 'no' && r.isRetroactive) return false;
                        const reqDate = (r.requestedAt || '').slice(0, 10);
                        if (df && reqDate && reqDate < df) return false;
                        if (dt && reqDate && reqDate > dt) return false;
                        return true;
                    }).map(r => {
                        let delayDays = 0;
                        if (r.deadlineDate && r.status !== 'ยกเลิก') {
                            const dl = new Date(r.deadlineDate + 'T00:00:00');
                            const ref = r.completedAt ? new Date(r.completedAt.slice(0, 10) + 'T00:00:00') : today;
                            if (ref > dl) delayDays = Math.round((ref - dl) / 86400000);
                        }
                        return {
                            code: r.code,
                            requested_at: r.requestedAt ? this.formatThaiDateOnly(r.requestedAt.slice(0, 10)) : '—',
                            media_type: r.mediaTypeLabel || r.mediaType,
                            media_subtype: r.mediaSubtype || '—',
                            title: r.title || '—',
                            department_name: r.departmentName || '—',
                            requester_name: r.requesterName || '—',
                            assigned_staff: r.assignedStaffName || 'ยังไม่มอบหมาย',
                            deadline_date: r.deadlineDate ? this.formatThaiDateOnly(r.deadlineDate) : '—',
                            status: r.status || '—',
                            info_request_count: r.infoRequestCount || 0,
                            revision_count: r.revisionCount || 0,
                            delay_days: delayDays,
                            satisfaction_rating: r.satisfactionRating ? `${r.satisfactionRating} / 5` : '—',
                            is_retroactive: r.isRetroactive ? 'ย้อนหลัง' : 'ปกติ',
                        };
                    });
                },

                buildMediaExportUrl(fmt) {
                    const p = new URLSearchParams();
                    p.set('format', fmt);
                    p.set('media_type', this.mediaReportFilter.media_type);
                    if (this.mediaReportFilter.media_subtype && this.mediaReportFilter.media_subtype !== 'all') {
                        p.set('media_subtype', this.mediaReportFilter.media_subtype);
                    }
                    p.set('status', this.mediaReportFilter.status);
                    if (this.mediaReportFilter.dept && this.mediaReportFilter.dept !== 'all') {
                        p.set('dept', this.mediaReportFilter.dept);
                    }
                    if (this.mediaReportFilter.requester && this.mediaReportFilter.requester.trim() !== '') {
                        p.set('requester', this.mediaReportFilter.requester.trim());
                    }
                    p.set('retroactive', this.mediaReportFilter.retroactive);
                    let df = this.mediaReportFilter.date_from;
                    let dt = this.mediaReportFilter.date_to;
                    if (!df && !dt && this.mediaDashYear !== 'all') {
                        const y = parseInt(this.mediaDashYear, 10);
                        if (this.mediaDashMonth === 'all') {
                            df = `${y}-01-01`;
                            dt = `${y}-12-31`;
                        } else {
                            const m = parseInt(this.mediaDashMonth, 10);
                            const lastDay = new Date(y, m, 0).getDate();
                            const mm = String(m).padStart(2, '0');
                            df = `${y}-${mm}-01`;
                            dt = `${y}-${mm}-${String(lastDay).padStart(2, '0')}`;
                        }
                    }
                    if (df) p.set('date_from', df);
                    if (dt) p.set('date_to', dt);
                    if (this.mediaReportSelectedCols.length) p.set('columns', this.mediaReportSelectedCols.join(','));
                    return '/media/report/export?' + p.toString();
                },

                get mediaActiveCount() {
                    return this.mediaRequests.filter(r => !['เสร็จสิ้น', 'ยกเลิก'].includes(r.status)).length;
                },

                get filteredAdminMediaRequests() {
                    const q = (this.mediaReqSearch || '').trim().toLowerCase();
                    return this.mediaRequests.filter(r => {
                        if (this.mediaReqTypeFilter !== 'all' && r.mediaType !== this.mediaReqTypeFilter) return false;
                        if (this.mediaReqStatusFilter !== 'all' && r.status !== this.mediaReqStatusFilter) return false;
                        if (this.mediaReqCompFilter !== 'all' && r.completenessStatus !== this.mediaReqCompFilter) return false;
                        if (q && !(r.code.toLowerCase().includes(q) || r.title.toLowerCase().includes(q) || r.requesterName.toLowerCase().includes(q) || r.departmentName.toLowerCase().includes(q))) return false;
                        return true;
                    });
                },

                get filteredMediaServices() {
                    return this.mediaServices.filter(s => this.mediaTypeCategoryFilter === 'all' || s.type === this.mediaTypeCategoryFilter);
                },

                get mediaCcAssigneeOptions() {
                    const set = new Set();
                    if (this.ccTeam?.managerName && this.ccTeam.managerName !== 'ผู้จัดการฝ่าย CC') {
                        set.add(this.ccTeam.managerName);
                    }
                    (this.ccTeam?.staffNames || []).forEach(n => { if (n) set.add(n); });
                    if (this.mediaReviewTarget?.assignedStaffName) {
                        set.add(this.mediaReviewTarget.assignedStaffName);
                    }
                    return Array.from(set);
                },

                get filteredRbacLogs() {
                    const logs = this.rbac?.logs || [];
                    const q = (this.rbacLogSearch || '').trim().toLowerCase();
                    return logs.filter(l => {
                        if (this.rbacLogActionFilter !== 'all' && l.action !== this.rbacLogActionFilter) return false;
                        if (q && !(
                            (l.targetLabel || '').toLowerCase().includes(q) ||
                            (l.actorName || '').toLowerCase().includes(q) ||
                            (l.newValue || '').toLowerCase().includes(q) ||
                            (l.oldValue || '').toLowerCase().includes(q)
                        )) return false;
                        return true;
                    });
                },

                get myEstockReqTotalPages() {
                    return Math.max(1, Math.ceil((this.filteredMyRequests || []).length / this.myEstockReqPerPage));
                },

                get paginatedMyRequests() {
                    const list = this.filteredMyRequests || [];
                    if (this.myEstockReqPage > this.myEstockReqTotalPages) {
                        this.myEstockReqPage = this.myEstockReqTotalPages;
                    }
                    const start = (this.myEstockReqPage - 1) * this.myEstockReqPerPage;
                    return list.slice(start, start + this.myEstockReqPerPage);
                },

                get stockLogTotalPages() {
                    return Math.max(1, Math.ceil((this.filteredStockLogs || []).length / this.stockLogPerPage));
                },

                get paginatedStockLogs() {
                    const list = this.filteredStockLogs || [];
                    if (this.stockLogPage > this.stockLogTotalPages) {
                        this.stockLogPage = this.stockLogTotalPages;
                    }
                    const start = (this.stockLogPage - 1) * this.stockLogPerPage;
                    return list.slice(start, start + this.stockLogPerPage);
                },

                get adminEstockReqTotalPages() {
                    return Math.max(1, Math.ceil((this.adminFilteredRequests || []).length / this.adminEstockReqPerPage));
                },

                get paginatedAdminEstockRequests() {
                    const list = this.adminFilteredRequests || [];
                    if (this.adminEstockReqPage > this.adminEstockReqTotalPages) {
                        this.adminEstockReqPage = this.adminEstockReqTotalPages;
                    }
                    const start = (this.adminEstockReqPage - 1) * this.adminEstockReqPerPage;
                    return list.slice(start, start + this.adminEstockReqPerPage);
                },

                get adminMediaReqTotalPages() {
                    return Math.max(1, Math.ceil((this.filteredAdminMediaRequests || []).length / this.adminMediaReqPerPage));
                },

                get paginatedAdminMediaRequests() {
                    const list = this.filteredAdminMediaRequests || [];
                    if (this.adminMediaReqPage > this.adminMediaReqTotalPages) {
                        this.adminMediaReqPage = this.adminMediaReqTotalPages;
                    }
                    const start = (this.adminMediaReqPage - 1) * this.adminMediaReqPerPage;
                    return list.slice(start, start + this.adminMediaReqPerPage);
                },

                get rbacAssignTotalPages() {
                    return Math.max(1, Math.ceil((this.rbac.assignments || []).length / this.rbacAssignPerPage));
                },

                get paginatedRbacAssignments() {
                    const list = this.rbac.assignments || [];
                    if (this.rbacAssignPage > this.rbacAssignTotalPages) {
                        this.rbacAssignPage = this.rbacAssignTotalPages;
                    }
                    const start = (this.rbacAssignPage - 1) * this.rbacAssignPerPage;
                    return list.slice(start, start + this.rbacAssignPerPage);
                },

                get rbacLogTotalPages() {
                    return Math.max(1, Math.ceil(this.filteredRbacLogs.length / this.rbacLogPerPage));
                },

                get paginatedRbacLogs() {
                    const safePage = Math.min(this.rbacLogPage, this.rbacLogTotalPages);
                    const start = (safePage - 1) * this.rbacLogPerPage;
                    return this.filteredRbacLogs.slice(start, start + this.rbacLogPerPage);
                },

                formatThaiDateOnly(iso) {
                    if (!iso) return '—';
                    const p = String(iso).slice(0, 10).split('-');
                    if (p.length !== 3) return iso;
                    const months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                    return `${parseInt(p[2], 10)} ${months[parseInt(p[1], 10) - 1]} ${parseInt(p[0], 10) + 543}`;
                },

                async loadMediaAdminState() {
                    try {
                        const res = await fetch('/media/api/state', { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const d = await res.json();
                            this.mediaRequests = d.requests || [];
                            this.mediaServices = d.services || [];
                        }
                    } catch (e) {
                        console.error(e);
                    }
                },

                mediaUnreadCommentCount(mr) {
                    const me = (this.authUser?.full_name || '').trim();
                    const list = mr?.comments || [];
                    if (!me || list.length === 0) return 0;
                    let count = 0;
                    for (let i = list.length - 1; i >= 0; i--) {
                        if ((list[i].authorName || '').trim() === me) break;
                        count++;
                    }
                    return count;
                },

                canAdminApproveNextMediaStep(mr) {
                    if (!mr || !this.authUser) return false;
                    const step = Number(mr.approvalStep || 1);
                    if (step >= 3 || ['เสร็จสิ้น', 'ยกเลิก'].includes(mr.status)) return false;
                    const slug = this.rbac?.current?.roleSlug || 'guest';
                    if (['super_admin', 'system_admin'].includes(slug)) return true;
                    const myName = (this.authUser.full_name || '').trim();
                    const myDept = (this.authUser.dept_name || '').trim();
                    if (step === 1) {
                        return (myName !== '' && (mr.headApproverName || '').trim() === myName)
                            || (slug === 'dept_head' && myDept !== '' && (mr.departmentName || '').trim() === myDept);
                    }
                    if (step === 2) {
                        return slug === 'manager_cc';
                    }
                    return false;
                },

                getPersonInitials(name) {
                    const s = (name || '').trim();
                    if (!s) return 'CC';
                    const parts = s.split(/\s+/);
                    return parts.length >= 2 ? (parts[0].slice(0, 1) + parts[1].slice(0, 1)) : s.slice(0, 2);
                },

                openMediaReviewModal(mr) {
                    this.mediaReviewTarget = mr;
                    this.mediaAdminHasSigned = false;
                    this.mediaReviewFiles = [];
                    this.mediaReviewSavedNotice = '';
                    const comp = ['complete', 'need_info', 'incomplete'].includes(mr.completenessStatus) ? mr.completenessStatus : 'complete';
                    this.mediaReviewForm = {
                        completeness_status: comp,
                        status: mr.status || 'รอยืนยันข้อมูล',
                        assigned_staff_name: this.authUser?.full_name || mr.assignedStaffName || '',
                        approve_next_step: false,
                        add_revision: false,
                        comment_message: '',
                    };
                    this.syncMediaStatusFromCompleteness();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                closeMediaReview() {
                    this.mediaReviewTarget = null;
                    this.mediaReviewSavedNotice = '';
                    this.mediaReviewFiles = [];
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                syncMediaStatusFromCompleteness() {
                    const c = this.mediaReviewForm.completeness_status;
                    if (c === 'need_info') {
                        this.mediaReviewForm.status = 'ข้อมูลไม่ครบ';
                    } else if (c === 'incomplete') {
                        this.mediaReviewForm.status = 'ยกเลิก';
                    } else if (c === 'complete') {
                        if (!['ข้อมูลครบ พร้อมดำเนินงาน', 'กำลังดำเนินงาน', 'เสร็จสิ้น'].includes(this.mediaReviewForm.status)) {
                            this.mediaReviewForm.status = 'ข้อมูลครบ พร้อมดำเนินงาน';
                        }
                    }
                },

                syncCompletenessFromMediaStatus() {
                    const s = this.mediaReviewForm.status;
                    if (s === 'ข้อมูลไม่ครบ') this.mediaReviewForm.completeness_status = 'need_info';
                    else if (s === 'ยกเลิก') this.mediaReviewForm.completeness_status = 'incomplete';
                    else if (['ข้อมูลครบ พร้อมดำเนินงาน', 'กำลังดำเนินงาน', 'เสร็จสิ้น'].includes(s)) {
                        this.mediaReviewForm.completeness_status = 'complete';
                    }
                },

                initMediaAdminSigPad() {
                    const canvas = document.getElementById('mediaAdminSigCanvas');
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width === 0) return;
                    const ratio = window.devicePixelRatio || 1;
                    canvas.width = rect.width * ratio;
                    canvas.height = rect.height * ratio;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(ratio, ratio);
                    ctx.lineWidth = 2.2;
                    ctx.lineCap = 'round';
                    ctx.strokeStyle = '#072457';
                    this.mediaAdminSigCtx = ctx;
                    this.mediaAdminHasSigned = false;

                    if (canvas.dataset.bound) return;
                    canvas.dataset.bound = '1';
                    let drawing = false;
                    const pos = (ev) => {
                        const r = canvas.getBoundingClientRect();
                        const pt = ev.touches ? ev.touches[0] : ev;
                        return { x: pt.clientX - r.left, y: pt.clientY - r.top };
                    };
                    const start = (ev) => { ev.preventDefault(); drawing = true; const p = pos(ev); this.mediaAdminSigCtx.beginPath(); this.mediaAdminSigCtx.moveTo(p.x, p.y); };
                    const move = (ev) => { if (!drawing) return; ev.preventDefault(); const p = pos(ev); this.mediaAdminSigCtx.lineTo(p.x, p.y); this.mediaAdminSigCtx.stroke(); this.mediaAdminHasSigned = true; };
                    const end = () => { drawing = false; };
                    canvas.addEventListener('mousedown', start);
                    canvas.addEventListener('mousemove', move);
                    window.addEventListener('mouseup', end);
                    canvas.addEventListener('touchstart', start, { passive: false });
                    canvas.addEventListener('touchmove', move, { passive: false });
                    window.addEventListener('touchend', end);
                },

                clearMediaAdminSigPad() {
                    const canvas = document.getElementById('mediaAdminSigCanvas');
                    if (!canvas || !this.mediaAdminSigCtx) return;
                    this.mediaAdminSigCtx.clearRect(0, 0, canvas.width, canvas.height);
                    this.mediaAdminHasSigned = false;
                },

                async submitMediaReview() {
                    if (!this.mediaReviewTarget || this.isSavingMediaReview) return;
                    this.isSavingMediaReview = true;
                    this.mediaReviewSavedNotice = '';
                    const fd = new FormData();
                    fd.append('completeness_status', this.mediaReviewForm.completeness_status || '');
                    fd.append('status', this.mediaReviewForm.status || '');
                    fd.append('assigned_staff_name', this.mediaReviewForm.assigned_staff_name || '');
                    fd.append('approve_next_step', this.mediaReviewForm.approve_next_step ? '1' : '0');
                    fd.append('add_revision', this.mediaReviewForm.add_revision ? '1' : '0');
                    fd.append('comment_message', this.mediaReviewForm.comment_message || '');
                    if (this.mediaReviewForm.approve_next_step && this.mediaAdminHasSigned) {
                        const canvas = document.getElementById('mediaAdminSigCanvas');
                        if (canvas) fd.append('signature', canvas.toDataURL('image/png'));
                    }
                    (this.mediaReviewFiles || []).forEach(f => fd.append('files[]', f));
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        const res = await fetch(`/media/api/requests/${this.mediaReviewTarget.id}/review`, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: fd,
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            alert(data.message || 'ไม่สามารถบันทึกได้');
                            return;
                        }
                        const idx = this.mediaRequests.findIndex(r => r.id === data.request.id);
                        if (idx >= 0) this.mediaRequests.splice(idx, 1, data.request);
                        this.mediaReviewTarget = data.request;
                        this.mediaReviewFiles = [];
                        this.mediaAdminHasSigned = false;
                        this.mediaReviewForm.comment_message = '';
                        this.mediaReviewForm.approve_next_step = false;
                        this.mediaReviewForm.add_revision = false;
                        const comp = ['complete', 'need_info', 'incomplete'].includes(data.request.completenessStatus) ? data.request.completenessStatus : 'complete';
                        this.mediaReviewForm.completeness_status = comp;
                        this.mediaReviewForm.status = data.request.status;
                        this.syncMediaStatusFromCompleteness();
                        this.mediaReviewSavedNotice = 'บันทึกข้อมูลและอัปเดตไทม์ไลน์เรียบร้อยแล้ว';
                        setTimeout(() => { this.mediaReviewSavedNotice = ''; }, 4000);
                    } catch (e) {
                        alert('เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์');
                    } finally {
                        this.isSavingMediaReview = false;
                    }
                },

                openMediaServiceModal(svc = null) {
                    if (svc) {
                        this.mediaServiceForm = {
                            id: svc.id,
                            media_type: svc.type,
                            subtype: svc.subtype,
                            description: svc.desc || '',
                            sla_days: svc.slaDays,
                            revision_days: svc.revisionDays || 0,
                            is_active: !!svc.isActive,
                        };
                    } else {
                        this.mediaServiceForm = { id: null, media_type: 'graphic', subtype: '', description: '', sla_days: 7, revision_days: 3, is_active: true };
                    }
                    this.showMediaServiceModal = true;
                },

                async saveMediaService() {
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        const isEdit = !!this.mediaServiceForm.id;
                        const url = isEdit ? `/media/api/services/${this.mediaServiceForm.id}` : '/media/api/services';
                        const res = await fetch(url, {
                            method: isEdit ? 'PUT' : 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: JSON.stringify(this.mediaServiceForm),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            alert(data.message || 'ไม่สามารถบันทึกประเภทสื่อได้');
                            return;
                        }
                        this.showMediaServiceModal = false;
                        await this.loadMediaAdminState();
                    } catch (e) {
                        alert('เกิดข้อผิดพลาดในการบันทึกประเภทสื่อ');
                    }
                },

                async deleteMediaService(svc) {
                    if (!confirm(`ยืนยันการลบประเภทสื่อ "${svc.subtype}" ?`)) return;
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        const res = await fetch(`/media/api/services/${svc.id}`, {
                            method: 'DELETE',
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        });
                        if (res.ok) {
                            await this.loadMediaAdminState();
                        }
                    } catch (e) {
                        alert('ไม่สามารถลบประเภทสื่อได้');
                    }
                },

                get canAccessManagement() {
                    return this.can('manage_stock') || this.can('view_budget') || this.can('export_report') || this.can('manage_permissions') || this.can('view_all_requests');
                },

                openManagementWorkspace() {
                    if (!this.isManagementMode) {
                        this.switchMode('admin_requests');
                    }
                },

                get adminFilteredRequests() {
                    const q = (this.adminReqSearch || '').trim().toLowerCase();
                    return this.requests.filter(r => {
                        const matchDept = this.adminReqDeptFilter === 'all' || r.dept === this.adminReqDeptFilter;
                        const matchStatus = this.adminReqStatusFilter === 'all'
                            || (this.adminReqStatusFilter === 'pending' && (r.approvalStep || 1) < 4)
                            || r.status === this.adminReqStatusFilter;
                        const matchType = this.adminReqTypeFilter === 'all'
                            || (this.adminReqTypeFilter === 'retroactive' && r.isRetroactive)
                            || (this.adminReqTypeFilter === 'normal' && !r.isRetroactive);
                        const reqDate = String(r.timestamps?.requestedAt || '').substring(0, 10);
                        const matchFrom = !this.adminReqDateFrom || !reqDate || reqDate >= this.adminReqDateFrom;
                        const matchTo = !this.adminReqDateTo || !reqDate || reqDate <= this.adminReqDateTo;
                        const matchQ = !q
                            || (r.code || '').toLowerCase().includes(q)
                            || (r.dept || '').toLowerCase().includes(q)
                            || (r.requesterName || '').toLowerCase().includes(q)
                            || (r.itemsSummary || '').toLowerCase().includes(q)
                            || (r.reason || '').toLowerCase().includes(q);
                        return matchDept && matchStatus && matchType && matchFrom && matchTo && matchQ;
                    });
                },

                can(permission) {
                    const perms = this.rbac?.current?.permissions || [];
                    return perms.includes(permission);
                },

                canSignStep(stepNum) {
                    return this.can('sign_step' + stepNum);
                },

                get rbacFilteredEmployees() {
                    const q = (this.rbacEmpSearch || '').trim().toLowerCase();
                    if (!q) return this.employees.slice(0, 60);
                    return this.employees.filter(e =>
                        e.fullName.toLowerCase().includes(q) ||
                        e.deptName.toLowerCase().includes(q)
                    ).slice(0, 60);
                },

                selectAssignmentForEdit(a) {
                    if (!a) return;
                    this.selectedRbacAssignmentId = a.id;
                    this.rbacForm.targetType = a.targetType || 'employee';
                    this.rbacForm.roleId = a.roleId || '';
                    this.rbacEmpDropdownOpen = false;

                    if (a.targetType === 'employee') {
                        let matchedId = a.targetId ? String(a.targetId) : '';
                        let matchedLabel = a.targetLabel || '';
                        if (!matchedId) {
                            const emp = (this.employees || []).find(e => (e.fullName || '').trim() === matchedLabel.trim());
                            if (emp) {
                                matchedId = String(emp.id);
                                matchedLabel = emp.fullName;
                            }
                        }
                        this.rbacForm.targetKey = matchedId;
                        this.rbacEmpSearch = matchedLabel;
                    } else {
                        let matchedId = a.targetId ? String(a.targetId) : '';
                        if (!matchedId) {
                            const dept = (this.departments || []).find(d => (d.name || '').trim() === (a.targetLabel || '').trim());
                            if (dept) matchedId = String(dept.id);
                        }
                        this.rbacForm.targetKey = matchedId;
                        this.rbacEmpSearch = '';
                    }

                    if (this.rbac.mySignature) {
                        this.rbacSigMode = 'saved';
                    } else if (this.rbacSigMode === 'draw') {
                        this.$nextTick(() => this.initRbacSigPad());
                    }
                },

                initRbacSigPad() {
                    const canvas = document.getElementById('rbacAssignSigCanvas');
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width === 0) return;
                    const ratio = window.devicePixelRatio || 1;
                    canvas.width = rect.width * ratio;
                    canvas.height = rect.height * ratio;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(ratio, ratio);
                    ctx.lineWidth = 2.2;
                    ctx.lineCap = 'round';
                    ctx.strokeStyle = '#072457';
                    this.rbacSigCtx = ctx;
                    this.rbacSigHasDrawn = false;

                    if (canvas.dataset.bound) return;
                    canvas.dataset.bound = '1';
                    let drawing = false;
                    const pos = (ev) => {
                        const r = canvas.getBoundingClientRect();
                        const pt = ev.touches ? ev.touches[0] : ev;
                        return { x: pt.clientX - r.left, y: pt.clientY - r.top };
                    };
                    const start = (ev) => { ev.preventDefault(); drawing = true; const p = pos(ev); this.rbacSigCtx.beginPath(); this.rbacSigCtx.moveTo(p.x, p.y); };
                    const move = (ev) => { if (!drawing) return; ev.preventDefault(); const p = pos(ev); this.rbacSigCtx.lineTo(p.x, p.y); this.rbacSigCtx.stroke(); this.rbacSigHasDrawn = true; };
                    const end = () => { drawing = false; };
                    canvas.addEventListener('mousedown', start);
                    canvas.addEventListener('mousemove', move);
                    window.addEventListener('mouseup', end);
                    canvas.addEventListener('touchstart', start, { passive: false });
                    canvas.addEventListener('touchmove', move, { passive: false });
                    window.addEventListener('touchend', end);
                },

                clearRbacSigPad() {
                    const canvas = document.getElementById('rbacAssignSigCanvas');
                    if (!canvas || !this.rbacSigCtx) return;
                    this.rbacSigCtx.clearRect(0, 0, canvas.width, canvas.height);
                    this.rbacSigHasDrawn = false;
                },

                /**
                 * Client-side signature validation + EXIF/Metadata sanitization (100% local, no external API).
                 * Rejects colorful icons/photos, blank images, or solid non-signature images,
                 * and returns a clean re-encoded PNG DataURL + Blob with all metadata stripped.
                 */
                validateAndSanitizeSignatureFile(file) {
                    return new Promise((resolve, reject) => {
                        if (!file) {
                            reject(new Error('ไม่พบไฟล์ที่เลือก'));
                            return;
                        }
                        const allowed = ['image/png', 'image/jpeg', 'image/webp'];
                        if (!allowed.includes(file.type)) {
                            reject(new Error('รองรับเฉพาะไฟล์รูปภาพ PNG, JPG หรือ WebP เท่านั้น'));
                            return;
                        }
                        if (file.size > 2 * 1024 * 1024) {
                            reject(new Error('ขนาดไฟล์ลายเซ็นต้องไม่เกิน 2MB'));
                            return;
                        }

                        const objectUrl = URL.createObjectURL(file);
                        const img = new Image();
                        img.onload = () => {
                            try {
                                URL.revokeObjectURL(objectUrl);
                                if (img.width < 40 || img.height < 20) {
                                    reject(new Error('ขนาดรูปภาพเล็กเกินไป ไม่สามารถใช้เป็นลายเซ็นได้'));
                                    return;
                                }

                                // Scale down to clean signature bounds & strip all EXIF/metadata via canvas re-encode
                                const maxW = 600, maxH = 260;
                                const scale = Math.min(1, maxW / img.width, maxH / img.height);
                                const w = Math.max(1, Math.round(img.width * scale));
                                const h = Math.max(1, Math.round(img.height * scale));

                                const canvas = document.createElement('canvas');
                                canvas.width = w;
                                canvas.height = h;
                                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                                ctx.clearRect(0, 0, w, h);
                                ctx.drawImage(img, 0, 0, w, h);

                                const { data } = ctx.getImageData(0, 0, w, h);
                                const totalPixels = w * h;
                                let inkPixels = 0;
                                let colorfulInkPixels = 0;

                                for (let i = 0; i < data.length; i += 4) {
                                    const r = data[i], g = data[i + 1], b = data[i + 2], a = data[i + 3];
                                    if (a < 30) continue; // transparent background

                                    const max = Math.max(r, g, b);
                                    const min = Math.min(r, g, b);
                                    const delta = max - min;
                                    const sat = max === 0 ? 0 : delta / max;
                                    const lum = (0.299 * r + 0.587 * g + 0.114 * b);

                                    // Near-white low-saturation pixel = paper background
                                    if (lum > 232 && sat < 0.15) continue;

                                    inkPixels++;

                                    // Compute Hue (0..360) to allow blue/navy pen ink (190..260 deg)
                                    let hue = 0;
                                    if (delta > 0) {
                                        if (max === r) hue = 60 * (((g - b) / delta) % 6);
                                        else if (max === g) hue = 60 * (((b - r) / delta) + 2);
                                        else hue = 60 * (((r - g) / delta) + 4);
                                        if (hue < 0) hue += 360;
                                    }
                                    const isBluePenInk = (hue >= 190 && hue <= 260);
                                    if (sat > 0.35 && !isBluePenInk) {
                                        colorfulInkPixels++;
                                    }
                                }

                                const inkRatio = inkPixels / totalPixels;
                                const colorfulRatio = inkPixels > 0 ? (colorfulInkPixels / inkPixels) : 0;

                                if (inkRatio < 0.004) {
                                    reject(new Error('ไม่พบเส้นลายเซ็นในรูปภาพ (ภาพว่างเปล่าหรือจางเกินไป)'));
                                    return;
                                }
                                if (inkRatio > 0.45) {
                                    reject(new Error('รูปภาพมีพื้นที่ทึบมากเกินไป ไม่ใช่ลักษณะของลายเซ็นบนพื้นขาวหรือพื้นโปร่งใส'));
                                    return;
                                }
                                if (colorfulRatio > 0.18) {
                                    reject(new Error('ตรวจพบสีสันหลากหลายในรูปภาพ (เช่น ไอคอนหรือรูปถ่าย) กรุณาใช้รูปลายเซ็นโทนสีดำหรือน้ำเงินบนพื้นขาว/โปร่งใส'));
                                    return;
                                }

                                const cleanDataUrl = canvas.toDataURL('image/png');
                                canvas.toBlob((blob) => {
                                    const cleanFile = blob
                                        ? new File([blob], 'signature.png', { type: 'image/png' })
                                        : file;
                                    resolve({ dataUrl: cleanDataUrl, file: cleanFile });
                                }, 'image/png');
                            } catch (err) {
                                reject(new Error('ไม่สามารถตรวจสอบไฟล์รูปภาพนี้ได้ กรุณาลองไฟล์อื่น'));
                            }
                        };
                        img.onerror = () => {
                            URL.revokeObjectURL(objectUrl);
                            reject(new Error('ไฟล์รูปภาพเสียหายหรือไม่รองรับ'));
                        };
                        img.src = objectUrl;
                    });
                },

                async handleRbacSigFile(e) {
                    const file = (e.target.files || [])[0];
                    if (!file) return;
                    e.target.value = '';
                    try {
                        const result = await this.validateAndSanitizeSignatureFile(file);
                        if (this.rbacSigFilePreview && this.rbacSigFilePreview.startsWith('blob:')) {
                            URL.revokeObjectURL(this.rbacSigFilePreview);
                        }
                        this.rbacSigFile = result.file;
                        this.rbacSigFilePreview = result.dataUrl;
                    } catch (err) {
                        this.showToast(err.message, 'error');
                    }
                },

                clearRbacSigFile() {
                    if (this.rbacSigFilePreview) URL.revokeObjectURL(this.rbacSigFilePreview);
                    this.rbacSigFile = null;
                    this.rbacSigFilePreview = '';
                },

                async saveRoleAssignment() {
                    if (!this.rbacForm.targetKey || !this.rbacForm.roleId) {
                        alert('กรุณาเลือกพนักงาน/แผนก และบทบาทให้ครบถ้วน');
                        return;
                    }
                    if (this.rbacSigMode === 'upload' && !this.rbacSigFile) {
                        alert('กรุณาเลือกไฟล์รูปลายเซ็นก่อนบันทึก');
                        return;
                    }
                    if (this.rbacSigMode === 'draw' && !this.rbacSigHasDrawn) {
                        alert('กรุณาวาดลายเซ็นผู้กำหนดสิทธิ์ก่อนบันทึก');
                        return;
                    }
                    if (this.rbacSigMode === 'saved' && !this.rbac.mySignature) {
                        alert('ยังไม่มีลายเซ็นที่บันทึกไว้ กรุณาอัปโหลดไฟล์หรือวาดลายเซ็นใหม่');
                        return;
                    }

                    let label = this.rbacForm.targetKey;
                    if (this.rbacForm.targetType === 'employee') {
                        const emp = this.employees.find(e => String(e.id) === String(this.rbacForm.targetKey));
                        if (emp) label = emp.fullName;
                    } else {
                        const dept = this.departments.find(d => String(d.id) === String(this.rbacForm.targetKey));
                        if (dept) label = dept.name;
                    }

                    const fd = new FormData();
                    fd.append('targetType', this.rbacForm.targetType);
                    fd.append('targetKey', String(this.rbacForm.targetKey));
                    fd.append('targetLabel', label);
                    fd.append('roleId', String(Number(this.rbacForm.roleId)));
                    fd.append('signatureMode', this.rbacSigMode);
                    if (this.rbacSigMode === 'upload' && this.rbacSigFile) {
                        fd.append('signatureFile', this.rbacSigFile);
                    } else if (this.rbacSigMode === 'draw') {
                        const canvas = document.getElementById('rbacAssignSigCanvas');
                        if (canvas) fd.append('signatureData', canvas.toDataURL('image/png'));
                    }

                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        const resp = await fetch('/estock/api/rbac/assignments', {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: fd,
                        });
                        const res = await resp.json();
                        if (!resp.ok) {
                            alert(res.message || 'ไม่สามารถบันทึกการกำหนดสิทธิ์ได้');
                            return;
                        }
                        this.applyState(res.state);
                        this.rbacForm.targetKey = '';
                        this.rbacEmpSearch = '';
                        this.clearRbacSigFile();
                        this.clearRbacSigPad();
                        if (this.rbac.mySignature) this.rbacSigMode = 'saved';
                        alert(res.message);
                    } catch (err) {
                        alert(err.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์');
                    }
                },

                async deleteRoleAssignment(assignment) {
                    if (!confirm(`ยืนยันการยกเลิกสิทธิ์ของ "${assignment.targetLabel}"?`)) return;
                    try {
                        const res = await this.apiRequest(`/rbac/assignments/${assignment.id}`, 'DELETE');
                        this.applyState(res.state);
                    } catch (err) {
                        alert(err.message);
                    }
                },

                showToast(message, type = 'success') {
                    if (this.toastTimer) clearTimeout(this.toastTimer);
                    this.toast = { show: true, type, message };
                    this.toastTimer = setTimeout(() => { this.toast.show = false; }, 4000);
                },

                startEditRoleMatrix() {
                    const draft = {};
                    (this.rbac.roles || []).forEach(r => {
                        draft[r.id] = Array.isArray(r.permissions) ? [...r.permissions] : [];
                    });
                    this.roleMatrixDraft = draft;
                    this.isEditingRoleMatrix = true;
                },

                cancelEditRoleMatrix() {
                    this.isEditingRoleMatrix = false;
                    this.roleMatrixDraft = {};
                },

                isRoleMatrixPermChecked(role, permKey) {
                    if (this.isEditingRoleMatrix && Array.isArray(this.roleMatrixDraft[role.id])) {
                        return this.roleMatrixDraft[role.id].includes(permKey);
                    }
                    return (role.permissions || []).includes(permKey);
                },

                toggleRoleMatrixDraft(role, permKey) {
                    if (!this.isEditingRoleMatrix || role.slug === 'super_admin') return;
                    const current = Array.isArray(this.roleMatrixDraft[role.id])
                        ? [...this.roleMatrixDraft[role.id]]
                        : (Array.isArray(role.permissions) ? [...role.permissions] : []);
                    this.roleMatrixDraft[role.id] = current.includes(permKey)
                        ? current.filter(p => p !== permKey)
                        : [...current, permKey];
                },

                async saveRoleMatrixChanges() {
                    if (this.isSavingRoleMatrix) return;
                    this.isSavingRoleMatrix = true;
                    try {
                        let changedCount = 0;
                        let latestState = null;
                        for (const role of (this.rbac.roles || [])) {
                            if (role.slug === 'super_admin') continue;
                            const orig = [...(role.permissions || [])].sort().join(',');
                            const nextArr = Array.isArray(this.roleMatrixDraft[role.id]) ? this.roleMatrixDraft[role.id] : (role.permissions || []);
                            const nextStr = [...nextArr].sort().join(',');
                            if (orig !== nextStr) {
                                const res = await this.apiRequest(`/rbac/roles/${role.id}`, 'PUT', {
                                    permissions: nextArr
                                });
                                latestState = res.state;
                                changedCount++;
                            }
                        }
                        if (latestState) {
                            this.applyState(latestState);
                        }
                        this.isEditingRoleMatrix = false;
                        this.roleMatrixDraft = {};
                        this.showToast(
                            changedCount > 0 ? `บันทึกการแก้ไขสิทธิ์บทบาท (${changedCount} บทบาท) เรียบร้อยแล้ว` : 'ไม่มีการเปลี่ยนแปลงสิทธิ์บทบาท',
                            'success'
                        );
                    } catch (err) {
                        this.showToast(err.message || 'ไม่สามารถบันทึกสิทธิ์บทบาทได้', 'error');
                        await this.loadState();
                    } finally {
                        this.isSavingRoleMatrix = false;
                    }
                },

                // Report Builder & Exporter Helpers (Memo ข้อ 8)
                get currentAvailableFields() {
                    return this.reportFieldCatalogs[this.reportType] || [];
                },

                get currentSelectedFields() {
                    return this.reportSelectedFields[this.reportType] || [];
                },

                isReportFieldSelected(key) {
                    return this.currentSelectedFields.includes(key);
                },

                toggleReportField(key) {
                    const list = this.reportSelectedFields[this.reportType] || [];
                    if (list.includes(key)) {
                        if (list.length <= 1) return; // Must keep at least 1 field
                        this.reportSelectedFields[this.reportType] = list.filter(k => k !== key);
                    } else {
                        const ordered = this.currentAvailableFields.map(f => f.key).filter(k => list.includes(k) || k === key);
                        this.reportSelectedFields[this.reportType] = ordered;
                    }
                },

                selectAllReportFields() {
                    this.reportSelectedFields[this.reportType] = this.currentAvailableFields.map(f => f.key);
                },

                resetDefaultReportFields() {
                    const defaults = {
                        requests: ['code', 'requestedAt', 'dept', 'requesterName', 'itemsSummary', 'status', 'approverName', 'approvedAt', 'totalCost'],
                        inventory: ['code', 'name', 'category', 'stock', 'unit', 'unitCost', 'totalValue', 'expiryDate'],
                        logs: ['timestamp', 'itemName', 'typeLabel', 'qtySigned', 'unit', 'balance', 'note', 'recordedBy']
                    };
                    this.reportSelectedFields[this.reportType] = [...(defaults[this.reportType] || [])];
                },

                applyDatePreset(preset) {
                    const now = new Date();
                    const yr = now.getFullYear();
                    const pad = n => String(n).padStart(2, '0');
                    if (preset === 'all') {
                        this.reportDateFrom = '';
                        this.reportDateTo = '';
                    } else if (preset === 'this_month') {
                        const mo = now.getMonth() + 1;
                        const lastDay = new Date(yr, mo, 0).getDate();
                        this.reportDateFrom = `${yr}-${pad(mo)}-01`;
                        this.reportDateTo = `${yr}-${pad(mo)}-${pad(lastDay)}`;
                    } else if (preset === 'q4') {
                        this.reportDateFrom = `${yr}-10-01`;
                        this.reportDateTo = `${yr}-12-31`;
                    } else if (preset === 'this_year') {
                        this.reportDateFrom = `${yr}-01-01`;
                        this.reportDateTo = `${yr}-12-31`;
                    }
                },

                get autoReportFilename() {
                    const prefixes = {
                        requests: 'รายงานเบิกวัสดุ',
                        inventory: 'รายงานวัสดุ',
                        logs: 'รายงานความเคลื่อนไหววัสดุ'
                    };
                    const prefix = prefixes[this.reportType] || 'รายงานวัสดุ';
                    const months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                    const parseMY = (d) => {
                        const m = String(d || '').match(/^(\d{4})-(\d{2})/);
                        if (!m) return null;
                        return { mo: months[Number(m[2]) - 1] || m[2], yr: String(Number(m[1]) + 543).slice(-2) };
                    };
                    const f = parseMY(this.reportDateFrom);
                    const t = parseMY(this.reportDateTo);
                    if (f && t) {
                        if (f.yr === t.yr) {
                            return f.mo === t.mo ? `${prefix}_${f.mo}${f.yr}` : `${prefix}_${f.mo}-${t.mo}${t.yr}`;
                        }
                        return `${prefix}_${f.mo}${f.yr}-${t.mo}${t.yr}`;
                    }
                    if (f) return `${prefix}_ตั้งแต่_${f.mo}${f.yr}`;
                    if (t) return `${prefix}_ถึง_${t.mo}${t.yr}`;
                    const now = new Date();
                    return `${prefix}_${months[now.getMonth()]}${String(now.getFullYear() + 543).slice(-2)}`;
                },

                get reportPreviewColumns() {
                    const selected = this.currentSelectedFields;
                    return this.currentAvailableFields.filter(f => selected.includes(f.key));
                },

                get reportPreviewRows() {
                    const fFrom = this.reportDateFrom;
                    const fTo = this.reportDateTo;

                    if (this.reportType === 'requests') {
                        const actMap = {};
                        (this.budgetSummary.byActivity || []).forEach(a => { actMap[a.id] = a; });
                        return this.requests.filter(r => {
                            const d = String(r.timestamps?.requestedAt || '').substring(0, 10);
                            if (fFrom && d && d < fFrom) return false;
                            if (fTo && d && d > fTo) return false;
                            if (this.reportDeptFilter !== 'all' && r.dept !== this.reportDeptFilter) return false;
                            if (this.reportStatusFilter === 'approved' && (r.approvalStep || 1) < 4) return false;
                            if (this.reportStatusFilter === 'pending' && (r.approvalStep || 1) >= 4) return false;
                            return true;
                        }).map(r => {
                            const act = actMap[r.id] || {};
                            return {
                                code: r.code,
                                requestedAt: this.formatThaiDateTime(r.timestamps?.requestedAt),
                                neededDate: this.formatThaiDateTime(r.neededDate),
                                dept: r.dept,
                                requesterName: r.requesterName,
                                itemsSummary: r.itemsSummary,
                                reason: r.reason,
                                status: r.status,
                                approverName: act.approverName ? `${act.approverName} (${act.approverRole})` : 'รออนุมัติ',
                                approvedAt: act.approvedAt ? this.formatThaiDateTime(act.approvedAt) : '—',
                                isRetroactiveLabel: r.isRetroactive ? ('เบิกย้อนหลัง (ใช้จริง ' + this.formatThaiDateTime(r.actualUsedDate || r.neededDate) + ')') : 'เบิกปกติ',
                                returnStatus: r.returnStatus || 'ไม่ต้องคืน',
                                totalCost: this.formatBaht(r.totalCost)
                            };
                        });
                    }

                    if (this.reportType === 'inventory') {
                        return this.inventory.filter(i => {
                            const d = String(i.addedAt || '').substring(0, 10);
                            if (fFrom && d && d < fFrom) return false;
                            if (fTo && d && d > fTo) return false;
                            if (this.reportCategoryFilter !== 'all' && i.category !== this.reportCategoryFilter) return false;
                            return true;
                        }).map(i => ({
                            code: i.code,
                            name: i.name,
                            category: i.category,
                            stock: Number(i.stock || 0).toLocaleString(),
                            unit: i.unit,
                            unitCost: this.formatBaht(i.unitCost),
                            totalValue: this.formatBaht((i.stock || 0) * (i.unitCost || 0)),
                            expiryDate: i.expiryDate ? (i.isExpired ? 'หมดอายุ (' + this.formatThaiDateTime(i.expiryDate) + ')' : this.formatThaiDateTime(i.expiryDate)) : 'ไม่มีวันหมดอายุ',
                            addedAt: this.formatThaiDateTime(i.addedAt)
                        }));
                    }

                    return this.stockLogs.filter(l => {
                        const d = String(l.timestamp || '').substring(0, 10);
                        if (fFrom && d && d < fFrom) return false;
                        if (fTo && d && d > fTo) return false;
                        return true;
                    }).map(l => ({
                        timestamp: this.formatThaiDateTime(l.timestamp),
                        itemName: l.itemName,
                        typeLabel: l.type === 'IN' ? 'เพิ่มสต็อก (+)' : 'ตัดสต็อก (-)',
                        qtySigned: (l.type === 'IN' ? '+' : '-') + Number(l.qty || 0).toLocaleString(),
                        unit: l.unit,
                        balance: Number(l.balance || 0).toLocaleString(),
                        note: l.note || '—',
                        recordedBy: l.recordedBy
                    }));
                },

                buildExportUrl(format) {
                    const params = new URLSearchParams({
                        type: this.reportType,
                        format: format,
                        fields: this.currentSelectedFields.join(','),
                        dateFrom: this.reportDateFrom || '',
                        dateTo: this.reportDateTo || '',
                        dept: this.reportDeptFilter || 'all',
                        category: this.reportCategoryFilter || 'all',
                        status: this.reportStatusFilter || 'all'
                    });
                    return `http://localhost/estock/report/export?` + params.toString();
                },

                formatBaht(val) {
                    const num = Number(val) || 0;
                    return '฿' + num.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },

                get estimatedReqCost() {
                    return this.validSelectedRows.reduce((sum, r) => sum + (Number(r.qty) || 0) * (Number(r.item.unitCost) || 0), 0);
                },

                get filteredBudgetActivities() {
                    return (this.budgetSummary.byActivity || []).filter(act => {
                        const matchDept = this.budgetDeptFilter === 'all' || act.dept === this.budgetDeptFilter;
                        const matchStatus = this.budgetStatusFilter === 'all'
                            || (this.budgetStatusFilter === 'approved' && act.approvalStep >= 4)
                            || (this.budgetStatusFilter === 'pending' && act.approvalStep < 4);
                        return matchDept && matchStatus;
                    });
                },

                get filteredBudgetActivitiesTotal() {
                    return this.filteredBudgetActivities.reduce((sum, a) => sum + (Number(a.totalCost) || 0), 0);
                },

                setStockViewMode(mode) {
                    this.stockViewMode = mode;
                    localStorage.setItem('kumwell_estock_stock_view', mode);
                },

                formatThaiDateTime(val) {
                    if (!val) return '';
                    const m = String(val).trim().match(/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2})(?::(\d{2}))?)?/);
                    if (!m) return val;
                    const months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                    const yearBE = Number(m[1]) + 543;
                    const monthLabel = months[Number(m[2]) - 1] || m[2];
                    const day = Number(m[3]);
                    if (m[4] && m[5]) {
                        const sec = m[6] ? `:${m[6]}` : '';
                        return `${day} ${monthLabel} ${yearBE} ${m[4]}:${m[5]}${sec} น.`;
                    }
                    return `${day} ${monthLabel} ${yearBE}`;
                },

                // Catalog & Cart Methods
                get filteredCatalog() {
                    return this.inventory.filter(item => {
                        if (item.isPublished === false) return false;
                        const matchCat = this.catalogCategory === 'all' || item.category === this.catalogCategory;
                        const q = this.catalogSearch.trim().toLowerCase();
                        const matchSearch = !q ||
                            item.name.toLowerCase().includes(q) ||
                            item.code.toLowerCase().includes(q) ||
                            item.desc.toLowerCase().includes(q);
                        return matchCat && matchSearch;
                    });
                },

                getCartQty(itemId) {
                    const found = this.cart.find(c => String(c.itemId) === String(itemId));
                    return found ? found.qty : 0;
                },

                addToCart(item) {
                    if (item.isExpired || item.stock <= 0) return;
                    const addQty = Math.max(1, Number(this.cardQtys[item.id]) || 1);
                    const existing = this.cart.find(c => String(c.itemId) === String(item.id));
                    if (existing) {
                        existing.qty = Math.min(item.stock, existing.qty + addQty);
                    } else {
                        this.cart.push({
                            itemId: item.id,
                            name: item.name,
                            unit: item.unit,
                            qty: Math.min(item.stock, addQty)
                        });
                    }
                    this.cardQtys[item.id] = 1;
                },

                removeFromCart(itemId) {
                    this.cart = this.cart.filter(c => String(c.itemId) !== String(itemId));
                },

                proceedToFormWithCart() {
                    if (this.cart.length > 0) {
                        this.reqRows = this.cart.map((c, i) => ({
                            uid: Date.now() + i,
                            itemId: String(c.itemId),
                            qty: c.qty,
                            returnDate: ''
                        }));
                        this.cart = [];
                    }
                    this.switchMode('frontend');
                },

                get pendingRequestsCount() {
                    return this.requests.filter(r => (r.approvalStep || 1) < 4).length;
                },

                get completedRequestsCount() {
                    return this.requests.filter(r => (r.approvalStep || 1) >= 4).length;
                },

                get activeSignReq() {
                    if (!this.activeSignReqId) return null;
                    return this.requests.find(r => r.id === this.activeSignReqId) || null;
                },

                isTrackStepDone(req, idx) {
                    const step = req.approvalStep || 1;
                    if (step >= 4) return true; // All 5 statuses done
                    if (idx === 0) return true; // ส่งคำขอแล้ว always done
                    return idx < step; // step=2 -> idx 1 done; step=3 -> idx 1,2 done
                },

                isTrackStepCurrent(req, idx) {
                    const step = req.approvalStep || 1;
                    if (step >= 4) return false;
                    return idx === step; // step=1 -> idx 1 (รอหัวหน้า); step=2 -> idx 2 (หัวหน้าอนุมัติแล้ว); step=3 -> idx 3 (เตรียมของเสร็จ)
                },

                getNextActionLabel(req) {
                    const step = req.approvalStep || 1;
                    if (step === 1) return 'ลงนามขั้น 2 (หัวหน้า)';
                    if (step === 2) return 'ลงนามขั้น 3 (Admin CC)';
                    if (step === 3) return 'ลงนามขั้น 4 (ผจก. CC)';
                    return 'ดูใบอนุมัติ (4/4)';
                },

                getNextStepTitle(nextStep) {
                    if (nextStep === 2) return 'ขั้นที่ 2: หัวหน้าผู้ขอเบิกเซ็นอนุมัติ';
                    if (nextStep === 3) return 'ขั้นที่ 3: Admin ฝ่าย CC เซ็นรับทราบเพื่อจัดเตรียมของ';
                    if (nextStep === 4) return 'ขั้นที่ 4: ผู้จัดการฝ่าย CC เซ็นอนุมัติขั้นสุดท้าย';
                    return '';
                },

                getNextStepSubtitle(nextStep) {
                    if (nextStep === 2) return 'ตรวจสอบความจำเป็น ระบุหมายเหตุ และลงลายเซ็นอนุมัติ';
                    if (nextStep === 3) return 'ตรวจสอบยอดคงเหลือ จัดเตรียมพัสดุ และลงนามรับทราบ';
                    if (nextStep === 4) return 'อนุมัติขั้นสุดท้าย — ระบบจะตัดสต็อกอัตโนมัติและบันทึก Timestamp ทันที';
                    return '';
                },

                openSignModal(req) {
                    this.activeSignReqId = req.id;
                    const nextStep = (req.approvalStep || 1) + 1;
                    if (nextStep === 2) {
                        const dept = this.departments.find(d => d.name === req.dept);
                        this.signForm.signerName = (dept && dept.managerName) ? dept.managerName : ('หัวหน้า' + req.dept);
                        this.signForm.note = 'อนุมัติตามความจำเป็นของกิจกรรม';
                    } else if (nextStep === 3) {
                        const ccStaff = (this.ccTeam.staffNames || []).find(n => n !== this.ccTeam.managerName) || (this.ccTeam.staffNames || [])[0];
                        this.signForm.signerName = ccStaff || 'เจ้าหน้าที่ Admin ฝ่าย CC';
                        this.signForm.note = 'ตรวจนับและจัดเตรียมวัสดุครบถ้วนแล้ว';
                    } else if (nextStep === 4) {
                        this.signForm.signerName = this.ccTeam.managerName || 'ผู้จัดการฝ่ายสื่อสารองค์กร (CC)';
                        this.signForm.note = 'อนุมัติขั้นสุดท้ายและอนุญาตให้ตัดสต็อก';
                    } else {
                        this.signForm.signerName = '';
                        this.signForm.note = '';
                    }
                    this.approveUploadedSig = null;
                    if (this.savedUserSignature) {
                        this.approveSigMode = 'saved';
                        this.approveHasSigned = true;
                    } else {
                        this.approveSigMode = 'draw';
                        this.approveHasSigned = false;
                    }
                    this.showSignModal = true;
                    if (nextStep <= 4 && this.approveSigMode === 'draw') {
                        this.$nextTick(() => this.initApproveCanvas());
                    }
                },

                setReqSigMode(mode) {
                    this.reqSigMode = mode;
                    if (mode === 'saved') {
                        this.hasSigned = !!this.savedUserSignature;
                    } else if (mode === 'upload') {
                        this.hasSigned = !!this.reqUploadedSig;
                    } else {
                        this.hasSigned = false;
                        this.$nextTick(() => this.initSignatureCanvas());
                    }
                },

                async handleReqSigUpload(event) {
                    const file = event?.target?.files?.[0];
                    if (!file) return;
                    event.target.value = '';
                    try {
                        const result = await this.validateAndSanitizeSignatureFile(file);
                        this.reqUploadedSig = result.dataUrl;
                        this.reqSigMode = 'upload';
                        this.hasSigned = true;
                        this.showToast('ตรวจสอบลายเซ็นผ่านแล้ว และล้างข้อมูลแฝง (Metadata) เรียบร้อย', 'success');
                    } catch (err) {
                        this.showToast(err.message, 'error');
                    }
                },

                setApproveSigMode(mode) {
                    this.approveSigMode = mode;
                    if (mode === 'saved') {
                        this.approveHasSigned = !!this.savedUserSignature;
                    } else if (mode === 'upload') {
                        this.approveHasSigned = !!this.approveUploadedSig;
                    } else {
                        this.approveHasSigned = false;
                        this.$nextTick(() => this.initApproveCanvas());
                    }
                },

                async handleApproveSigUpload(event) {
                    const file = event?.target?.files?.[0];
                    if (!file) return;
                    event.target.value = '';
                    try {
                        const result = await this.validateAndSanitizeSignatureFile(file);
                        this.approveUploadedSig = result.dataUrl;
                        this.approveSigMode = 'upload';
                        this.approveHasSigned = true;
                        this.showToast('ตรวจสอบลายเซ็นผ่านแล้ว และล้างข้อมูลแฝง (Metadata) เรียบร้อย', 'success');
                    } catch (err) {
                        this.showToast(err.message, 'error');
                    }
                },

                initApproveCanvas() {
                    const canvas = this.$refs.approveSigCanvas;
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width === 0 || rect.height === 0) return;
                    const dpr = window.devicePixelRatio || 1;
                    canvas.width = rect.width * dpr;
                    canvas.height = rect.height * dpr;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(dpr, dpr);
                    ctx.lineCap = 'round';
                    ctx.lineJoin = 'round';
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = '#1E293B';
                    this.approveSigCtx = ctx;
                },

                getApproveCoords(e) {
                    const canvas = this.$refs.approveSigCanvas;
                    const rect = canvas.getBoundingClientRect();
                    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                    const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                    return { x: clientX - rect.left, y: clientY - rect.top };
                },

                startApproveDraw(e) {
                    if (!this.approveSigCtx) this.initApproveCanvas();
                    this.approveIsDrawing = true;
                    this.approveHasSigned = true;
                    const { x, y } = this.getApproveCoords(e);
                    this.approveSigCtx.beginPath();
                    this.approveSigCtx.moveTo(x, y);
                },

                drawApprove(e) {
                    if (!this.approveIsDrawing || !this.approveSigCtx) return;
                    const { x, y } = this.getApproveCoords(e);
                    this.approveSigCtx.lineTo(x, y);
                    this.approveSigCtx.stroke();
                },

                endApproveDraw() {
                    if (!this.approveIsDrawing) return;
                    this.approveIsDrawing = false;
                    if (this.approveSigCtx) this.approveSigCtx.closePath();
                },

                clearApproveSignature() {
                    const canvas = this.$refs.approveSigCanvas;
                    if (!canvas || !this.approveSigCtx) return;
                    this.approveSigCtx.clearRect(0, 0, canvas.width, canvas.height);
                    this.approveHasSigned = false;
                },

                async submitApprovalSignature() {
                    const req = this.activeSignReq;
                    if (!req || req.approvalStep >= 4) return;
                    if (!this.approveHasSigned) {
                        alert('กรุณาลงลายเซ็นในช่องลายเซ็นผู้อนุมัติก่อนยืนยัน');
                        return;
                    }

                    const nextStep = (req.approvalStep || 1) + 1;
                    let signatureDataUrl = '';
                    if (this.approveSigMode === 'saved' && this.savedUserSignature) {
                        signatureDataUrl = this.savedUserSignature;
                    } else if (this.approveSigMode === 'upload' && this.approveUploadedSig) {
                        signatureDataUrl = this.approveUploadedSig;
                    } else if (this.$refs.approveSigCanvas) {
                        signatureDataUrl = this.$refs.approveSigCanvas.toDataURL('image/png');
                    }

                    try {
                        const res = await this.apiRequest(`/requests/${req.id}/sign`, 'POST', {
                            step: nextStep,
                            signerName: this.signForm.signerName,
                            note: this.signForm.note,
                            signature: signatureDataUrl
                        });
                        this.applyState(res.state);
                        alert(`${res.message}\nเวลาบันทึก: ${res.timestamp}`);

                        // If more steps remain, prepare canvas for next step cleanly so tester can continue right away
                        const updated = this.activeSignReq;
                        if (updated && updated.approvalStep < 4) {
                            this.openSignModal(updated);
                        }
                    } catch (err) {
                        alert(err.message);
                    }
                },

                persist() {
                    localStorage.setItem('kumwell_estock_inventory', JSON.stringify(this.inventory));
                    localStorage.setItem('kumwell_estock_requests', JSON.stringify(this.requests));
                    localStorage.setItem('kumwell_estock_logs', JSON.stringify(this.stockLogs));
                },

                scrollToForm() {
                    this.$nextTick(() => {
                        const el = document.getElementById('requisition-form');
                        if (el) el.scrollIntoView({ behavior: 'smooth' });
                    });
                },

                // Signature Canvas Methods
                initSignatureCanvas() {
                    const canvas = this.$refs.sigCanvas;
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width === 0 || rect.height === 0) return;
                    const dpr = window.devicePixelRatio || 1;
                    canvas.width = rect.width * dpr;
                    canvas.height = rect.height * dpr;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(dpr, dpr);
                    ctx.lineCap = 'round';
                    ctx.lineJoin = 'round';
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = '#1E293B';
                    this.sigCtx = ctx;
                },

                getCanvasCoords(e) {
                    const canvas = this.$refs.sigCanvas;
                    const rect = canvas.getBoundingClientRect();
                    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                    const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                    return { x: clientX - rect.left, y: clientY - rect.top };
                },

                startDraw(e) {
                    if (!this.sigCtx) this.initSignatureCanvas();
                    this.isDrawing = true;
                    this.hasSigned = true;
                    const { x, y } = this.getCanvasCoords(e);
                    this.sigCtx.beginPath();
                    this.sigCtx.moveTo(x, y);
                },

                draw(e) {
                    if (!this.isDrawing || !this.sigCtx) return;
                    const { x, y } = this.getCanvasCoords(e);
                    this.sigCtx.lineTo(x, y);
                    this.sigCtx.stroke();
                },

                endDraw() {
                    if (!this.isDrawing) return;
                    this.isDrawing = false;
                    if (this.sigCtx) this.sigCtx.closePath();
                },

                clearSignature() {
                    const canvas = this.$refs.sigCanvas;
                    if (!canvas || !this.sigCtx) return;
                    this.sigCtx.clearRect(0, 0, canvas.width, canvas.height);
                    this.hasSigned = false;
                },

                // Dynamic Material Rows
                get availableInventory() {
                    return this.inventory.filter(i => i.isPublished !== false && !i.isExpired && i.stock > 0);
                },

                get validSelectedRows() {
                    return this.reqRows
                        .map(r => ({ item: this.getItemById(r.itemId), qty: Number(r.qty) || 0 }))
                        .filter(r => r.item && r.qty > 0);
                },

                get hasSelectedBoothItem() {
                    return this.validSelectedRows.some(r => r.item && r.item.category === 'อุปกรณ์ออกบูธ');
                },

                get activeReturnReq() {
                    if (!this.activeReturnReqId) return null;
                    return this.requests.find(r => r.id === this.activeReturnReqId) || null;
                },

                openReturnModal(req) {
                    this.activeReturnReqId = req.id;
                    const unreturned = (req.items || []).filter(i => i.isBooth && i.returnStatus !== 'คืนแล้ว');
                    this.returnSelectedIds = unreturned.length > 0 ? [unreturned[0].reqItemId] : [];
                    this.returnForm.signerName = req.requesterName || this.currentUser.name;
                    this.returnForm.note = 'อุปกรณ์ครบถ้วน สภาพสมบูรณ์';
                    this.returnHasSigned = false;
                    this.showReturnModal = true;
                    this.$nextTick(() => this.initReturnCanvas());
                },

                initReturnCanvas() {
                    const canvas = this.$refs.returnSigCanvas;
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width === 0 || rect.height === 0) return;
                    const dpr = window.devicePixelRatio || 1;
                    canvas.width = rect.width * dpr;
                    canvas.height = rect.height * dpr;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(dpr, dpr);
                    ctx.lineCap = 'round';
                    ctx.lineJoin = 'round';
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = '#1E293B';
                    this.returnSigCtx = ctx;
                },

                getReturnCoords(e) {
                    const canvas = this.$refs.returnSigCanvas;
                    const rect = canvas.getBoundingClientRect();
                    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                    const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                    return { x: clientX - rect.left, y: clientY - rect.top };
                },

                startReturnDraw(e) {
                    if (!this.returnSigCtx) this.initReturnCanvas();
                    this.returnIsDrawing = true;
                    this.returnHasSigned = true;
                    const { x, y } = this.getReturnCoords(e);
                    this.returnSigCtx.beginPath();
                    this.returnSigCtx.moveTo(x, y);
                },

                drawReturn(e) {
                    if (!this.returnIsDrawing || !this.returnSigCtx) return;
                    const { x, y } = this.getReturnCoords(e);
                    this.returnSigCtx.lineTo(x, y);
                    this.returnSigCtx.stroke();
                },

                endReturnDraw() {
                    if (!this.returnIsDrawing) return;
                    this.returnIsDrawing = false;
                    if (this.returnSigCtx) this.returnSigCtx.closePath();
                },

                clearReturnSignature() {
                    const canvas = this.$refs.returnSigCanvas;
                    if (!canvas || !this.returnSigCtx) return;
                    this.returnSigCtx.clearRect(0, 0, canvas.width, canvas.height);
                    this.returnHasSigned = false;
                },

                async submitReturnSignature() {
                    const req = this.activeReturnReq;
                    if (!req) return;
                    if (!this.returnSelectedIds || this.returnSelectedIds.length === 0) {
                        alert('กรุณาติ๊กเลือกรายการอุปกรณ์ที่นำมาคืนอย่างน้อย 1 รายการ');
                        return;
                    }
                    if (!this.returnHasSigned) {
                        alert('กรุณาลงลายเซ็นรับคืนอุปกรณ์ออนไลน์ก่อนยืนยัน (หากไม่เซ็นถือว่ายังไม่คืนของ)');
                        return;
                    }
                    const signatureDataUrl = this.$refs.returnSigCanvas ? this.$refs.returnSigCanvas.toDataURL('image/png') : '';
                    try {
                        const res = await this.apiRequest(`/requests/${req.id}/return`, 'POST', {
                            requestItemIds: this.returnSelectedIds.map(id => Number(id)),
                            signerName: this.returnForm.signerName,
                            note: this.returnForm.note,
                            signature: signatureDataUrl
                        });
                        this.applyState(res.state);
                        this.showReturnModal = false;
                        alert(`${res.message}\nเวลาคืน: ${res.timestamp}`);
                    } catch (err) {
                        alert(err.message);
                    }
                },

                getItemById(id) {
                    if (!id) return null;
                    return this.inventory.find(i => String(i.id) === String(id)) || null;
                },

                onRowItemChange(row) {
                    const item = this.getItemById(row.itemId);
                    if (item && row.qty > item.stock) {
                        row.qty = item.stock;
                    }
                    if (!row.qty || row.qty < 1) row.qty = 1;
                },

                addReqRow() {
                    this.reqRows.push({ uid: Date.now() + Math.random(), itemId: '', qty: 1, returnDate: '' });
                },

                removeReqRow(idx) {
                    if (this.reqRows.length > 1) {
                        this.reqRows.splice(idx, 1);
                    }
                },

                // Metrics
                get totalStockCount() {
                    return this.inventory.reduce((sum, i) => sum + Number(i.stock || 0), 0);
                },
                get lowStockCount() {
                    return this.inventory.filter(i => !i.isExpired && i.stock <= 5).length;
                },
                get expiredStockCount() {
                    return this.inventory.filter(i => i.isExpired).length;
                },

                calculateEarliestDate() {
                    let d = new Date();
                    let addedWorkingDays = 0;
                    while (addedWorkingDays < 2) {
                        d.setDate(d.getDate() + 1);
                        const day = d.getDay();
                        if (day !== 0 && day !== 6) addedWorkingDays++;
                    }
                    const yyyy = d.getFullYear();
                    const mm = String(d.getMonth() + 1).padStart(2, '0');
                    const dd = String(d.getDate()).padStart(2, '0');
                    this.reqForm.neededDate = `${yyyy}-${mm}-${dd}`;
                    const shortWeekdays = ['อา.', 'จ.', 'อ.', 'พ.', 'พฤ.', 'ศ.', 'ส.'];
                    const shortMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                    this.earliestValidDateThai = `${shortWeekdays[d.getDay()]} ${d.getDate()} ${shortMonths[d.getMonth()]} ${yyyy + 543}`;
                },

                validateWorkingDays() {
                    if (!this.reqForm.neededDate) return;
                    const selected = new Date(this.reqForm.neededDate);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    selected.setHours(0, 0, 0, 0);

                    if (selected <= today) {
                        this.dateWarning = 'ไม่สามารถเลือกวันที่ในอดีตหรือวันนี้ได้ (ต้องล่วงหน้าอย่างน้อย 2 วันทำการ)';
                        return;
                    }

                    let cur = new Date(today);
                    let count = 0;
                    while (cur < selected) {
                        cur.setDate(cur.getDate() + 1);
                        const day = cur.getDay();
                        if (day !== 0 && day !== 6) count++;
                    }

                    if (count < 2) {
                        this.dateWarning = `ระยะเวลากระชั้นชิดเกินไป (นับได้ ${count} วันทำการ) ต้องล่วงหน้าอย่างน้อย 2 วันทำการ ไม่รวมเสาร์–อาทิตย์`;
                    } else {
                        this.dateWarning = '';
                    }
                },

                get hasActiveBackendFilters() {
                    return this.selectedCategory !== 'all' ||
                        this.stockStatusFilter !== 'all' ||
                        this.expiryFilter !== 'all' ||
                        this.searchQuery.trim() !== '' ||
                        this.sortBy !== 'newest';
                },

                resetBackendFilters() {
                    this.selectedCategory = 'all';
                    this.stockStatusFilter = 'all';
                    this.expiryFilter = 'all';
                    this.searchQuery = '';
                    this.sortBy = 'newest';
                },

                get filteredInventory() {
                    let list = this.inventory.filter(item => {
                        const matchCat = this.selectedCategory === 'all' || item.category === this.selectedCategory;
                        const q = this.searchQuery.trim().toLowerCase();
                        const matchSearch = !q ||
                            item.name.toLowerCase().includes(q) ||
                            item.code.toLowerCase().includes(q) ||
                            item.desc.toLowerCase().includes(q);

                        let matchStock = true;
                        if (this.stockStatusFilter === 'normal') matchStock = item.stock > 5 && !item.isExpired;
                        else if (this.stockStatusFilter === 'low') matchStock = item.stock > 0 && item.stock <= 5 && !item.isExpired;
                        else if (this.stockStatusFilter === 'out') matchStock = item.stock === 0;

                        let matchExpiry = true;
                        if (this.expiryFilter === 'valid') matchExpiry = !item.isExpired;
                        else if (this.expiryFilter === 'has_expiry') matchExpiry = Boolean(item.expiryDate);
                        else if (this.expiryFilter === 'expired') matchExpiry = Boolean(item.isExpired);

                        return matchCat && matchSearch && matchStock && matchExpiry;
                    });

                    list = [...list];
                    if (this.sortBy === 'stock_asc') list.sort((a, b) => a.stock - b.stock);
                    else if (this.sortBy === 'stock_desc') list.sort((a, b) => b.stock - a.stock);
                    else if (this.sortBy === 'name_asc') list.sort((a, b) => a.name.localeCompare(b.name, 'th'));
                    else list.sort((a, b) => String(b.addedAt || '').localeCompare(String(a.addedAt || '')));
                    return list;
                },

                get myEstockRequests() {
                    if (!this.authUser) return [];
                    const myName = (this.authUser.full_name || '').trim();
                    if (!myName) return [];
                    return this.requests.filter(req => (req.requesterName || '').trim() === myName);
                },

                get myPendingRequestsCount() {
                    return this.myEstockRequests.filter(r => (r.approvalStep || 1) < 4).length;
                },

                get myCompletedRequestsCount() {
                    return this.myEstockRequests.filter(r => (r.approvalStep || 1) >= 4).length;
                },

                get canApproveAnyEstock() {
                    return this.canSignStep(2) || this.canSignStep(3) || this.canSignStep(4);
                },

                get pendingMyApprovalRequests() {
                    if (!this.authUser) return [];
                    const roleSlug = this.rbac?.current?.roleSlug || 'staff';
                    const isSuper = roleSlug === 'super_admin' || roleSlug === 'system_admin';
                    const myDept = (this.authUser.dept_name || '').trim();
                    return this.requests.filter(req => {
                        const step = req.approvalStep || 1;
                        if (step >= 4) return false;
                        if (isSuper) return true;
                        if (step === 1) return this.canSignStep(2) && (myDept !== '' && (req.dept || '').trim() === myDept);
                        if (step === 2) return this.canSignStep(3);
                        if (step === 3) return this.canSignStep(4);
                        return false;
                    });
                },

                get activeUserRequestsBase() {
                    return this.reqSubTab === 'approvals' ? this.pendingMyApprovalRequests : this.myEstockRequests;
                },

                get filteredMyRequests() {
                    return this.activeUserRequestsBase.filter(req => {
                        let matchStatus = true;
                        if (this.reqHistoryStatusFilter === 'pending') {
                            matchStatus = (req.approvalStep || 1) < 4;
                        } else if (this.reqHistoryStatusFilter !== 'all') {
                            matchStatus = req.status === this.reqHistoryStatusFilter;
                        }
                        const q = this.reqHistorySearch.trim().toLowerCase();
                        const matchSearch = !q ||
                            req.code.toLowerCase().includes(q) ||
                            req.requesterName.toLowerCase().includes(q) ||
                            req.itemsSummary.toLowerCase().includes(q) ||
                            req.dept.toLowerCase().includes(q);
                        return matchStatus && matchSearch;
                    });
                },

                get filteredRequests() {
                    return this.requests.filter(req => {
                        const matchDept = this.reqHistoryDeptFilter === 'all' || req.dept === this.reqHistoryDeptFilter;
                        let matchStatus = true;
                        if (this.reqHistoryStatusFilter === 'pending') {
                            matchStatus = (req.approvalStep || 1) < 4;
                        } else if (this.reqHistoryStatusFilter !== 'all') {
                            matchStatus = req.status === this.reqHistoryStatusFilter;
                        }
                        const q = this.reqHistorySearch.trim().toLowerCase();
                        const matchSearch = !q ||
                            req.code.toLowerCase().includes(q) ||
                            req.requesterName.toLowerCase().includes(q) ||
                            req.itemsSummary.toLowerCase().includes(q) ||
                            req.dept.toLowerCase().includes(q);
                        return matchDept && matchStatus && matchSearch;
                    });
                },

                get filteredStockLogs() {
                    return this.stockLogs.filter(log => {
                        const matchType = this.logTypeFilter === 'all' || log.type === this.logTypeFilter;
                        const q = this.logSearchQuery.trim().toLowerCase();
                        const matchSearch = !q ||
                            log.itemName.toLowerCase().includes(q) ||
                            log.note.toLowerCase().includes(q) ||
                            log.recordedBy.toLowerCase().includes(q);
                        return matchType && matchSearch;
                    });
                },

                getCategoryBadgeClass(cat) {
                    switch(cat) {
                        case 'สื่อสิ่งพิมพ์': return 'bg-blue-50 text-blue-700 border-blue-200';
                        case 'ของที่ระลึก': return 'bg-amber-50 text-amber-700 border-amber-200';
                        case 'เอกสารสำนักงาน': return 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        case 'อุปกรณ์ออกบูธ': return 'bg-purple-50 text-purple-700 border-purple-200';
                        default: return 'bg-slate-50 text-slate-700 border-slate-200';
                    }
                },

                getStatusBadgeClass(status) {
                    switch(status) {
                        case 'อนุมัติเรียบร้อย':
                        case 'ตัดสต็อกแล้ว': return 'bg-emerald-50 text-emerald-700';
                        case 'หัวหน้าอนุมัติแล้ว':
                        case 'เตรียมของเสร็จแล้ว': return 'bg-blue-50 text-blue-700';
                        default: return 'bg-amber-50 text-amber-700';
                    }
                },

                getFormattedTimestamp() {
                    const now = new Date();
                    const yyyy = now.getFullYear();
                    const mm = String(now.getMonth() + 1).padStart(2, '0');
                    const dd = String(now.getDate()).padStart(2, '0');
                    const hh = String(now.getHours()).padStart(2, '0');
                    const min = String(now.getMinutes()).padStart(2, '0');
                    const ss = String(now.getSeconds()).padStart(2, '0');
                    return `${yyyy}-${mm}-${dd} ${hh}:${min}:${ss}`;
                },

                get todayIsoDate() {
                    const d = new Date();
                    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
                },

                onToggleRetroactive() {
                    if (this.reqForm.isRetroactive) {
                        this.dateWarning = '';
                        if (!this.reqForm.actualUsedDate) {
                            this.reqForm.actualUsedDate = this.todayIsoDate;
                        }
                    } else {
                        this.validateWorkingDays();
                    }
                },

                async submitRequest() {
                    if (!this.reqForm.isRetroactive && this.dateWarning) {
                        alert(this.dateWarning);
                        return;
                    }
                    if (this.reqForm.isRetroactive) {
                        if (!this.reqForm.actualUsedDate) {
                            alert('กรุณาระบุวันที่ใช้งานจริงสำหรับการขอเบิกย้อนหลัง');
                            return;
                        }
                        if (!this.reqForm.retroactiveReason.trim()) {
                            alert('กรุณาระบุเหตุผลความจำเป็นที่ต้องเบิกย้อนหลัง');
                            return;
                        }
                    }
                    const validRows = this.reqRows
                        .map(r => ({ item: this.getItemById(r.itemId), qty: Number(r.qty), returnDate: r.returnDate || null }))
                        .filter(r => r.item && r.qty > 0);

                    if (validRows.length === 0) {
                        alert('กรุณาเลือกรายการวัสดุและระบุจำนวนอย่างน้อย 1 รายการ');
                        return;
                    }
                    const missingReturnRow = validRows.find(r => r.item.category === 'อุปกรณ์ออกบูธ' && !r.returnDate);
                    if (missingReturnRow) {
                        alert(`กรุณาระบุวันที่กำหนดคืนสำหรับ ${missingReturnRow.item.name}`);
                        return;
                    }
                    if (!this.hasSigned) {
                        alert('กรุณาเซ็นชื่อรับทราบในช่องลายเซ็นผู้ขอเบิกก่อนส่งคำขอ');
                        return;
                    }
                    if (!this.reqForm.confirmed) {
                        alert('กรุณาติ๊กยืนยันข้อมูลและรับทราบขั้นตอนการอนุมัติ');
                        return;
                    }

                    let signatureDataUrl = '';
                    if (this.reqSigMode === 'saved' && this.savedUserSignature) {
                        signatureDataUrl = this.savedUserSignature;
                    } else if (this.reqSigMode === 'upload' && this.reqUploadedSig) {
                        signatureDataUrl = this.reqUploadedSig;
                    } else if (this.$refs.sigCanvas) {
                        signatureDataUrl = this.$refs.sigCanvas.toDataURL('image/png');
                    }

                    try {
                        const res = await this.apiRequest('/requests', 'POST', {
                            dept: this.reqForm.dept,
                            requesterName: this.currentUser.name,
                            neededDate: this.reqForm.isRetroactive ? this.reqForm.actualUsedDate : this.reqForm.neededDate,
                            isRetroactive: this.reqForm.isRetroactive,
                            actualUsedDate: this.reqForm.isRetroactive ? this.reqForm.actualUsedDate : null,
                            retroactiveReason: this.reqForm.isRetroactive ? this.reqForm.retroactiveReason : null,
                            reason: this.reqForm.reason,
                            note: this.reqForm.note,
                            signature: signatureDataUrl,
                            items: validRows.map(r => ({
                                itemId: r.item.id,
                                qty: r.qty,
                                returnDate: r.item.category === 'อุปกรณ์ออกบูธ' ? r.returnDate : null
                            }))
                        });

                        this.applyState(res.state);
                        this.reqRows = [{ uid: Date.now(), itemId: '', qty: 1, returnDate: '' }];
                        this.reqForm.isRetroactive = false;
                        this.reqForm.actualUsedDate = '';
                        this.reqForm.retroactiveReason = '';
                        this.reqForm.returnDate = '';
                        this.reqForm.reason = '';
                        this.reqForm.note = '';
                        this.reqForm.confirmed = false;
                        this.clearSignature();

                        alert(`ส่งคำขอเบิกวัสดุสำเร็จ\nเลขที่คำขอ: ${res.code}\nเวลาบันทึกคำขอ: ${res.requestedAt}`);
                        this.switchMode('requests');
                    } catch (err) {
                        alert(err.message);
                    }
                },

                async simulateApprove(reqId) {
                    try {
                        const res = await this.apiRequest(`/requests/${reqId}/approve`, 'POST');
                        this.applyState(res.state);
                        alert(`${res.message} (${res.timestamp})`);
                    } catch (err) {
                        alert(err.message);
                    }
                },

                openCategoryModal() {
                    this.resetCategoryForm();
                    this.showCategoryModal = true;
                },

                resetCategoryForm() {
                    this.categoryForm = { id: null, name: '', description: '', isReturnable: false };
                },

                editCategory(cat) {
                    this.categoryForm = {
                        id: cat.id,
                        name: cat.name,
                        description: cat.description || '',
                        isReturnable: !!cat.isReturnable,
                    };
                },

                async saveCategory() {
                    if (!this.categoryForm.name.trim()) return;
                    try {
                        const isEdit = !!this.categoryForm.id;
                        const path = isEdit ? `/categories/${this.categoryForm.id}` : '/categories';
                        const res = await this.apiRequest(path, isEdit ? 'PUT' : 'POST', {
                            name: this.categoryForm.name.trim(),
                            description: (this.categoryForm.description || '').trim(),
                            isReturnable: !!this.categoryForm.isReturnable,
                        });
                        if (res.state) this.applyState(res.state);
                        this.resetCategoryForm();
                    } catch (err) {
                        alert(err.message);
                    }
                },

                async deleteCategory(cat) {
                    if (!confirm(`ยืนยันการลบประเภท "${cat.name}" ?`)) return;
                    try {
                        const res = await this.apiRequest(`/categories/${cat.id}`, 'DELETE');
                        if (res.state) this.applyState(res.state);
                    } catch (err) {
                        alert(err.message);
                    }
                },

                openAddModal() {
                    this.isEditing = false;
                    this.modalItem = {
                        id: null,
                        code: 'KW-PR-' + String(this.inventory.length + 1).padStart(3, '0'),
                        name: '',
                        category: 'สื่อสิ่งพิมพ์',
                        desc: '',
                        image: 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=150&auto=format&fit=crop&q=80',
                        unit: 'ชุด',
                        stock: 100,
                        expiryDate: '',
                        isPublished: true
                    };
                    this.showItemModal = true;
                },

                openEditModal(item) {
                    this.isEditing = true;
                    this.modalItem = JSON.parse(JSON.stringify(item));
                    this.modalItem.isPublished = item.isPublished !== false;
                    this.showItemModal = true;
                },

                async saveItem() {
                    try {
                        const payload = {
                            code: this.modalItem.code,
                            name: this.modalItem.name,
                            category: this.modalItem.category,
                            desc: this.modalItem.desc,
                            image: this.modalItem.image,
                            unit: this.modalItem.unit,
                            unitCost: Number(this.modalItem.unitCost) || 0,
                            stock: Number(this.modalItem.stock) || 0,
                            expiryDate: this.modalItem.expiryDate || null,
                            isPublished: this.modalItem.isPublished !== false,
                            recordedBy: this.currentUser.name + (this.currentUser.empCode ? ' (' + this.currentUser.empCode + ')' : '')
                        };

                        let res;
                        if (this.isEditing) {
                            res = await this.apiRequest(`/items/${this.modalItem.id}`, 'PUT', payload);
                        } else {
                            res = await this.apiRequest('/items', 'POST', payload);
                        }

                        this.applyState(res.state);
                        this.showItemModal = false;
                    } catch (err) {
                        alert(err.message);
                    }
                },

                async deleteItem(id) {
                    const item = this.inventory.find(i => i.id === id);
                    if (!item) return;
                    if (!confirm(`ยืนยันการลบรายการ "${item.name}" ออกจากคลัง?`)) return;

                    try {
                        const res = await this.apiRequest(`/items/${id}`, 'DELETE');
                        this.applyState(res.state);
                    } catch (err) {
                        alert(err.message);
                    }
                },

                openAdjustModal(item) {
                    this.adjustTarget = item;
                    this.adjustAction = 'IN';
                    this.adjustQty = 10;
                    this.adjustNote = 'รับของเข้าคลังเพิ่มเติม';
                    this.showAdjustModal = true;
                },

                async saveStockAdjust() {
                    try {
                        const res = await this.apiRequest(`/items/${this.adjustTarget.id}/adjust`, 'POST', {
                            type: this.adjustAction,
                            qty: Number(this.adjustQty) || 0,
                            note: this.adjustNote,
                            recordedBy: this.currentUser.name + (this.currentUser.empCode ? ' (' + this.currentUser.empCode + ')' : '')
                        });
                        this.applyState(res.state);
                        this.showAdjustModal = false;
                    } catch (err) {
                        alert(err.message);
                    }
                }
            }
        }
