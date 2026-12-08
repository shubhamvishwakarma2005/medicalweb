(function (window, document) {
    'use strict';

    const S = window.CityCareStore;
    const esc = S.escapeHtml;

    if (!S.isAdminLoggedIn()) {
        window.location.href = 'login.html';
        return;
    }

    let currentSection = 'dashboard';
    let charts = [];

    function destroyCharts() {
        charts.forEach((c) => { try { c.destroy(); } catch (e) {} });
        charts = [];
    }

    function showAlert(message, type = 'success') {
        const box = document.getElementById('adminAlertBox');
        if (!box) return;
        box.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show border" role="alert">
                <i class="fa-solid ${type === 'danger' ? 'fa-triangle-exclamation' : 'fa-circle-check'} me-2"></i>${esc(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
    }

    function readFileAsDataUrl(file) {
        return new Promise((resolve) => {
            if (!file) return resolve('');
            const reader = new FileReader();
            reader.onload = () => resolve(String(reader.result || ''));
            reader.onerror = () => resolve('');
            reader.readAsDataURL(file);
        });
    }

    function syncSidebarState(data) {
        document.getElementById('topbarStoreName').textContent = data.storeProfile.store_name;
        const newCount = data.inquiries.filter((i) => i.status === 'new').length;
        const badge = document.getElementById('sidebarNewInqBadge');
        if (badge) {
            badge.textContent = newCount;
            badge.classList.toggle('d-none', newCount === 0);
        }
        document.querySelectorAll('.cc-sidebar-link[data-section]').forEach((btn) => {
            btn.classList.toggle('active', btn.getAttribute('data-section') === currentSection);
        });
    }

    function navigate(section) {
        currentSection = section;
        render();
    }

    /* ================= 1. DASHBOARD OVERVIEW ================= */
    function renderDashboard(data, root) {
        const total = data.medicines.length;
        const available = data.medicines.filter((m) => m.availability_status === 'available').length;
        const oos = total - available;
        const cats = data.categories.length;
        const newInq = data.inquiries.filter((i) => i.status === 'new').length;
        const compPending = data.complianceChecks.filter((c) => c.status !== 'compliant').length;

        const recentUpdates = [...data.stockUpdates].slice(0, 8);
        const recentMeds = [...data.medicines].sort((a, b) => b.id - a.id).slice(0, 6);
        const catMap = Object.fromEntries(data.categories.map((c) => [c.id, c.name]));

        root.innerHTML = `
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
                <div>
                    <h1 class="h4 fw-bold mb-1">Dashboard Overview</h1>
                    <p class="small text-muted mb-0">
                        Inventory summary, recent stock updates, and store compliance status.
                        <span class="ms-md-2"><strong>Last Website Update:</strong> ${S.formatDateTime(data.storeProfile.last_website_updated_at)}</span>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-cc-primary btn-sm" data-nav="medicines"><i class="fa-solid fa-plus me-1"></i> Add Medicine</button>
                    <button type="button" class="btn btn-cc-outline btn-sm" data-nav="stock-updates"><i class="fa-solid fa-arrows-rotate me-1"></i> Update Stock</button>
                    <button type="button" class="btn btn-cc-outline btn-sm" data-nav="qr-code"><i class="fa-solid fa-qrcode me-1"></i> Generate QR</button>
                    <button type="button" class="btn btn-cc-outline btn-sm" data-nav="store-profile"><i class="fa-solid fa-store me-1"></i> Store Profile</button>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3"><div class="cc-stat-card d-flex justify-content-between align-items-center"><div><div class="small text-muted mb-1">Total Medicines</div><div class="h3 fw-bold mb-0 tabular-nums">${total}</div></div><span class="cc-stat-icon bg-light text-dark border"><i class="fa-solid fa-pills"></i></span></div></div>
                <div class="col-sm-6 col-xl-3"><div class="cc-stat-card d-flex justify-content-between align-items-center"><div><div class="small text-muted mb-1">Available Medicines</div><div class="h3 fw-bold text-success mb-0 tabular-nums">${available}</div></div><span class="cc-stat-icon bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-circle-check"></i></span></div></div>
                <div class="col-sm-6 col-xl-3"><div class="cc-stat-card d-flex justify-content-between align-items-center"><div><div class="small text-muted mb-1">Out of Stock</div><div class="h3 fw-bold text-danger mb-0 tabular-nums">${oos}</div></div><span class="cc-stat-icon bg-danger-subtle text-danger border border-danger-subtle"><i class="fa-solid fa-circle-xmark"></i></span></div></div>
                <div class="col-sm-6 col-xl-3"><div class="cc-stat-card d-flex justify-content-between align-items-center"><div><div class="small text-muted mb-1">Total Categories</div><div class="h3 fw-bold mb-0 tabular-nums">${cats}</div></div><span class="cc-stat-icon bg-light text-secondary border"><i class="fa-solid fa-layer-group"></i></span></div></div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="cc-card p-3 d-flex justify-content-between align-items-center">
                        <div class="small"><span class="fw-bold text-dark"><i class="fa-solid fa-clipboard-check text-success me-1"></i> Compliance Checklist:</span> <span class="text-muted">${compPending} item(s) pending or needing attention</span></div>
                        <button type="button" class="btn btn-sm btn-cc-outline" data-nav="compliance">Open Checklist</button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="cc-card p-3 d-flex justify-content-between align-items-center">
                        <div class="small"><span class="fw-bold text-dark"><i class="fa-solid fa-inbox text-success me-1"></i> Customer Inquiries:</span> <span class="text-muted">${newInq} new inquiry message(s)</span></div>
                        <button type="button" class="btn btn-sm btn-cc-outline" data-nav="inquiries">View Inbox</button>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-8"><div class="cc-card p-4 h-100"><h2 class="h6 fw-bold mb-0">Inventory by Therapeutic Category</h2><div class="small text-muted mb-3">Available vs. Out of Stock items per category</div><div style="height:260px;"><canvas id="catChart"></canvas></div></div></div>
                <div class="col-lg-4"><div class="cc-card p-4 h-100"><h2 class="h6 fw-bold mb-1">Stock Availability Ratio</h2><div class="small text-muted mb-3">Current demo catalog distribution</div><div style="height:230px;"><canvas id="availChart"></canvas></div></div></div>
            </div>

            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="cc-card overflow-hidden h-100">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <h2 class="h6 fw-bold mb-0">Recent Stock Updates</h2>
                            <button type="button" class="btn btn-link btn-sm text-success text-decoration-none fw-semibold p-0" data-nav="stock-updates">View All Logs</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table cc-table">
                                <thead><tr><th>Medicine</th><th>Action</th><th>Status</th><th>Updated</th></tr></thead>
                                <tbody>
                                    ${recentUpdates.map((u) => `
                                        <tr>
                                            <td class="fw-semibold small">${esc(u.medicine_name_snapshot)}</td>
                                            <td class="small text-muted text-capitalize">${esc(String(u.action).replace(/_/g, ' '))}</td>
                                            <td>${u.new_status ? S.statusBadgeHtml(u.new_status) : '<span class="badge text-bg-light border text-muted">Removed</span>'}</td>
                                            <td class="small text-muted tabular-nums">${S.formatDateTime(u.created_at)}</td>
                                        </tr>
                                    `).join('') || '<tr><td colspan="4" class="text-center text-muted py-4 small">No updates yet.</td></tr>'}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cc-card overflow-hidden h-100">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <h2 class="h6 fw-bold mb-0">Recently Added Medicines</h2>
                            <button type="button" class="btn btn-link btn-sm text-success text-decoration-none fw-semibold p-0" data-nav="medicines">Manage All</button>
                        </div>
                        <div class="list-group list-group-flush">
                            ${recentMeds.map((m) => `
                                <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <div class="fw-semibold small text-dark">${esc(m.medicine_name)}</div>
                                        <div class="text-muted" style="font-size:0.78rem;">${esc(catMap[m.category_id] || 'General')} · ₹${Number(m.price).toFixed(2)}</div>
                                    </div>
                                    ${S.statusBadgeHtml(m.availability_status)}
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            </div>
        `;

        root.querySelectorAll('[data-nav]').forEach((el) => {
            el.addEventListener('click', () => navigate(el.getAttribute('data-nav')));
        });

        if (window.Chart) {
            const labels = data.categories.map((c) => c.name);
            const availSeries = data.categories.map((c) => data.medicines.filter((m) => m.category_id === c.id && m.availability_status === 'available').length);
            const oosSeries = data.categories.map((c) => data.medicines.filter((m) => m.category_id === c.id && m.availability_status === 'out_of_stock').length);

            charts.push(new window.Chart(document.getElementById('catChart'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        { label: 'Available', data: availSeries, backgroundColor: '#198754', borderRadius: 4 },
                        { label: 'Out of Stock', data: oosSeries, backgroundColor: '#dc3545', borderRadius: 4 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { x: { stacked: true, ticks: { font: { size: 11 } } }, y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1 } } } }
            }));

            charts.push(new window.Chart(document.getElementById('availChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Out of Stock'],
                    datasets: [{ data: [available, oos], backgroundColor: ['#198754', '#dc3545'], borderWidth: 1, borderColor: '#ffffff' }]
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '64%', plugins: { legend: { position: 'bottom' } } }
            }));
        }
    }

    /* ================= 2. STORE PROFILE ================= */
    function renderStoreProfile(data, root) {
        const p = data.storeProfile;
        root.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h1 class="h4 fw-bold mb-1">Store Profile Management</h1><p class="small text-muted mb-0">Changes saved here update the public website header, footer, About Us, and Contact pages immediately.</p></div>
                <a href="../index.html" target="_blank" class="btn btn-cc-outline btn-sm"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Site</a>
            </div>
            <form id="storeProfileForm">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="cc-card p-4 mb-4">
                            <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Business Identity &amp; Contacts</h2>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label small fw-semibold">Store Name *</label><input id="spName" class="form-control" required value="${esc(p.store_name)}"></div>
                                <div class="col-md-6"><label class="form-label small fw-semibold">Tagline</label><input id="spTagline" class="form-control" value="${esc(p.tagline)}"></div>
                                <div class="col-md-6"><label class="form-label small fw-semibold">Owner Name *</label><input id="spOwner" class="form-control" required value="${esc(p.owner_name)}"></div>
                                <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input id="spEmail" type="email" class="form-control" required value="${esc(p.email)}"></div>
                                <div class="col-md-6"><label class="form-label small fw-semibold">Phone *</label><input id="spPhone" class="form-control" required value="${esc(p.phone)}"></div>
                                <div class="col-md-6"><label class="form-label small fw-semibold">WhatsApp Number</label><input id="spWa" class="form-control" value="${esc(p.whatsapp_number)}"></div>
                                <div class="col-12"><label class="form-label small fw-semibold">Store Address *</label><textarea id="spAddress" rows="2" class="form-control" required>${esc(p.address)}</textarea></div>
                            </div>
                        </div>
                        <div class="cc-card p-4 mb-4">
                            <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Working Hours &amp; Location</h2>
                            <div class="row g-3">
                                <div class="col-md-4"><label class="form-label small fw-semibold">Business Days *</label><input id="spDays" class="form-control" required value="${esc(p.business_days)}"></div>
                                <div class="col-md-4"><label class="form-label small fw-semibold">Opening Time *</label><input id="spOpen" class="form-control" required value="${esc(p.opening_time)}"></div>
                                <div class="col-md-4"><label class="form-label small fw-semibold">Closing Time *</label><input id="spClose" class="form-control" required value="${esc(p.closing_time)}"></div>
                                <div class="col-12"><label class="form-label small fw-semibold">Google Maps Directions Link</label><input id="spDirUrl" class="form-control" value="${esc(p.google_maps_directions_url)}"></div>
                                <div class="col-12"><label class="form-label small fw-semibold">Google Maps Embed URL</label><input id="spEmbedUrl" class="form-control" value="${esc(p.google_maps_embed_url)}"></div>
                            </div>
                        </div>
                        <div class="cc-card p-4">
                            <h2 class="h6 fw-bold border-bottom pb-2 mb-3">About Us Narrative</h2>
                            <div class="mb-3"><label class="form-label small fw-semibold">Store Introduction</label><textarea id="spIntro" rows="3" class="form-control">${esc(p.about_intro)}</textarea></div>
                            <div><label class="form-label small fw-semibold">Our Commitment to Customers</label><textarea id="spCommitment" rows="3" class="form-control">${esc(p.commitment_text)}</textarea></div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="cc-card p-4 mb-4">
                            <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Store Logo</h2>
                            ${p.logo_data_url ? `<div class="mb-3 text-center p-3 bg-light border rounded"><img src="${esc(p.logo_data_url)}" alt="Logo" style="max-height:80px;"></div><div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="spRemoveLogo"><label class="form-check-label small text-danger" for="spRemoveLogo">Remove custom logo</label></div>` : '<div class="mb-3 p-3 bg-light border rounded text-center small text-muted">Using default medical cross emblem.</div>'}
                            <label class="form-label small fw-semibold">Upload New Logo</label>
                            <input type="file" id="spLogoFile" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <div class="cc-card p-4 mb-4">
                            <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Pharmacy Configuration</h2>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="spHospitalMode" ${p.is_hospital_pharmacy ? 'checked' : ''}>
                                <label class="form-check-label small fw-semibold" for="spHospitalMode">Hospital Pharmacy Mode (Show PTR &amp; PTC)</label>
                            </div>
                            <p class="small text-muted mt-2 mb-0">Leave off for ordinary retail pharmacies.</p>
                        </div>
                        <button type="submit" class="btn btn-cc-primary w-100"><i class="fa-solid fa-floppy-disk me-1"></i> Save Store Profile</button>
                    </div>
                </div>
            </form>
        `;

        document.getElementById('storeProfileForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const file = document.getElementById('spLogoFile').files[0];
            let logoUrl = p.logo_data_url;
            if (document.getElementById('spRemoveLogo')?.checked) logoUrl = '';
            if (file) logoUrl = await readFileAsDataUrl(file);

            const current = S.load();
            current.storeProfile = {
                ...current.storeProfile,
                store_name: document.getElementById('spName').value.trim(),
                tagline: document.getElementById('spTagline').value.trim(),
                owner_name: document.getElementById('spOwner').value.trim(),
                email: document.getElementById('spEmail').value.trim(),
                phone: document.getElementById('spPhone').value.trim(),
                whatsapp_number: document.getElementById('spWa').value.trim(),
                address: document.getElementById('spAddress').value.trim(),
                business_days: document.getElementById('spDays').value.trim(),
                opening_time: document.getElementById('spOpen').value.trim(),
                closing_time: document.getElementById('spClose').value.trim(),
                google_maps_directions_url: document.getElementById('spDirUrl').value.trim(),
                google_maps_embed_url: document.getElementById('spEmbedUrl').value.trim(),
                about_intro: document.getElementById('spIntro').value.trim(),
                commitment_text: document.getElementById('spCommitment').value.trim(),
                logo_data_url: logoUrl,
                is_hospital_pharmacy: document.getElementById('spHospitalMode').checked,
                last_website_updated_at: new Date().toISOString()
            };
            S.save(current);
            showAlert('Store profile updated and synced with the public website.');
            render();
        });
    }

    /* ================= 3. DRUG LICENSES ================= */
    function renderLicenses(data, root) {
        root.innerHTML = `
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                <div><h1 class="h4 fw-bold mb-1">Drug License Management</h1><p class="small text-muted mb-0">Manage retail drug license entries (Form 20 / Form 21) and attached compliance documents.</p></div>
                <button type="button" id="addLicenseBtn" class="btn btn-cc-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Add Drug License</button>
            </div>
            <div class="cc-card overflow-hidden mb-4">
                <div class="table-responsive">
                    <table class="table cc-table table-hover">
                        <thead><tr><th>License Number</th><th>License Type</th><th>Holder</th><th>Validity</th><th>Document</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            ${data.licenses.map((l) => `
                                <tr>
                                    <td class="fw-bold tabular-nums">${esc(l.license_number)}</td>
                                    <td class="small">${esc(l.license_type)}</td>
                                    <td class="small">${esc(l.license_holder_name)}</td>
                                    <td class="small tabular-nums">${S.formatDate(l.issue_date)} &ndash; ${S.formatDate(l.valid_until)}</td>
                                    <td class="small">${l.document_data_url ? `<a href="${esc(l.document_data_url)}" download="${esc(l.document_name || 'license')}" class="text-success text-decoration-none"><i class="fa-solid fa-file-lines me-1"></i> Download</a>` : '<span class="text-muted">None</span>'}</td>
                                    <td>${l.is_active ? '<span class="cc-badge-available">Active</span>' : '<span class="badge text-bg-light border text-muted">Inactive</span>'}</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-secondary me-1" data-edit-lic="${l.id}"><i class="fa-solid fa-pen"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-del-lic="${l.id}"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            `).join('') || '<tr><td colspan="7" class="text-center py-4 text-muted">No drug licenses added.</td></tr>'}
                        </tbody>
                    </table>
                </div>
            </div>
            <div id="licenseFormWrap" class="cc-card p-4 d-none"></div>
        `;

        function openForm(lic = null) {
            const wrap = document.getElementById('licenseFormWrap');
            wrap.classList.remove('d-none');
            wrap.innerHTML = `
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">${lic ? 'Edit Drug License' : 'Add Drug License'}</h2>
                <form id="licenseForm" class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Pharmacy Name *</label><input id="lfPharmacy" class="form-control" required value="${esc(lic?.pharmacy_name || data.storeProfile.store_name)}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">License Holder Name *</label><input id="lfHolder" class="form-control" required value="${esc(lic?.license_holder_name || data.storeProfile.owner_name)}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Drug License Number *</label><input id="lfNumber" class="form-control" required value="${esc(lic?.license_number || '')}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">License Type *</label><input id="lfType" class="form-control" required value="${esc(lic?.license_type || '')}" placeholder="Form 20 (Retail Drug License)"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Issuing Authority</label><input id="lfAuth" class="form-control" value="${esc(lic?.issuing_authority || '')}"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Issue Date</label><input id="lfIssue" type="date" class="form-control" value="${esc(lic?.issue_date || '')}"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Valid Until</label><input id="lfValid" type="date" class="form-control" value="${esc(lic?.valid_until || '')}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Store Address *</label><textarea id="lfAddr" rows="2" class="form-control" required>${esc(lic?.store_address || data.storeProfile.address)}</textarea></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Upload Document (PDF/Image)</label><input id="lfDoc" type="file" class="form-control" accept=".pdf,image/*"></div>
                    <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch mb-2"><input id="lfActive" type="checkbox" class="form-check-input" ${lic ? (lic.is_active ? 'checked' : '') : 'checked'}><label class="form-check-label small fw-semibold" for="lfActive">Display on Public Page</label></div></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Notes</label><textarea id="lfNotes" rows="2" class="form-control">${esc(lic?.notes || '')}</textarea></div>
                    <div class="col-12 d-flex gap-2"><button type="submit" class="btn btn-cc-primary btn-sm">Save License</button><button type="button" id="lfCancel" class="btn btn-cc-outline btn-sm">Cancel</button></div>
                </form>
            `;
            document.getElementById('lfCancel').addEventListener('click', () => wrap.classList.add('d-none'));
            document.getElementById('licenseForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const file = document.getElementById('lfDoc').files[0];
                const docUrl = file ? await readFileAsDataUrl(file) : (lic?.document_data_url || '');
                const docName = file ? file.name : (lic?.document_name || '');
                const current = S.load();
                const payload = {
                    id: lic ? lic.id : S.nextId(current.licenses),
                    pharmacy_name: document.getElementById('lfPharmacy').value.trim(),
                    license_holder_name: document.getElementById('lfHolder').value.trim(),
                    license_number: document.getElementById('lfNumber').value.trim(),
                    license_type: document.getElementById('lfType').value.trim(),
                    issuing_authority: document.getElementById('lfAuth').value.trim(),
                    issue_date: document.getElementById('lfIssue').value,
                    valid_until: document.getElementById('lfValid').value,
                    store_address: document.getElementById('lfAddr').value.trim(),
                    notes: document.getElementById('lfNotes').value.trim(),
                    is_active: document.getElementById('lfActive').checked,
                    document_data_url: docUrl,
                    document_name: docName
                };
                if (lic) {
                    const idx = current.licenses.findIndex((x) => x.id === lic.id);
                    if (idx !== -1) current.licenses[idx] = payload;
                } else {
                    current.licenses.push(payload);
                }
                current.storeProfile.last_website_updated_at = new Date().toISOString();
                S.save(current);
                showAlert(lic ? 'Drug license updated.' : 'Drug license added.');
                render();
            });
        }

        document.getElementById('addLicenseBtn').addEventListener('click', () => openForm(null));
        root.querySelectorAll('[data-edit-lic]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const lic = data.licenses.find((l) => l.id === Number(btn.getAttribute('data-edit-lic')));
                if (lic) openForm(lic);
            });
        });
        root.querySelectorAll('[data-del-lic]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = Number(btn.getAttribute('data-del-lic'));
                if (!window.confirm('Delete this drug license record?')) return;
                const current = S.load();
                current.licenses = current.licenses.filter((l) => l.id !== id);
                S.save(current);
                showAlert('Drug license deleted.');
                render();
            });
        });
    }

    /* ================= 4. PHARMACISTS ================= */
    function renderPharmacists(data, root) {
        root.innerHTML = `
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                <div><h1 class="h4 fw-bold mb-1">Pharmacist Profile Management</h1><p class="small text-muted mb-0">Add, edit, or update registered pharmacist credentials displayed on the public website.</p></div>
                <button type="button" id="addPharmBtn" class="btn btn-cc-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Add Pharmacist</button>
            </div>
            <div class="row g-3 mb-4">
                ${data.pharmacists.map((ph) => `
                    <div class="col-lg-6">
                        <div class="cc-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex gap-3 align-items-start">
                                <img src="${esc(ph.photo_data_url || '../assets/images/pharmacist-amit.jpg')}" alt="${esc(ph.full_name)}" class="rounded border object-fit-cover flex-shrink-0" style="width:88px;height:88px;">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div><h2 class="h5 fw-bold mb-0">${esc(ph.full_name)}</h2><div class="small text-success fw-semibold">${esc(ph.qualification)}</div></div>
                                        ${ph.is_primary ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Primary</span>' : ''}
                                    </div>
                                    <div class="small text-muted mt-2"><strong>Reg. No:</strong> <span class="tabular-nums">${esc(ph.registration_number)}</span></div>
                                    <div class="small text-muted">${esc(ph.pharmacy_association || '')}</div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-3">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-edit-ph="${ph.id}"><i class="fa-solid fa-pen me-1"></i> Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-del-ph="${ph.id}"><i class="fa-solid fa-trash me-1"></i> Delete</button>
                            </div>
                        </div>
                    </div>
                `).join('')}
            </div>
            <div id="pharmFormWrap" class="cc-card p-4 d-none"></div>
        `;

        function openForm(ph = null) {
            const wrap = document.getElementById('pharmFormWrap');
            wrap.classList.remove('d-none');
            wrap.innerHTML = `
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">${ph ? 'Edit Pharmacist Profile' : 'Add Pharmacist Profile'}</h2>
                <form id="pharmForm" class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input id="pfName" class="form-control" required value="${esc(ph?.full_name || '')}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Registration Number *</label><input id="pfReg" class="form-control" required value="${esc(ph?.registration_number || '')}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Qualification *</label><input id="pfQual" class="form-control" required value="${esc(ph?.qualification || '')}"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Designation</label><input id="pfDesig" class="form-control" value="${esc(ph?.designation || '')}"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Exp (Yrs)</label><input id="pfExp" type="number" class="form-control" value="${esc(ph?.experience_years || '')}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Pharmacy Association Details</label><input id="pfAssoc" class="form-control" value="${esc(ph?.pharmacy_association || '')}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Professional Profile</label><textarea id="pfBio" rows="3" class="form-control">${esc(ph?.professional_profile || '')}</textarea></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Profile Photograph</label><input id="pfPhoto" type="file" class="form-control" accept="image/*"></div>
                    <div class="col-md-6 d-flex flex-column justify-content-end gap-2">
                        <div class="form-check form-switch"><input id="pfPrimary" type="checkbox" class="form-check-input" ${ph?.is_primary ? 'checked' : ''}><label class="form-check-label small fw-semibold" for="pfPrimary">Primary Pharmacist</label></div>
                        <div class="form-check form-switch"><input id="pfActive" type="checkbox" class="form-check-input" ${ph ? (ph.is_active ? 'checked' : '') : 'checked'}><label class="form-check-label small fw-semibold" for="pfActive">Visible on Public Website</label></div>
                    </div>
                    <div class="col-12 d-flex gap-2"><button type="submit" class="btn btn-cc-primary btn-sm">Save Pharmacist</button><button type="button" id="pfCancel" class="btn btn-cc-outline btn-sm">Cancel</button></div>
                </form>
            `;
            document.getElementById('pfCancel').addEventListener('click', () => wrap.classList.add('d-none'));
            document.getElementById('pharmForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const file = document.getElementById('pfPhoto').files[0];
                const photoUrl = file ? await readFileAsDataUrl(file) : (ph?.photo_data_url || '');
                const current = S.load();
                const isPrimary = document.getElementById('pfPrimary').checked;
                if (isPrimary) current.pharmacists.forEach((x) => { x.is_primary = false; });

                const payload = {
                    id: ph ? ph.id : S.nextId(current.pharmacists),
                    full_name: document.getElementById('pfName').value.trim(),
                    registration_number: document.getElementById('pfReg').value.trim(),
                    qualification: document.getElementById('pfQual').value.trim(),
                    designation: document.getElementById('pfDesig').value.trim(),
                    experience_years: Number(document.getElementById('pfExp').value) || null,
                    pharmacy_association: document.getElementById('pfAssoc').value.trim(),
                    professional_profile: document.getElementById('pfBio').value.trim(),
                    photo_data_url: photoUrl,
                    is_primary: isPrimary,
                    is_active: document.getElementById('pfActive').checked
                };
                if (ph) {
                    const idx = current.pharmacists.findIndex((x) => x.id === ph.id);
                    if (idx !== -1) current.pharmacists[idx] = payload;
                } else {
                    current.pharmacists.push(payload);
                }
                current.storeProfile.last_website_updated_at = new Date().toISOString();
                S.save(current);
                showAlert('Pharmacist profile saved.');
                render();
            });
        }

        document.getElementById('addPharmBtn').addEventListener('click', () => openForm(null));
        root.querySelectorAll('[data-edit-ph]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const ph = data.pharmacists.find((x) => x.id === Number(btn.getAttribute('data-edit-ph')));
                if (ph) openForm(ph);
            });
        });
        root.querySelectorAll('[data-del-ph]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = Number(btn.getAttribute('data-del-ph'));
                if (!window.confirm('Delete this pharmacist profile?')) return;
                const current = S.load();
                current.pharmacists = current.pharmacists.filter((x) => x.id !== id);
                S.save(current);
                showAlert('Pharmacist profile deleted.');
                render();
            });
        });
    }

    /* ================= 5. MANAGE MEDICINES + CATEGORIES + CSV ================= */
    function renderMedicines(data, root) {
        const catMap = Object.fromEntries(data.categories.map((c) => [String(c.id), c.name]));

        root.innerHTML = `
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                <div><h1 class="h4 fw-bold mb-1">Manage Medicines</h1><p class="small text-muted mb-0">Add, edit, search, filter, and export/import demo inventory records.</p></div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="exportCsvBtn" class="btn btn-cc-outline btn-sm"><i class="fa-solid fa-file-csv me-1"></i> Export CSV</button>
                    <button type="button" id="addCatBtn" class="btn btn-cc-outline btn-sm"><i class="fa-solid fa-layer-group me-1"></i> Add Category</button>
                    <button type="button" id="addMedBtn" class="btn btn-cc-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Add Medicine</button>
                </div>
            </div>

            <div class="cc-card p-3 mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-lg-5"><label class="form-label small fw-semibold mb-1">Search</label><input id="amSearch" class="form-control" placeholder="Medicine name, generic salt, manufacturer..."></div>
                    <div class="col-md-5 col-lg-3"><label class="form-label small fw-semibold mb-1">Category</label><select id="amCat" class="form-select"><option value="">All Categories</option>${data.categories.map((c) => `<option value="${c.id}">${esc(c.name)}</option>`).join('')}</select></div>
                    <div class="col-md-4 col-lg-2"><label class="form-label small fw-semibold mb-1">Status</label><select id="amAvail" class="form-select"><option value="">All</option><option value="available">Available</option><option value="out_of_stock">Out of Stock</option></select></div>
                    <div class="col-md-3 col-lg-2"><button type="button" id="amReset" class="btn btn-cc-outline w-100">Reset</button></div>
                </div>
            </div>

            <div id="medFormWrap" class="cc-card p-4 mb-4 d-none"></div>

            <div class="cc-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table cc-table table-hover">
                        <thead><tr><th>Medicine Name</th><th>Generic Name</th><th>Category</th><th>Price (₹)</th><th>Qty</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                        <tbody id="amBody"></tbody>
                    </table>
                </div>
            </div>
        `;

        function drawRows() {
            const q = document.getElementById('amSearch').value.trim().toLowerCase();
            const cat = document.getElementById('amCat').value;
            const avail = document.getElementById('amAvail').value;
            const list = data.medicines.filter((m) => {
                if (q && !`${m.medicine_name} ${m.generic_name} ${m.manufacturer}`.toLowerCase().includes(q)) return false;
                if (cat && String(m.category_id) !== cat) return false;
                if (avail && m.availability_status !== avail) return false;
                return true;
            });

            document.getElementById('amBody').innerHTML = list.map((m) => `
                <tr>
                    <td><div class="fw-semibold text-dark">${esc(m.medicine_name)}</div><div class="small text-muted">${esc(m.pack_size || '')}</div></td>
                    <td class="small text-muted">${esc(m.generic_name)}</td>
                    <td class="small">${esc(catMap[String(m.category_id)] || 'General')}</td>
                    <td class="fw-semibold tabular-nums">₹${Number(m.price).toFixed(2)}</td>
                    <td class="small tabular-nums">${m.stock_quantity ?? '—'}</td>
                    <td>${S.statusBadgeHtml(m.availability_status)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary me-1" data-edit-med="${m.id}"><i class="fa-solid fa-pen"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-del-med="${m.id}"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
            `).join('') || '<tr><td colspan="7" class="text-center py-4 text-muted">No medicines found.</td></tr>';

            document.querySelectorAll('[data-edit-med]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const med = data.medicines.find((x) => x.id === Number(btn.getAttribute('data-edit-med')));
                    if (med) openMedForm(med);
                });
            });
            document.querySelectorAll('[data-del-med]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = Number(btn.getAttribute('data-del-med'));
                    const med = data.medicines.find((x) => x.id === id);
                    if (!med || !window.confirm(`Delete "${med.medicine_name}"?`)) return;
                    const current = S.load();
                    current.stockUpdates.unshift({
                        id: S.nextId(current.stockUpdates),
                        medicine_id: null,
                        medicine_name_snapshot: med.medicine_name,
                        action: 'deleted',
                        previous_status: med.availability_status,
                        new_status: null,
                        notes: 'Medicine removed from catalog.',
                        updated_by: current.admin.name,
                        created_at: new Date().toISOString()
                    });
                    current.medicines = current.medicines.filter((x) => x.id !== id);
                    current.storeProfile.last_website_updated_at = new Date().toISOString();
                    S.save(current);
                    showAlert(`Medicine "${med.medicine_name}" removed.`);
                    render();
                });
            });
        }

        function openMedForm(med = null) {
            const wrap = document.getElementById('medFormWrap');
            wrap.classList.remove('d-none');
            wrap.innerHTML = `
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">${med ? 'Edit Medicine' : 'Add New Medicine'}</h2>
                <form id="medForm" class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Medicine Name *</label><input id="mfName" class="form-control" required value="${esc(med?.medicine_name || '')}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Generic Name *</label><input id="mfGeneric" class="form-control" required value="${esc(med?.generic_name || '')}"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Category *</label><select id="mfCat" class="form-select" required>${data.categories.map((c) => `<option value="${c.id}" ${med?.category_id === c.id ? 'selected' : ''}>${esc(c.name)}</option>`).join('')}</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Manufacturer *</label><input id="mfMfg" class="form-control" required value="${esc(med?.manufacturer || '')}"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Pack Size</label><input id="mfPack" class="form-control" value="${esc(med?.pack_size || '')}"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Price MRP (₹) *</label><input id="mfPrice" type="number" step="0.01" min="0" class="form-control" required value="${esc(med?.price ?? '')}"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Stock Qty</label><input id="mfQty" type="number" min="0" class="form-control" value="${esc(med?.stock_quantity ?? '')}"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Availability *</label><select id="mfStatus" class="form-select" required><option value="available" ${med?.availability_status !== 'out_of_stock' ? 'selected' : ''}>Available</option><option value="out_of_stock" ${med?.availability_status === 'out_of_stock' ? 'selected' : ''}>Out of Stock</option></select></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">PTR / PTC (Optional)</label><div class="input-group"><input id="mfPtr" type="number" step="0.01" class="form-control" placeholder="PTR" value="${esc(med?.ptr ?? '')}"><input id="mfPtc" type="number" step="0.01" class="form-control" placeholder="PTC" value="${esc(med?.ptc ?? '')}"></div></div>
                    <div class="col-12 d-flex gap-2"><button type="submit" class="btn btn-cc-primary btn-sm">Save Medicine</button><button type="button" id="mfCancel" class="btn btn-cc-outline btn-sm">Cancel</button></div>
                </form>
            `;
            document.getElementById('mfCancel').addEventListener('click', () => wrap.classList.add('d-none'));
            document.getElementById('medForm').addEventListener('submit', (e) => {
                e.preventDefault();
                const current = S.load();
                const now = new Date().toISOString();
                const payload = {
                    id: med ? med.id : S.nextId(current.medicines),
                    category_id: Number(document.getElementById('mfCat').value),
                    medicine_name: document.getElementById('mfName').value.trim(),
                    generic_name: document.getElementById('mfGeneric').value.trim(),
                    manufacturer: document.getElementById('mfMfg').value.trim(),
                    pack_size: document.getElementById('mfPack').value.trim(),
                    price: Number(document.getElementById('mfPrice').value) || 0,
                    stock_quantity: document.getElementById('mfQty').value !== '' ? Number(document.getElementById('mfQty').value) : null,
                    availability_status: document.getElementById('mfStatus').value,
                    ptr: document.getElementById('mfPtr').value !== '' ? Number(document.getElementById('mfPtr').value) : null,
                    ptc: document.getElementById('mfPtc').value !== '' ? Number(document.getElementById('mfPtc').value) : null,
                    last_updated_at: now
                };
                if (med) {
                    const idx = current.medicines.findIndex((x) => x.id === med.id);
                    if (idx !== -1) current.medicines[idx] = payload;
                } else {
                    current.medicines.unshift(payload);
                }
                current.stockUpdates.unshift({
                    id: S.nextId(current.stockUpdates),
                    medicine_id: payload.id,
                    medicine_name_snapshot: payload.medicine_name,
                    action: med ? 'edited' : 'added',
                    previous_status: med ? med.availability_status : null,
                    new_status: payload.availability_status,
                    notes: med ? 'Medicine record updated.' : 'New medicine added to catalog.',
                    updated_by: current.admin.name,
                    created_at: now
                });
                current.storeProfile.last_website_updated_at = now;
                S.save(current);
                showAlert(`Medicine "${payload.medicine_name}" saved.`);
                render();
            });
        }

        document.getElementById('addMedBtn').addEventListener('click', () => openMedForm(null));
        document.getElementById('addCatBtn').addEventListener('click', () => {
            const name = window.prompt('Enter new medicine category name:');
            if (!name || !name.trim()) return;
            const current = S.load();
            current.categories.push({ id: S.nextId(current.categories), name: name.trim(), description: '' });
            S.save(current);
            showAlert(`Category "${name.trim()}" added.`);
            render();
        });
        document.getElementById('exportCsvBtn').addEventListener('click', () => {
            const rows = [['medicine_name', 'generic_name', 'category', 'manufacturer', 'pack_size', 'price', 'stock_quantity', 'availability_status']];
            data.medicines.forEach((m) => {
                rows.push([m.medicine_name, m.generic_name, catMap[String(m.category_id)] || 'General', m.manufacturer, m.pack_size || '', m.price, m.stock_quantity ?? '', m.availability_status]);
            });
            const csv = rows.map((r) => r.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'citycare-medicines-demo.csv';
            a.click();
            URL.revokeObjectURL(url);
        });

        ['amSearch', 'amCat', 'amAvail'].forEach((id) => {
            document.getElementById(id).addEventListener('input', drawRows);
            document.getElementById(id).addEventListener('change', drawRows);
        });
        document.getElementById('amReset').addEventListener('click', () => {
            document.getElementById('amSearch').value = '';
            document.getElementById('amCat').value = '';
            document.getElementById('amAvail').value = '';
            drawRows();
        });
        drawRows();
    }

    /* ================= 6. STOCK UPDATES ================= */
    function renderStockUpdates(data, root) {
        root.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h1 class="h4 fw-bold mb-1">Stock Updates</h1><p class="small text-muted mb-0">Quickly toggle availability or update internal quantities, and review the stock update log.</p></div>
                <a href="../medicines.html" target="_blank" class="btn btn-cc-outline btn-sm"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Stock Page</a>
            </div>
            <div class="cc-card overflow-hidden mb-4">
                <div class="p-3 border-bottom"><h2 class="h6 fw-bold mb-0">Quick Stock Status Update</h2></div>
                <div class="table-responsive">
                    <table class="table cc-table">
                        <thead><tr><th>Medicine</th><th>Current Status</th><th>New Status</th><th>Qty</th><th>Note</th><th class="text-end">Save</th></tr></thead>
                        <tbody>
                            ${data.medicines.slice(0, 12).map((m) => `
                                <tr>
                                    <td class="fw-semibold small">${esc(m.medicine_name)}</td>
                                    <td>${S.statusBadgeHtml(m.availability_status)}</td>
                                    <td><select id="su-st-${m.id}" class="form-select form-select-sm"><option value="available" ${m.availability_status === 'available' ? 'selected' : ''}>Available</option><option value="out_of_stock" ${m.availability_status === 'out_of_stock' ? 'selected' : ''}>Out of Stock</option></select></td>
                                    <td style="width:90px;"><input id="su-qty-${m.id}" type="number" min="0" class="form-control form-control-sm" value="${m.stock_quantity ?? ''}"></td>
                                    <td><input id="su-note-${m.id}" class="form-control form-control-sm" placeholder="Optional note"></td>
                                    <td class="text-end"><button type="button" class="btn btn-sm btn-cc-primary" data-save-su="${m.id}">Update</button></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="cc-card overflow-hidden">
                <div class="p-3 border-bottom"><h2 class="h6 fw-bold mb-0">Stock Update History</h2></div>
                <div class="table-responsive">
                    <table class="table cc-table">
                        <thead><tr><th>Date &amp; Time</th><th>Medicine</th><th>Action</th><th>New Status</th><th>Notes</th></tr></thead>
                        <tbody>
                            ${data.stockUpdates.slice(0, 15).map((u) => `
                                <tr>
                                    <td class="small text-muted tabular-nums">${S.formatDateTime(u.created_at)}</td>
                                    <td class="fw-semibold small">${esc(u.medicine_name_snapshot)}</td>
                                    <td class="small text-capitalize">${esc(String(u.action).replace(/_/g, ' '))}</td>
                                    <td>${u.new_status ? S.statusBadgeHtml(u.new_status) : '<span class="badge text-bg-light border">Removed</span>'}</td>
                                    <td class="small text-muted">${esc(u.notes || '')}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        root.querySelectorAll('[data-save-su]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = Number(btn.getAttribute('data-save-su'));
                const current = S.load();
                const med = current.medicines.find((m) => m.id === id);
                if (!med) return;
                const newStatus = document.getElementById(`su-st-${id}`).value;
                const qtyVal = document.getElementById(`su-qty-${id}`).value;
                const note = document.getElementById(`su-note-${id}`).value.trim() || 'Quick stock status update.';
                const now = new Date().toISOString();

                const prevStatus = med.availability_status;
                med.availability_status = newStatus;
                if (qtyVal !== '') med.stock_quantity = Number(qtyVal);
                med.last_updated_at = now;

                current.stockUpdates.unshift({
                    id: S.nextId(current.stockUpdates),
                    medicine_id: med.id,
                    medicine_name_snapshot: med.medicine_name,
                    action: prevStatus !== newStatus ? 'status_updated' : 'stock_updated',
                    previous_status: prevStatus,
                    new_status: newStatus,
                    notes: note,
                    updated_by: current.admin.name,
                    created_at: now
                });
                current.storeProfile.last_website_updated_at = now;
                S.save(current);
                showAlert(`Stock updated for "${med.medicine_name}".`);
                render();
            });
        });
    }

    /* ================= 7. COMPLIANCE CHECKLIST ================= */
    function renderCompliance(data, root) {
        root.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h1 class="h4 fw-bold mb-1">Digital Compliance Checklist</h1><p class="small text-muted mb-0">Internal pharmacy readiness checklist (Demo self-audit tool — not an official regulatory certification).</p></div>
            </div>
            <div class="cc-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table cc-table">
                        <thead><tr><th>Check Item</th><th>Status</th><th>Last Checked</th><th>Remarks</th><th class="text-end">Save</th></tr></thead>
                        <tbody>
                            ${data.complianceChecks.map((c) => `
                                <tr>
                                    <td><div class="fw-semibold small text-dark">${esc(c.title)}</div><div class="text-muted" style="font-size:0.78rem;">${esc(c.category)}</div></td>
                                    <td><select id="cc-st-${c.id}" class="form-select form-select-sm"><option value="compliant" ${c.status === 'compliant' ? 'selected' : ''}>Compliant</option><option value="attention_needed" ${c.status === 'attention_needed' ? 'selected' : ''}>Attention Needed</option><option value="pending" ${c.status === 'pending' ? 'selected' : ''}>Pending</option></select></td>
                                    <td class="small tabular-nums">${S.formatDate(c.last_checked_at)}</td>
                                    <td><input id="cc-rem-${c.id}" class="form-control form-control-sm" value="${esc(c.remarks || '')}"></td>
                                    <td class="text-end"><button type="button" class="btn btn-sm btn-cc-primary" data-save-cc="${c.id}"><i class="fa-solid fa-check"></i></button></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        root.querySelectorAll('[data-save-cc]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = Number(btn.getAttribute('data-save-cc'));
                const current = S.load();
                const item = current.complianceChecks.find((c) => c.id === id);
                if (!item) return;
                item.status = document.getElementById(`cc-st-${id}`).value;
                item.remarks = document.getElementById(`cc-rem-${id}`).value.trim();
                item.last_checked_at = new Date().toISOString().slice(0, 10);
                S.save(current);
                showAlert(`Checklist item "${item.title}" updated.`);
                render();
            });
        });
    }

    /* ================= 8. CUSTOMER INQUIRIES ================= */
    function renderInquiries(data, root) {
        root.innerHTML = `
            <div class="mb-4"><h1 class="h4 fw-bold mb-1">Customer Inquiries</h1><p class="small text-muted mb-0">General inquiries submitted through the public Contact page.</p></div>
            <div class="d-grid gap-3">
                ${data.inquiries.map((inq) => `
                    <div class="cc-card p-4">
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                            <div>
                                <div class="fw-bold">${esc(inq.subject)} <span class="badge text-bg-light border ms-2 text-uppercase">${esc(inq.status)}</span></div>
                                <div class="small text-muted">${esc(inq.name)} · ${esc(inq.phone)} · ${S.formatDateTime(inq.created_at)}</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-del-inq="${inq.id}"><i class="fa-solid fa-trash"></i></button>
                        </div>
                        <p class="small mb-3">${esc(inq.message)}</p>
                        <div class="row g-2 align-items-end bg-light p-2 rounded border">
                            <div class="col-md-3"><select id="iq-st-${inq.id}" class="form-select form-select-sm"><option value="new" ${inq.status === 'new' ? 'selected' : ''}>New</option><option value="reviewed" ${inq.status === 'reviewed' ? 'selected' : ''}>Reviewed</option><option value="resolved" ${inq.status === 'resolved' ? 'selected' : ''}>Resolved</option></select></div>
                            <div class="col-md-7"><input id="iq-note-${inq.id}" class="form-control form-control-sm" value="${esc(inq.admin_notes || '')}" placeholder="Internal notes..."></div>
                            <div class="col-md-2"><button type="button" class="btn btn-sm btn-cc-primary w-100" data-save-inq="${inq.id}">Save</button></div>
                        </div>
                    </div>
                `).join('') || '<div class="cc-card p-5 text-center text-muted">No inquiries found.</div>'}
            </div>
        `;
        root.querySelectorAll('[data-save-inq]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = Number(btn.getAttribute('data-save-inq'));
                const current = S.load();
                const inq = current.inquiries.find((i) => i.id === id);
                if (!inq) return;
                inq.status = document.getElementById(`iq-st-${id}`).value;
                inq.admin_notes = document.getElementById(`iq-note-${id}`).value.trim();
                S.save(current);
                showAlert('Inquiry updated.');
                render();
            });
        });
        root.querySelectorAll('[data-del-inq]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = Number(btn.getAttribute('data-del-inq'));
                if (!window.confirm('Delete this inquiry?')) return;
                const current = S.load();
                current.inquiries = current.inquiries.filter((i) => i.id !== id);
                S.save(current);
                showAlert('Inquiry deleted.');
                render();
            });
        });
    }

    /* ================= 9. QR CODE GENERATOR ================= */
    function renderQrCode(data, root) {
        const origin = window.location.origin === 'null' ? 'https://citycare-demo.in' : window.location.origin;
        const presets = {
            home: { label: 'Store Homepage', url: `${origin}/index.html` },
            medicines: { label: 'Medicine Availability Catalog', url: `${origin}/medicines.html` },
            drug_license: { label: 'Drug License & Compliance Info', url: `${origin}/drug-license.html` },
            pharmacist: { label: 'Registered Pharmacist Profile', url: `${origin}/pharmacist.html` },
            contact: { label: 'Contact & Store Directions', url: `${origin}/contact.html` }
        };
        const lic = data.licenses.find((l) => l.is_active);
        const pharm = data.pharmacists.find((p) => p.is_active && p.is_primary);

        root.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                <div><h1 class="h4 fw-bold mb-1">QR Code Generator</h1><p class="small text-muted mb-0">Generate and download printable QR codes for store counters and compliance boards.</p></div>
                <button type="button" onclick="window.print()" class="btn btn-cc-outline btn-sm"><i class="fa-solid fa-print me-1"></i> Print Counter Card</button>
            </div>
            <div class="row g-4">
                <div class="col-lg-5 no-print">
                    <div class="cc-card p-4">
                        <label class="form-label small fw-semibold">Select Store Page</label>
                        <select id="qrPreset" class="form-select mb-3">
                            ${Object.entries(presets).map(([k, v]) => `<option value="${k}">${esc(v.label)}</option>`).join('')}
                            <option value="custom">Custom URL</option>
                        </select>
                        <div id="qrCustomWrap" class="mb-3 d-none">
                            <label class="form-label small fw-semibold">Custom URL</label>
                            <input id="qrCustomUrl" type="url" class="form-control" placeholder="https://example.com">
                        </div>
                        <button type="button" id="qrGenBtn" class="btn btn-cc-primary w-100"><i class="fa-solid fa-qrcode me-1"></i> Generate QR Code</button>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="cc-card p-4 p-md-5 text-center bg-white">
                        <div class="fw-bold font-heading text-dark mb-1">${esc(data.storeProfile.store_name)}</div>
                        <h2 id="qrCardTitle" class="h5 fw-bold mb-1">${esc(presets.home.label)}</h2>
                        <p class="small text-muted mb-3">${esc(data.storeProfile.address)}</p>
                        <div id="qrCanvasBox" class="d-inline-block p-3 border rounded bg-white cc-qr-box mb-3"></div>
                        <div id="qrUrlText" class="small text-muted text-break mb-3"></div>
                        <div class="row g-2 text-start border-top pt-3 mb-4 small">
                            <div class="col-sm-6"><div class="text-muted">Drug License (Sample)</div><div class="fw-semibold text-dark tabular-nums">${esc(lic?.license_number || 'DEMO-UP-LKO-20-2026')}</div></div>
                            <div class="col-sm-6"><div class="text-muted">Registered Pharmacist</div><div class="fw-semibold text-dark">${esc(pharm?.full_name || 'Amit Sharma')} (${esc(pharm?.registration_number || 'DEMO-UP-2026-001')})</div></div>
                        </div>
                        <button type="button" id="qrDownloadPng" class="btn btn-cc-primary btn-sm no-print"><i class="fa-solid fa-download me-1"></i> Download PNG</button>
                    </div>
                </div>
            </div>
        `;

        function drawQr() {
            const sel = document.getElementById('qrPreset').value;
            const customWrap = document.getElementById('qrCustomWrap');
            customWrap.classList.toggle('d-none', sel !== 'custom');
            const targetUrl = sel === 'custom' ? (document.getElementById('qrCustomUrl').value.trim() || presets.home.url) : presets[sel].url;
            const title = sel === 'custom' ? 'Custom Store Link' : presets[sel].label;

            document.getElementById('qrCardTitle').textContent = title;
            document.getElementById('qrUrlText').textContent = targetUrl;
            const box = document.getElementById('qrCanvasBox');
            box.innerHTML = '';
            if (window.QRCode) {
                new window.QRCode(box, { text: targetUrl, width: 200, height: 200, colorDark: '#172B3C', colorLight: '#ffffff' });
            }
        }

        document.getElementById('qrPreset').addEventListener('change', drawQr);
        document.getElementById('qrGenBtn').addEventListener('click', drawQr);
        document.getElementById('qrDownloadPng').addEventListener('click', () => {
            const img = document.querySelector('#qrCanvasBox img');
            const canvas = document.querySelector('#qrCanvasBox canvas');
            const dataUrl = img ? img.src : (canvas ? canvas.toDataURL('image/png') : '');
            if (!dataUrl) return;
            const a = document.createElement('a');
            a.href = dataUrl;
            a.download = 'citycare-qr.png';
            a.click();
        });
        drawQr();
    }

    /* ================= 10. WEBSITE PREVIEW ================= */
    function renderPreview(data, root) {
        root.innerHTML = `
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                <div><h1 class="h4 fw-bold mb-1">Public Website Preview</h1><p class="small text-muted mb-0">Inspect the live public portal across desktop, tablet, and mobile viewports.</p></div>
                <div class="d-flex gap-2">
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-secondary active" data-pw="100%">Desktop</button>
                        <button type="button" class="btn btn-outline-secondary" data-pw="768px">Tablet</button>
                        <button type="button" class="btn btn-outline-secondary" data-pw="390px">Mobile</button>
                    </div>
                    <a href="../index.html" target="_blank" class="btn btn-cc-primary btn-sm">Open in New Tab</a>
                </div>
            </div>
            <div class="cc-card p-3 bg-light text-center">
                <iframe id="previewIframe" src="../index.html" title="Public Website Preview" class="border rounded bg-white mx-auto d-block" style="width:100%;height:74vh;transition:width 0.2s ease;"></iframe>
            </div>
        `;
        root.querySelectorAll('[data-pw]').forEach((btn) => {
            btn.addEventListener('click', () => {
                root.querySelectorAll('[data-pw]').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById('previewIframe').style.width = btn.getAttribute('data-pw');
            });
        });
    }

    /* ================= 11. CHANGE PASSWORD ================= */
    function renderPassword(data, root) {
        root.innerHTML = `
            <div class="mb-4"><h1 class="h4 fw-bold mb-1">Change Administrator Password</h1><p class="small text-muted mb-0">Update your login credentials for this browser demo session.</p></div>
            <div class="row"><div class="col-lg-6"><div class="cc-card p-4">
                <form id="changePassForm">
                    <div class="mb-3"><label class="form-label small fw-semibold">Current Password *</label><input id="cpOld" type="password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">New Password *</label><input id="cpNew" type="password" class="form-control" required minlength="8"></div>
                    <div class="mb-4"><label class="form-label small fw-semibold">Confirm New Password *</label><input id="cpConfirm" type="password" class="form-control" required minlength="8"></div>
                    <button type="submit" class="btn btn-cc-primary"><i class="fa-solid fa-key me-1"></i> Update Password</button>
                </form>
            </div></div></div>
        `;
        document.getElementById('changePassForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const current = S.load();
            const oldP = document.getElementById('cpOld').value;
            const newP = document.getElementById('cpNew').value;
            const confP = document.getElementById('cpConfirm').value;

            if (oldP !== current.admin.password) return showAlert('Current password is incorrect.', 'danger');
            if (newP !== confP) return showAlert('New password confirmation does not match.', 'danger');
            current.admin.password = newP;
            S.save(current);
            e.target.reset();
            showAlert('Your administrator password has been updated.');
        });
    }

    function render() {
        destroyCharts();
        const data = S.load();
        syncSidebarState(data);
        const root = document.getElementById('adminContent');
        if (!root) return;

        if (currentSection === 'dashboard') renderDashboard(data, root);
        else if (currentSection === 'store-profile') renderStoreProfile(data, root);
        else if (currentSection === 'licenses') renderLicenses(data, root);
        else if (currentSection === 'pharmacists') renderPharmacists(data, root);
        else if (currentSection === 'medicines') renderMedicines(data, root);
        else if (currentSection === 'stock-updates') renderStockUpdates(data, root);
        else if (currentSection === 'compliance') renderCompliance(data, root);
        else if (currentSection === 'inquiries') renderInquiries(data, root);
        else if (currentSection === 'qr-code') renderQrCode(data, root);
        else if (currentSection === 'preview') renderPreview(data, root);
        else if (currentSection === 'password') renderPassword(data, root);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const adminBody = document.getElementById('adminBody');
        sidebarToggle?.addEventListener('click', () => {
            if (window.innerWidth < 992) adminBody.classList.toggle('sidebar-open');
            else adminBody.classList.toggle('sidebar-collapsed');
        });

        document.querySelectorAll('.cc-sidebar-link[data-section]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (window.innerWidth < 992) adminBody.classList.remove('sidebar-open');
                navigate(btn.getAttribute('data-section'));
            });
        });

        const doLogout = () => {
            S.setAdminLoggedIn(false);
            window.location.href = 'login.html';
        };
        document.getElementById('topbarLogoutBtn')?.addEventListener('click', doLogout);
        document.getElementById('sidebarLogoutBtn')?.addEventListener('click', doLogout);
        document.getElementById('resetDemoBtn')?.addEventListener('click', () => {
            if (!window.confirm('Reset all demo data back to initial CityCare defaults?')) return;
            S.resetDemoData();
            showAlert('Demo data reset to defaults.');
            render();
        });

        render();
    });
})(window, document);
