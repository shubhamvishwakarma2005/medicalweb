(function (window, document) {
    'use strict';

    const S = window.CityCareStore;
    const esc = S.escapeHtml;

    function telHref(phone) {
        return 'tel:' + String(phone || '+919876543210').replace(/[^\d+]/g, '');
    }

    function waHref(wa, phone) {
        return 'https://wa.me/' + String(wa || phone || '919876543210').replace(/\D/g, '');
    }

    function formattedHours(profile) {
        return `${profile.business_days || 'Monday – Sunday'}, ${profile.opening_time || '9:00 AM'} – ${profile.closing_time || '10:00 PM'}`;
    }

    function renderHeader(data, activePage) {
        const container = document.getElementById('publicHeader');
        if (!container) return;

        const p = data.storeProfile;
        const logoHtml = p.logo_data_url
            ? `<img src="${esc(p.logo_data_url)}" alt="${esc(p.store_name)} Logo" class="cc-brand-logo-img">`
            : `<span class="cc-brand-mark" aria-hidden="true"><i class="fa-solid fa-notes-medical"></i></span>`;

        const navItems = [
            { id: 'home', label: 'Home', href: 'index.html' },
            { id: 'about', label: 'About Us', href: 'about.html' },
            { id: 'medicines', label: 'Medicines', href: 'medicines.html' },
            { id: 'drug-license', label: 'Drug License', href: 'drug-license.html' },
            { id: 'pharmacist', label: 'Pharmacist', href: 'pharmacist.html' },
            { id: 'contact', label: 'Contact', href: 'contact.html' }
        ];

        container.innerHTML = `
            <div class="cc-utility-bar d-none d-md-block">
                <div class="container">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <span class="cc-demo-pill"><i class="fa-solid fa-circle-info"></i> Demo Sample Data</span>
                            <span><i class="fa-regular fa-clock me-1"></i> ${esc(formattedHours(p))}</span>
                            <span class="d-none d-lg-inline"><i class="fa-solid fa-location-dot me-1"></i> ${esc(p.address)}</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <a href="${telHref(p.phone)}"><i class="fa-solid fa-phone me-1"></i> ${esc(p.phone)}</a>
                            <a href="admin/login.html" class="text-white-50"><i class="fa-solid fa-lock me-1"></i> Admin Portal</a>
                        </div>
                    </div>
                </div>
            </div>
            <header class="cc-navbar sticky-top">
                <div class="container">
                    <nav class="navbar navbar-expand-lg p-0" aria-label="Primary Navigation">
                        <a class="navbar-brand d-flex align-items-center gap-2 me-3" href="index.html">
                            ${logoHtml}
                            <div>
                                <div class="cc-brand-name">${esc(p.store_name)}</div>
                                <div class="cc-brand-tagline d-none d-sm-block">${esc(p.tagline)}</div>
                            </div>
                        </a>
                        <button class="navbar-toggler border" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbarNav"
                                aria-controls="publicNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="publicNavbarNav">
                            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                                ${navItems.map((item) => `
                                    <li class="nav-item">
                                        <a class="nav-link ${activePage === item.id ? 'active' : ''}" href="${item.href}">${item.label}</a>
                                    </li>
                                `).join('')}
                                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                                    <a href="${telHref(p.phone)}" class="btn btn-cc-primary btn-sm w-100 w-lg-auto">
                                        <i class="fa-solid fa-phone me-1"></i> Call Now
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </header>
        `;
    }

    function renderFooter(data) {
        const container = document.getElementById('publicFooter');
        if (!container) return;

        const p = data.storeProfile;
        container.innerHTML = `
            <footer class="cc-footer pt-5 pb-4 mt-auto">
                <div class="container">
                    <div class="row g-4 pb-4">
                        <div class="col-lg-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="cc-brand-mark"><i class="fa-solid fa-notes-medical"></i></span>
                                <div>
                                    <div class="text-white fw-bold font-heading">${esc(p.store_name)}</div>
                                    <div class="small text-white-50">${esc(p.tagline)}</div>
                                </div>
                            </div>
                            <p class="small mb-3">
                                A demonstration retail pharmacy website and digital compliance showcase presenting store profile,
                                sample drug license records, registered pharmacist credentials, and medicine availability data.
                            </p>
                            <span class="cc-demo-pill"><i class="fa-solid fa-flask"></i> Demo Sample Data Only</span>
                        </div>
                        <div class="col-sm-6 col-lg-2">
                            <h6>Quick Links</h6>
                            <ul class="list-unstyled d-grid gap-2 small">
                                <li><a href="index.html">Home</a></li>
                                <li><a href="about.html">About Us</a></li>
                                <li><a href="medicines.html">Medicine Stock</a></li>
                                <li><a href="drug-license.html">Drug License</a></li>
                                <li><a href="pharmacist.html">Pharmacist Profile</a></li>
                                <li><a href="contact.html">Contact Store</a></li>
                            </ul>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <h6>Store Information</h6>
                            <ul class="list-unstyled d-grid gap-2 small">
                                <li><i class="fa-solid fa-user-tie me-2 text-success"></i> Proprietor: ${esc(p.owner_name)}</li>
                                <li><i class="fa-solid fa-location-dot me-2 text-success"></i> ${esc(p.address)}</li>
                                <li><i class="fa-regular fa-clock me-2 text-success"></i> ${esc(formattedHours(p))}</li>
                                <li><i class="fa-solid fa-shield-halved me-2 text-success"></i> <a href="admin/login.html">Store Admin Login</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-3">
                            <h6>Direct Contact</h6>
                            <ul class="list-unstyled d-grid gap-2 small mb-3">
                                <li><a href="${telHref(p.phone)}"><i class="fa-solid fa-phone me-2 text-success"></i> ${esc(p.phone)}</a></li>
                                <li><a href="${waHref(p.whatsapp_number, p.phone)}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp me-2 text-success"></i> WhatsApp Store Desk</a></li>
                                <li><a href="mailto:${esc(p.email)}"><i class="fa-regular fa-envelope me-2 text-success"></i> ${esc(p.email)}</a></li>
                            </ul>
                            <a href="contact.html" class="btn btn-outline-light btn-sm">
                                <i class="fa-solid fa-map-location-dot me-1"></i> Store Directions
                            </a>
                        </div>
                    </div>
                    <div class="cc-footer-bottom pt-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                        <div>&copy; ${new Date().getFullYear()} ${esc(p.store_name)}. Demonstration system — all store details, licenses, medicines, and contacts are fictional DEMO SAMPLE DATA.</div>
                        <div>No online sales, payments, or prescription uploads are processed on this site.</div>
                    </div>
                </div>
            </footer>
        `;
    }

    function initHome(data) {
        const p = data.storeProfile;
        const activeLicenses = data.licenses.filter((l) => l.is_active);
        const primaryPharmacist = data.pharmacists.find((ph) => ph.is_active && ph.is_primary) || data.pharmacists.find((ph) => ph.is_active);
        const availableCount = data.medicines.filter((m) => m.availability_status === 'available').length;
        const latestUpdate = data.medicines.reduce((max, m) => (!max || m.last_updated_at > max ? m.last_updated_at : max), null);

        const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        setText('heroStoreKicker', `${p.store_name} · Lucknow`);
        setText('heroHours', formattedHours(p));
        const heroPhone = document.getElementById('heroPhone');
        if (heroPhone) {
            heroPhone.textContent = p.phone;
            heroPhone.href = telHref(p.phone);
        }

        setText('sumStoreName', p.store_name);
        setText('sumOwnerName', `Proprietor: ${p.owner_name}`);
        setText('sumAddress', p.address);
        setText('sumDays', p.business_days);
        setText('sumTimings', `${p.opening_time} – ${p.closing_time}`);
        setText('sumCatalogCount', `${availableCount} / ${data.medicines.length} Available`);
        setText('sumCategoryCount', `Across ${data.categories.length} therapeutic categories`);
        setText('whyStoreName', `Why Families Trust ${p.store_name}`);

        const licPreview = document.getElementById('homeLicensesPreview');
        if (licPreview) {
            licPreview.innerHTML = activeLicenses.slice(0, 2).map((l) => `
                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-semibold text-dark small">${esc(l.license_type)}</span>
                        <span class="badge bg-white text-dark border tabular-nums">${esc(l.license_number)}</span>
                    </div>
                    <div class="small text-muted">
                        Holder: ${esc(l.license_holder_name)}${l.valid_until ? ' · Valid until ' + S.formatDate(l.valid_until) : ''}
                    </div>
                </div>
            `).join('') || '<p class="small text-muted">No active demo license records configured.</p>';
        }

        const pharmPreview = document.getElementById('homePharmacistPreview');
        if (pharmPreview) {
            if (primaryPharmacist) {
                const photo = primaryPharmacist.photo_data_url || 'assets/images/pharmacist-amit.jpg';
                const bio = String(primaryPharmacist.professional_profile || '').slice(0, 145) + '...';
                pharmPreview.innerHTML = `
                    <div class="d-flex flex-column flex-sm-row gap-3 align-items-start">
                        <img src="${esc(photo)}" alt="${esc(primaryPharmacist.full_name)}"
                             class="rounded border object-fit-cover flex-shrink-0" style="width:112px;height:112px;">
                        <div>
                            <h3 class="h5 fw-bold mb-1">${esc(primaryPharmacist.full_name)}</h3>
                            <div class="small text-success fw-semibold mb-2">${esc(primaryPharmacist.qualification)}</div>
                            <div class="small text-muted mb-1"><strong>Reg. No:</strong> <span class="tabular-nums">${esc(primaryPharmacist.registration_number)}</span></div>
                            ${primaryPharmacist.pharmacy_association ? `<div class="small text-muted mb-2">${esc(primaryPharmacist.pharmacy_association)}</div>` : ''}
                            <p class="small text-muted mb-0">${esc(bio)}</p>
                        </div>
                    </div>
                `;
            } else {
                pharmPreview.innerHTML = '<p class="small text-muted">Pharmacist profile information is not available.</p>';
            }
        }

        const latestEl = document.getElementById('homeLatestStockUpdate');
        if (latestEl && latestUpdate) {
            latestEl.innerHTML = `Latest update: <strong>${S.formatDateTime(latestUpdate)}</strong>`;
        }

        const catMap = Object.fromEntries(data.categories.map((c) => [c.id, c.name]));
        const medBody = document.getElementById('homeMedicinesBody');
        if (medBody) {
            const featured = [...data.medicines].sort((a, b) => (b.last_updated_at || '').localeCompare(a.last_updated_at || '')).slice(0, 6);
            medBody.innerHTML = featured.map((m) => `
                <tr>
                    <td>
                        <div class="fw-semibold text-dark">${esc(m.medicine_name)}</div>
                        ${m.pack_size ? `<div class="small text-muted">${esc(m.pack_size)}</div>` : ''}
                    </td>
                    <td class="text-muted">${esc(m.generic_name)}</td>
                    <td>${esc(catMap[m.category_id] || 'General')}</td>
                    <td class="fw-semibold tabular-nums">₹${Number(m.price).toFixed(2)}</td>
                    <td>${S.statusBadgeHtml(m.availability_status)}</td>
                </tr>
            `).join('');
        }

        setText('ctaAddress', p.address);
        setText('ctaHours', formattedHours(p));
        const ctaCall = document.getElementById('ctaCallBtn');
        if (ctaCall) {
            ctaCall.href = telHref(p.phone);
            ctaCall.innerHTML = `<i class="fa-solid fa-phone me-1"></i> Call ${esc(p.phone)}`;
        }
        const ctaWa = document.getElementById('ctaWaBtn');
        if (ctaWa) ctaWa.href = waHref(p.whatsapp_number, p.phone);
        const ctaDir = document.getElementById('ctaDirectionsBtn');
        if (ctaDir) ctaDir.href = p.google_maps_directions_url || 'contact.html';
        const mapFrame = document.getElementById('homeMapFrame');
        if (mapFrame) mapFrame.src = p.google_maps_embed_url;
    }

    function initAbout(data) {
        const p = data.storeProfile;
        const pharm = data.pharmacists.find((ph) => ph.is_active && ph.is_primary) || data.pharmacists.find((ph) => ph.is_active);
        const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };

        set('aboutTitle', `About ${p.store_name}`);
        set('aboutTagline', p.tagline);
        set('aboutIntroText', p.about_intro);
        set('aboutCommitmentText', p.commitment_text);
        set('aboutStoreName', p.store_name);
        set('aboutOwnerName', p.owner_name);
        set('aboutPharmName', pharm ? pharm.full_name : 'Amit Sharma');
        set('aboutPharmReg', pharm ? pharm.registration_number : 'DEMO-UP-2026-001');
        set('aboutHours', formattedHours(p));
        set('aboutAddress', p.address);

        const phoneEl = document.getElementById('aboutPhone');
        if (phoneEl) { phoneEl.textContent = p.phone; phoneEl.href = telHref(p.phone); }
        const emailEl = document.getElementById('aboutEmail');
        if (emailEl) { emailEl.textContent = p.email; emailEl.href = `mailto:${p.email}`; }

        set('aboutMedCount', data.medicines.length);
        set('aboutCatCount', data.categories.length);
        set('aboutLicCount', data.licenses.filter((l) => l.is_active).length);
    }

    function initDrugLicense(data) {
        const container = document.getElementById('drugLicenseCards');
        if (!container) return;
        const active = data.licenses.filter((l) => l.is_active);

        if (active.length === 0) {
            container.innerHTML = '<div class="col-12"><div class="cc-card p-5 text-center text-muted">No active drug license records are currently listed.</div></div>';
            return;
        }

        container.innerHTML = active.map((l) => `
            <div class="col-lg-6">
                <div class="cc-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
                        <div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">${esc(l.license_type)}</span>
                            <h2 class="h5 fw-bold mb-0 tabular-nums">${esc(l.license_number)}</h2>
                        </div>
                        <span class="badge text-bg-light border text-secondary">Demo Sample</span>
                    </div>
                    <div class="cc-kv-row"><span class="cc-kv-label">Pharmacy Name</span><span class="cc-kv-value">${esc(l.pharmacy_name)}</span></div>
                    <div class="cc-kv-row"><span class="cc-kv-label">License Holder Name</span><span class="cc-kv-value">${esc(l.license_holder_name)}</span></div>
                    <div class="cc-kv-row"><span class="cc-kv-label">Drug License Number</span><span class="cc-kv-value tabular-nums">${esc(l.license_number)}</span></div>
                    <div class="cc-kv-row"><span class="cc-kv-label">License Type</span><span class="cc-kv-value">${esc(l.license_type)}</span></div>
                    <div class="cc-kv-row"><span class="cc-kv-label">Store Address</span><span class="cc-kv-value">${esc(l.store_address)}</span></div>
                    ${l.issuing_authority ? `<div class="cc-kv-row"><span class="cc-kv-label">Issuing Authority</span><span class="cc-kv-value">${esc(l.issuing_authority)}</span></div>` : ''}
                    ${(l.issue_date || l.valid_until) ? `<div class="cc-kv-row"><span class="cc-kv-label">License Validity</span><span class="cc-kv-value tabular-nums">${S.formatDate(l.issue_date)} &ndash; ${S.formatDate(l.valid_until)}</span></div>` : ''}
                    ${l.notes ? `<div class="mt-3 p-3 bg-light rounded border small text-muted">${esc(l.notes)}</div>` : ''}
                    ${l.document_data_url ? `<div class="mt-3 pt-2"><a href="${esc(l.document_data_url)}" download="${esc(l.document_name || 'license-document')}" class="btn btn-cc-outline btn-sm"><i class="fa-solid fa-file-arrow-down me-1"></i> View Uploaded Document</a></div>` : ''}
                </div>
            </div>
        `).join('');
    }

    function initPharmacist(data) {
        const container = document.getElementById('pharmacistProfilesList');
        if (!container) return;
        const list = data.pharmacists.filter((p) => p.is_active).sort((a, b) => (b.is_primary ? 1 : 0) - (a.is_primary ? 1 : 0));

        if (list.length === 0) {
            container.innerHTML = '<div class="cc-card p-5 text-center text-muted">No pharmacist profiles are currently available.</div>';
            return;
        }

        container.innerHTML = list.map((ph) => `
            <div class="cc-card p-4 p-lg-5 mb-4 bg-white">
                <div class="row g-4 align-items-start">
                    <div class="col-md-4 col-lg-3 text-center text-md-start">
                        <img src="${esc(ph.photo_data_url || 'assets/images/pharmacist-amit.jpg')}" alt="${esc(ph.full_name)}" class="cc-pharmacist-photo mb-3">
                        ${ph.is_primary ? '<div><span class="badge bg-success-subtle text-success border border-success-subtle">Primary Pharmacist-in-Charge</span></div>' : ''}
                    </div>
                    <div class="col-md-8 col-lg-9">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
                            <div>
                                <h2 class="h3 fw-bold mb-1">${esc(ph.full_name)}</h2>
                                <div class="text-success fw-semibold">${esc(ph.qualification)}</div>
                                ${ph.designation ? `<div class="small text-muted mt-1">${esc(ph.designation)}</div>` : ''}
                            </div>
                            <div class="text-md-end">
                                <div class="small text-muted">Registration Number</div>
                                <div class="fw-bold text-dark tabular-nums">${esc(ph.registration_number)}</div>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="p-3 bg-light rounded border h-100">
                                    <div class="small text-muted mb-1">Pharmacy Association Details</div>
                                    <div class="fw-semibold text-dark small">${esc(ph.pharmacy_association || 'State Pharmacy Council (Demo Entry)')}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-light rounded border h-100">
                                    <div class="small text-muted mb-1">Associated Pharmacy</div>
                                    <div class="fw-semibold text-dark small">${esc(data.storeProfile.store_name)}${ph.experience_years ? ` · ${ph.experience_years} Years Experience` : ''}</div>
                                </div>
                            </div>
                        </div>
                        <h3 class="h6 fw-bold text-uppercase text-muted mb-2">Professional Profile</h3>
                        <p class="text-muted mb-0">${esc(ph.professional_profile)}</p>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function initMedicines(data) {
        const searchEl = document.getElementById('medSearch');
        const catEl = document.getElementById('medCategory');
        const availEl = document.getElementById('medAvailability');
        const resetBtn = document.getElementById('medResetBtn');
        const tbody = document.getElementById('medicinesTableBody');
        const theadRow = document.getElementById('medicinesTableHeadRow');
        const paginationWrap = document.getElementById('medicinesPagination');
        const paginationInfo = document.getElementById('medicinesPaginationInfo');

        const isHospital = Boolean(data.storeProfile.is_hospital_pharmacy);
        const catMap = Object.fromEntries(data.categories.map((c) => [String(c.id), c.name]));

        if (catEl) {
            catEl.innerHTML = '<option value="">All Categories</option>' +
                data.categories.map((c) => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
        }

        if (theadRow) {
            theadRow.innerHTML = `
                <th>Medicine Name</th>
                <th>Generic Name</th>
                <th>Category</th>
                <th>Manufacturer</th>
                <th>Price (MRP)</th>
                ${isHospital ? '<th>PTR</th><th>PTC</th>' : ''}
                <th>Availability</th>
                <th>Last Updated</th>
            `;
        }

        const total = data.medicines.length;
        const availCount = data.medicines.filter((m) => m.availability_status === 'available').length;
        const oosCount = total - availCount;
        const latest = data.medicines.reduce((max, m) => (!max || m.last_updated_at > max ? m.last_updated_at : max), null);

        document.getElementById('medTotalCount').textContent = total;
        document.getElementById('medAvailCount').textContent = availCount;
        document.getElementById('medOosCount').textContent = oosCount;
        document.getElementById('medLatestUpdate').textContent = latest ? S.formatDateTime(latest) : 'Not recorded';

        let currentPage = 1;
        const perPage = 12;

        function renderTable() {
            const q = (searchEl?.value || '').trim().toLowerCase();
            const cat = catEl?.value || '';
            const avail = availEl?.value || '';

            const filtered = data.medicines
                .filter((m) => {
                    if (q) {
                        const hay = `${m.medicine_name} ${m.generic_name} ${m.manufacturer}`.toLowerCase();
                        if (!hay.includes(q)) return false;
                    }
                    if (cat && String(m.category_id) !== cat) return false;
                    if (avail && m.availability_status !== avail) return false;
                    return true;
                })
                .sort((a, b) => a.medicine_name.localeCompare(b.medicine_name));

            const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * perPage;
            const pageItems = filtered.slice(start, start + perPage);

            if (pageItems.length === 0) {
                tbody.innerHTML = `<tr><td colspan="${isHospital ? 9 : 7}" class="text-center py-5 text-muted">No medicines matched your current search or filter criteria.</td></tr>`;
            } else {
                tbody.innerHTML = pageItems.map((m) => `
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">${esc(m.medicine_name)}</div>
                            ${m.pack_size ? `<div class="small text-muted">${esc(m.pack_size)}</div>` : ''}
                        </td>
                        <td class="text-muted">${esc(m.generic_name)}</td>
                        <td><span class="badge text-bg-light border text-secondary fw-medium">${esc(catMap[String(m.category_id)] || 'General')}</span></td>
                        <td class="small">${esc(m.manufacturer)}</td>
                        <td class="fw-semibold tabular-nums">₹${Number(m.price).toFixed(2)}</td>
                        ${isHospital ? `<td class="small tabular-nums">${m.ptr != null ? '₹' + Number(m.ptr).toFixed(2) : '—'}</td><td class="small tabular-nums">${m.ptc != null ? '₹' + Number(m.ptc).toFixed(2) : '—'}</td>` : ''}
                        <td>${S.statusBadgeHtml(m.availability_status)}</td>
                        <td class="small text-muted tabular-nums">${S.formatDate(m.last_updated_at)}</td>
                    </tr>
                `).join('');
            }

            if (paginationInfo && paginationWrap) {
                if (filtered.length > perPage) {
                    paginationWrap.parentElement.classList.remove('d-none');
                    paginationInfo.textContent = `Showing ${start + 1} to ${Math.min(start + perPage, filtered.length)} of ${filtered.length} medicines`;
                    let btns = '';
                    for (let i = 1; i <= totalPages; i++) {
                        btns += `<li class="page-item ${i === currentPage ? 'active' : ''}"><button class="page-link" data-page="${i}">${i}</button></li>`;
                    }
                    paginationWrap.innerHTML = `<ul class="pagination pagination-sm mb-0">${btns}</ul>`;
                    paginationWrap.querySelectorAll('[data-page]').forEach((btn) => {
                        btn.addEventListener('click', () => {
                            currentPage = Number(btn.getAttribute('data-page'));
                            renderTable();
                        });
                    });
                } else {
                    paginationWrap.parentElement.classList.add('d-none');
                }
            }
        }

        [searchEl, catEl, availEl].forEach((el) => {
            el?.addEventListener('input', () => { currentPage = 1; renderTable(); });
            el?.addEventListener('change', () => { currentPage = 1; renderTable(); });
        });

        resetBtn?.addEventListener('click', () => {
            if (searchEl) searchEl.value = '';
            if (catEl) catEl.value = '';
            if (availEl) availEl.value = '';
            currentPage = 1;
            renderTable();
        });

        renderTable();
    }

    function initContact(data) {
        const p = data.storeProfile;
        const pharm = data.pharmacists.find((ph) => ph.is_active && ph.is_primary) || data.pharmacists.find((ph) => ph.is_active);
        const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };

        set('contactTitle', `Contact ${p.store_name}`);
        set('contactAddressText', p.address);
        set('contactHoursText', formattedHours(p));
        set('contactMapAddress', p.address);

        const phoneLink = document.getElementById('contactPhoneLink');
        if (phoneLink) { phoneLink.textContent = p.phone; phoneLink.href = telHref(p.phone); }
        const waLink = document.getElementById('contactWaLink');
        if (waLink) { waLink.href = waHref(p.whatsapp_number, p.phone); waLink.innerHTML = `Message on WhatsApp (${esc(p.phone)}) <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>`; }
        const emailLink = document.getElementById('contactEmailLink');
        if (emailLink) { emailLink.textContent = p.email; emailLink.href = `mailto:${p.email}`; }
        const dirBtn = document.getElementById('contactDirectionsBtn');
        if (dirBtn) dirBtn.href = p.google_maps_directions_url || '#';
        const mapFrame = document.getElementById('contactMapFrame');
        if (mapFrame) mapFrame.src = p.google_maps_embed_url;
        const callBtn = document.getElementById('contactCallNowBtn');
        if (callBtn) callBtn.href = telHref(p.phone);
        set('contactPharmDesk', `${pharm ? pharm.full_name : 'Amit Sharma'} (${pharm ? pharm.registration_number : 'DEMO-UP-2026-001'})`);

        const form = document.getElementById('contactInquiryForm');
        const alertBox = document.getElementById('contactAlertBox');
        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            const current = S.load();
            current.inquiries.unshift({
                id: S.nextId(current.inquiries),
                name: document.getElementById('inqName').value.trim(),
                phone: document.getElementById('inqPhone').value.trim(),
                email: document.getElementById('inqEmail').value.trim(),
                subject: document.getElementById('inqSubject').value,
                message: document.getElementById('inqMessage').value.trim(),
                status: 'new',
                admin_notes: '',
                created_at: new Date().toISOString()
            });
            S.save(current);
            form.reset();
            if (alertBox) {
                alertBox.innerHTML = `<div class="alert alert-success border"><i class="fa-solid fa-circle-check me-2"></i>Your inquiry has been recorded in this demo portal. For immediate assistance, please call our store desk.</div>`;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const page = document.body.getAttribute('data-page') || 'home';
        const data = S.load();

        renderHeader(data, page);
        renderFooter(data);

        if (page === 'home') initHome(data);
        else if (page === 'about') initAbout(data);
        else if (page === 'drug-license') initDrugLicense(data);
        else if (page === 'pharmacist') initPharmacist(data);
        else if (page === 'medicines') initMedicines(data);
        else if (page === 'contact') initContact(data);
    });
})(window, document);
