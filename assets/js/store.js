(function (window) {
    'use strict';

    const STORAGE_KEY = 'citycare_demo_v1';
    const AUTH_KEY = 'citycare_admin_session_v1';

    function hoursAgoISO(hours) {
        return new Date(Date.now() - hours * 3600 * 1000).toISOString();
    }

    function daysOffsetISO(days) {
        const d = new Date(Date.now() + days * 86400 * 1000);
        return d.toISOString().slice(0, 10);
    }

    function getDefaultData() {
        return {
            admin: {
                name: 'Rajesh Kumar (Store Admin)',
                email: 'admin@citycare-demo.in',
                password: 'CityCare@2026'
            },
            storeProfile: {
                store_name: 'CityCare Medical Store',
                tagline: 'Your Trusted Partner in Healthcare',
                logo_data_url: '',
                owner_name: 'Rajesh Kumar',
                phone: '+91 98765 43210',
                whatsapp_number: '919876543210',
                email: 'info@citycare-demo.in',
                address: 'Gomti Nagar, Lucknow, Uttar Pradesh, India',
                business_days: 'Monday – Sunday',
                opening_time: '9:00 AM',
                closing_time: '10:00 PM',
                about_intro: 'CityCare Medical Store is a neighborhood retail pharmacy dedicated to delivering genuine medicines, transparent stock information, and attentive pharmacist guidance for families across Gomti Nagar, Lucknow. (Demo Sample Profile)',
                commitment_text: 'We prioritize patient safety by dispensing medicines strictly under registered pharmacist supervision, maintaining temperature-controlled storage for sensitive formulations, and providing clear, honest availability updates.',
                google_maps_embed_url: 'https://www.google.com/maps?q=Gomti+Nagar,Lucknow,Uttar+Pradesh,India&output=embed',
                google_maps_directions_url: 'https://www.google.com/maps/search/?api=1&query=Gomti+Nagar,Lucknow,Uttar+Pradesh,India',
                is_hospital_pharmacy: false,
                last_website_updated_at: hoursAgoISO(2)
            },
            licenses: [
                {
                    id: 1,
                    pharmacy_name: 'CityCare Medical Store',
                    license_holder_name: 'Rajesh Kumar',
                    license_number: 'DEMO-UP-LKO-20-2026',
                    license_type: 'Form 20 (Retail Drug License)',
                    store_address: 'Gomti Nagar, Lucknow, Uttar Pradesh, India',
                    issuing_authority: 'State Drug Licensing Authority, Uttar Pradesh (Demo Sample)',
                    issue_date: '2026-01-15',
                    valid_until: '2031-01-14',
                    document_name: '',
                    document_data_url: '',
                    notes: 'Demo sample record for retail sale of non-schedule C & C1 drugs.',
                    is_active: true
                },
                {
                    id: 2,
                    pharmacy_name: 'CityCare Medical Store',
                    license_holder_name: 'Rajesh Kumar',
                    license_number: 'DEMO-UP-LKO-21-2026',
                    license_type: 'Form 21 (Schedule C & C1 Retail)',
                    store_address: 'Gomti Nagar, Lucknow, Uttar Pradesh, India',
                    issuing_authority: 'State Drug Licensing Authority, Uttar Pradesh (Demo Sample)',
                    issue_date: '2026-01-15',
                    valid_until: '2031-01-14',
                    document_name: '',
                    document_data_url: '',
                    notes: 'Demo sample record covering biologicals and special storage medicines.',
                    is_active: true
                }
            ],
            pharmacists: [
                {
                    id: 1,
                    full_name: 'Amit Sharma',
                    registration_number: 'DEMO-UP-2026-001',
                    qualification: 'B.Pharm, Registered Pharmacist',
                    designation: 'Chief Registered Pharmacist',
                    experience_years: 9,
                    pharmacy_association: 'Uttar Pradesh State Pharmacy Council (Demo Sample)',
                    professional_profile: 'Amit Sharma oversees prescription verification, dosage counseling, cold-chain insulin storage, and inventory quality checks at CityCare Medical Store. He has over nine years of community retail pharmacy experience focused on safe medication dispensing and patient education.',
                    photo_data_url: '',
                    is_primary: true,
                    is_active: true
                }
            ],
            categories: [
                { id: 1, name: 'Analgesics & Antipyretics', description: 'Pain relief and fever management formulations' },
                { id: 2, name: 'Antibiotics & Anti-Infectives', description: 'Prescription antibacterial and antimicrobial medicines' },
                { id: 3, name: 'Gastrointestinal Care', description: 'Acid reflux, digestion, and gastric care' },
                { id: 4, name: 'Cardiovascular & Blood Pressure', description: 'Hypertension, cholesterol, and cardiac maintenance' },
                { id: 5, name: 'Diabetes Care', description: 'Oral hypoglycemics and glycemic control medicines' },
                { id: 6, name: 'Respiratory & Allergy', description: 'Anti-allergic, bronchodilator, and cough relief' },
                { id: 7, name: 'Vitamins & Supplements', description: 'Multivitamins, calcium, and nutritional support' },
                { id: 8, name: 'Dermatology & First Aid', description: 'Topical antiseptics, creams, and wound care' }
            ],
            medicines: [
                { id: 1, category_id: 1, medicine_name: 'Dolo 650 Tablet', generic_name: 'Paracetamol IP 650 mg', manufacturer: 'Micro Labs Ltd', pack_size: 'Strip of 15 Tablets', price: 33.76, stock_quantity: 140, availability_status: 'available', ptr: 24.10, ptc: 27.00, last_updated_at: hoursAgoISO(2) },
                { id: 2, category_id: 1, medicine_name: 'Crocin Advance 500mg', generic_name: 'Paracetamol IP 500 mg', manufacturer: 'Haleon / GSK Consumer', pack_size: 'Strip of 20 Tablets', price: 24.50, stock_quantity: 95, availability_status: 'available', ptr: 17.50, ptc: 19.60, last_updated_at: hoursAgoISO(5) },
                { id: 3, category_id: 1, medicine_name: 'Combiflam Tablet', generic_name: 'Ibuprofen 400 mg + Paracetamol 325 mg', manufacturer: 'Sanofi India Ltd', pack_size: 'Strip of 20 Tablets', price: 44.20, stock_quantity: 72, availability_status: 'available', ptr: 31.60, ptc: 35.35, last_updated_at: hoursAgoISO(8) },
                { id: 4, category_id: 2, medicine_name: 'Augmentin 625 Duo Tablet', generic_name: 'Amoxycillin 500 mg + Clavulanic Acid 125 mg', manufacturer: 'GlaxoSmithKline Pharmaceuticals', pack_size: 'Strip of 10 Tablets', price: 201.70, stock_quantity: 42, availability_status: 'available', ptr: 144.00, ptc: 161.36, last_updated_at: hoursAgoISO(3) },
                { id: 5, category_id: 2, medicine_name: 'Azithral 500 Tablet', generic_name: 'Azithromycin IP 500 mg', manufacturer: 'Alembic Pharmaceuticals Ltd', pack_size: 'Strip of 5 Tablets', price: 131.90, stock_quantity: 54, availability_status: 'available', ptr: 94.20, ptc: 105.52, last_updated_at: hoursAgoISO(6) },
                { id: 6, category_id: 2, medicine_name: 'Taxim-O 200 Tablet', generic_name: 'Cefixime IP 200 mg', manufacturer: 'Alkem Laboratories Ltd', pack_size: 'Strip of 10 Tablets', price: 109.50, stock_quantity: 0, availability_status: 'out_of_stock', ptr: 78.20, ptc: 87.60, last_updated_at: hoursAgoISO(10) },
                { id: 7, category_id: 3, medicine_name: 'Pan-D Capsule PR', generic_name: 'Pantoprazole 40 mg + Domperidone 30 mg SR', manufacturer: 'Alkem Laboratories Ltd', pack_size: 'Strip of 15 Capsules', price: 210.00, stock_quantity: 88, availability_status: 'available', ptr: 150.00, ptc: 168.00, last_updated_at: hoursAgoISO(4) },
                { id: 8, category_id: 3, medicine_name: 'Pantocid 40 Tablet', generic_name: 'Pantoprazole Sodium IP 40 mg', manufacturer: 'Sun Pharmaceutical Industries', pack_size: 'Strip of 15 Tablets', price: 155.00, stock_quantity: 64, availability_status: 'available', ptr: 110.70, ptc: 124.00, last_updated_at: hoursAgoISO(12) },
                { id: 9, category_id: 3, medicine_name: 'Digene Gel Mint 200ml', generic_name: 'Magnesium Hydroxide + Simethicone + Dried Aluminium Hydroxide', manufacturer: 'Abbott India Ltd', pack_size: '200 ml Bottle', price: 165.40, stock_quantity: 28, availability_status: 'available', ptr: 118.10, ptc: 132.32, last_updated_at: hoursAgoISO(14) },
                { id: 10, category_id: 4, medicine_name: 'Telma 40 Tablet', generic_name: 'Telmisartan IP 40 mg', manufacturer: 'Glenmark Pharmaceuticals Ltd', pack_size: 'Strip of 15 Tablets', price: 185.00, stock_quantity: 50, availability_status: 'available', ptr: 132.15, ptc: 148.00, last_updated_at: hoursAgoISO(7) },
                { id: 11, category_id: 4, medicine_name: 'Amlokind-AT Tablet', generic_name: 'Amlodipine 5 mg + Atenolol 50 mg', manufacturer: 'Mankind Pharma Ltd', pack_size: 'Strip of 15 Tablets', price: 52.00, stock_quantity: 66, availability_status: 'available', ptr: 37.14, ptc: 41.60, last_updated_at: hoursAgoISO(16) },
                { id: 12, category_id: 4, medicine_name: 'Atorva 10 Tablet', generic_name: 'Atorvastatin IP 10 mg', manufacturer: 'Zydus Cadila Healthcare', pack_size: 'Strip of 15 Tablets', price: 98.40, stock_quantity: 0, availability_status: 'out_of_stock', ptr: 70.28, ptc: 78.72, last_updated_at: hoursAgoISO(18) },
                { id: 13, category_id: 5, medicine_name: 'Glycomet-GP 2 Tablet', generic_name: 'Glimepiride 2 mg + Metformin 500 mg SR', manufacturer: 'USV Pvt Ltd', pack_size: 'Strip of 15 Tablets', price: 195.00, stock_quantity: 46, availability_status: 'available', ptr: 139.28, ptc: 156.00, last_updated_at: hoursAgoISO(9) },
                { id: 14, category_id: 5, medicine_name: 'Glycomet 500 SR Tablet', generic_name: 'Metformin Hydrochloride 500 mg SR', manufacturer: 'USV Pvt Ltd', pack_size: 'Strip of 20 Tablets', price: 46.80, stock_quantity: 80, availability_status: 'available', ptr: 33.42, ptc: 37.44, last_updated_at: hoursAgoISO(20) },
                { id: 15, category_id: 5, medicine_name: 'Janumet 50/500mg Tablet', generic_name: 'Sitagliptin 50 mg + Metformin 500 mg', manufacturer: 'MSD Pharmaceuticals', pack_size: 'Strip of 15 Tablets', price: 388.00, stock_quantity: 18, availability_status: 'available', ptr: 277.14, ptc: 310.40, last_updated_at: hoursAgoISO(24) },
                { id: 16, category_id: 6, medicine_name: 'Montair LC Tablet', generic_name: 'Montelukast 10 mg + Levocetirizine 5 mg', manufacturer: 'Cipla Ltd', pack_size: 'Strip of 15 Tablets', price: 242.00, stock_quantity: 38, availability_status: 'available', ptr: 172.85, ptc: 193.60, last_updated_at: hoursAgoISO(11) },
                { id: 17, category_id: 6, medicine_name: 'Asthalin 100mcg Inhaler', generic_name: 'Salbutamol IP 100 mcg/puff', manufacturer: 'Cipla Ltd', pack_size: '200 Metered Doses', price: 152.50, stock_quantity: 22, availability_status: 'available', ptr: 108.92, ptc: 122.00, last_updated_at: hoursAgoISO(15) },
                { id: 18, category_id: 6, medicine_name: 'Ascoril LS Syrup 100ml', generic_name: 'Levosalbutamol + Ambroxol + Guaiphenesin', manufacturer: 'Glenmark Pharmaceuticals Ltd', pack_size: '100 ml Bottle', price: 126.00, stock_quantity: 0, availability_status: 'out_of_stock', ptr: 90.00, ptc: 100.80, last_updated_at: hoursAgoISO(26) },
                { id: 19, category_id: 7, medicine_name: 'Shelcal 500 Tablet', generic_name: 'Calcium 500 mg + Vitamin D3 250 IU', manufacturer: 'Torrent Pharmaceuticals Ltd', pack_size: 'Strip of 15 Tablets', price: 144.00, stock_quantity: 75, availability_status: 'available', ptr: 102.85, ptc: 115.20, last_updated_at: hoursAgoISO(19) },
                { id: 20, category_id: 7, medicine_name: 'Becosules Z Capsule', generic_name: 'B-Complex + Vitamin C + Zinc', manufacturer: 'Pfizer Ltd', pack_size: 'Strip of 20 Capsules', price: 54.60, stock_quantity: 110, availability_status: 'available', ptr: 39.00, ptc: 43.68, last_updated_at: hoursAgoISO(22) },
                { id: 21, category_id: 7, medicine_name: 'Neurobion Forte Tablet', generic_name: 'Vitamin B1 + B6 + B12', manufacturer: 'Procter & Gamble Health Ltd', pack_size: 'Strip of 30 Tablets', price: 41.70, stock_quantity: 90, availability_status: 'available', ptr: 29.78, ptc: 33.36, last_updated_at: hoursAgoISO(28) },
                { id: 22, category_id: 8, medicine_name: 'Betadine 10% Solution 100ml', generic_name: 'Povidone-Iodine IP 10% w/v', manufacturer: 'Win-Medicare Pvt Ltd', pack_size: '100 ml Bottle', price: 136.00, stock_quantity: 31, availability_status: 'available', ptr: 97.14, ptc: 108.80, last_updated_at: hoursAgoISO(30) },
                { id: 23, category_id: 8, medicine_name: 'Volini Pain Relief Gel 75g', generic_name: 'Diclofenac Diethylamine + Linseed Oil + Methyl Salicylate', manufacturer: 'Sun Pharmaceutical Industries', pack_size: '75 g Tube', price: 245.00, stock_quantity: 24, availability_status: 'available', ptr: 175.00, ptc: 196.00, last_updated_at: hoursAgoISO(32) },
                { id: 24, category_id: 8, medicine_name: 'Soframycin Skin Cream 30g', generic_name: 'Framycetin Sulphate 1% w/w', manufacturer: 'Encube Ethicals / Sanofi', pack_size: '30 g Tube', price: 61.50, stock_quantity: 0, availability_status: 'out_of_stock', ptr: 43.92, ptc: 49.20, last_updated_at: hoursAgoISO(36) }
            ],
            stockUpdates: [
                { id: 1, medicine_id: 1, medicine_name_snapshot: 'Dolo 650 Tablet', action: 'stock_updated', previous_status: 'available', new_status: 'available', previous_quantity: 120, new_quantity: 140, notes: 'Morning replenishment received.', updated_by: 'Rajesh Kumar (Store Admin)', created_at: hoursAgoISO(2) },
                { id: 2, medicine_id: 6, medicine_name_snapshot: 'Taxim-O 200 Tablet', action: 'status_updated', previous_status: 'available', new_status: 'out_of_stock', previous_quantity: 12, new_quantity: 0, notes: 'Marked out of stock pending distributor supply.', updated_by: 'Rajesh Kumar (Store Admin)', created_at: hoursAgoISO(10) },
                { id: 3, medicine_id: 12, medicine_name_snapshot: 'Atorva 10 Tablet', action: 'status_updated', previous_status: 'available', new_status: 'out_of_stock', previous_quantity: 5, new_quantity: 0, notes: 'Counter stock exhausted.', updated_by: 'Rajesh Kumar (Store Admin)', created_at: hoursAgoISO(18) }
            ],
            complianceChecks: [
                { id: 1, title: 'Form 20 & Form 21 License Display at Counter (Sample Check)', category: 'Licensing & Display', status: 'compliant', last_checked_at: daysOffsetISO(-3), next_review_date: daysOffsetISO(90), remarks: 'Framed copies visible near main dispensing desk (demo checklist entry).' },
                { id: 2, title: 'Registered Pharmacist Supervision Roster', category: 'Pharmacist Supervision', status: 'compliant', last_checked_at: daysOffsetISO(-1), next_review_date: daysOffsetISO(30), remarks: 'Primary pharmacist attendance & registration copy verified.' },
                { id: 3, title: 'Cold-Chain Refrigerator Temperature Log (2°C – 8°C)', category: 'Storage & Cold Chain', status: 'compliant', last_checked_at: daysOffsetISO(0), next_review_date: daysOffsetISO(7), remarks: 'Morning and evening readings recorded for insulin & biologics.' },
                { id: 4, title: 'Schedule H / H1 Dispensing Register Audit', category: 'Record Keeping', status: 'attention_needed', last_checked_at: daysOffsetISO(-14), next_review_date: daysOffsetISO(2), remarks: 'Monthly register reconciliation scheduled for weekend review.' },
                { id: 5, title: 'Near-Expiry & Expired Stock Segregation Bin Check', category: 'Inventory Hygiene', status: 'pending', last_checked_at: daysOffsetISO(-28), next_review_date: daysOffsetISO(1), remarks: 'Quarterly shelf audit due for upcoming batch cycle.' }
            ],
            inquiries: [
                { id: 1, name: 'Rohan Srivastava', phone: '+91 98111 22334', email: 'rohan.demo@example.in', subject: 'Medicine Availability Inquiry', message: 'Hello, is Janumet 50/500mg Tablet available today at the Gomti Nagar store? (Demo sample inquiry)', status: 'new', admin_notes: '', created_at: hoursAgoISO(4) },
                { id: 2, name: 'Priya Verma', phone: '+91 97999 44556', email: 'priya.demo@example.in', subject: 'Store Timing Confirmation', message: 'Confirming if the pharmacy desk remains open until 10:00 PM on Sundays. (Demo sample inquiry)', status: 'resolved', admin_notes: 'Confirmed store hours 9:00 AM – 10:00 PM Monday to Sunday.', created_at: hoursAgoISO(26) }
            ]
        };
    }

    function load() {
        try {
            const raw = window.localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                const fresh = getDefaultData();
                save(fresh);
                return fresh;
            }
            return JSON.parse(raw);
        } catch (e) {
            return getDefaultData();
        }
    }

    function save(data) {
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        } catch (e) {
            console.warn('Could not persist to localStorage:', e);
        }
    }

    function resetDemoData() {
        const fresh = getDefaultData();
        save(fresh);
        return fresh;
    }

    function nextId(list) {
        if (!Array.isArray(list) || list.length === 0) return 1;
        return Math.max(...list.map((item) => Number(item.id) || 0)) + 1;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatDate(iso) {
        if (!iso) return '—';
        const d = new Date(iso);
        if (Number.isNaN(d.getTime())) return iso;
        return d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function formatDateTime(iso) {
        if (!iso) return 'Not recorded';
        const d = new Date(iso);
        if (Number.isNaN(d.getTime())) return iso;
        return d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) +
            ', ' +
            d.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
    }

    function statusBadgeHtml(status) {
        if (status === 'available') {
            return '<span class="cc-badge-available"><i class="fa-solid fa-circle-check"></i> Available</span>';
        }
        return '<span class="cc-badge-oos"><i class="fa-solid fa-circle-xmark"></i> Out of Stock</span>';
    }

    function isAdminLoggedIn() {
        return window.localStorage.getItem(AUTH_KEY) === '1';
    }

    function setAdminLoggedIn(flag) {
        if (flag) {
            window.localStorage.setItem(AUTH_KEY, '1');
        } else {
            window.localStorage.removeItem(AUTH_KEY);
        }
    }

    window.CityCareStore = {
        load,
        save,
        resetDemoData,
        nextId,
        escapeHtml,
        formatDate,
        formatDateTime,
        statusBadgeHtml,
        isAdminLoggedIn,
        setAdminLoggedIn
    };
})(window);
